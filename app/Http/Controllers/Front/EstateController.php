<?php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Models\{Advertising,Category,City,Province,Type};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Support\{EstateHome,EstateSeo};
use App\Models\Blog\{Blog, BlogCategory};
use App\Support\ArticleHtml;
use Illuminate\Http\Request;
class EstateController extends Controller {
    public static function published() { return Advertising::published(); }
    public function index(Request $request,$city=null,$cat_url=null) {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $filters=$request->validate(\App\Support\EstateSearch::RULES+['sort'=>'nullable|in:newest,cheapest,expensive','page'=>'nullable|integer|min:1']);
        $query=\App\Support\EstateSearch::listings($filters)->with(['category','province','type']);
        if ($city) $query->where('province_id',Province::where('Url',$city)->firstOrFail()->id);
        if ($cat_url) $query->where('category_id',Category::where('url',$cat_url)->firstOrFail()->id);
        if (in_array($request->sort,['cheapest','expensive'],true)) {
            $direction = $request->sort==='cheapest'?'asc':'desc';
            $query->orderByRaw('CASE WHEN monthly_rent IS NULL THEN 0 ELSE 1 END')->orderBy('amount',$direction)
                ->orderBy('monthly_rent',$direction)->orderBy('deposit_amount',$direction);
        } else $query->latest();
        $ads=$query->paginate(9)->withQueryString();
        $seo=EstateSeo::make();
        if ($city || $cat_url) {$seo['title']=($cat_url ? Category::where('url',$cat_url)->value('title').' در ' : 'املاک ').Province::where('Url',$city)->value('title').' | '.$seo['brand'];$seo['schema']['name']=$seo['title'];}
        $settings = DB::table('settings')->whereIn('key',['ESTATE_BLOCKS','ESTATE_VISIBLE'])->pluck('value','key');
        $blocks = array_intersect(EstateHome::order($settings['ESTATE_BLOCKS'] ?? null),EstateHome::visible($settings['ESTATE_VISIBLE'] ?? null));
        $featured = in_array('featured',$blocks) && $request->is('/') && !array_filter($filters,function ($value) { return $value!==null; })
            ? self::published()->where('is_vip', 1)->with(['category','province','type'])->latest('updated_at')->get()
            : collect();
        $cities = City::whereNotNull('title')->where('title','!=','')->orderBy('title')->get(['id','title']);
        $districtPrices=in_array('market',$blocks) && $ads->currentPage()===1 && !$city && !$cat_url
            && !$request->anyFilled(['type','deposit_max','rent_max']) ? EstateHome::districtPrices($filters) : collect();
        return view('estate.index',['districtPrices'=>$districtPrices,'blocks'=>$blocks,'amenities'=>\App\Models\Property::where('status',1)->orderBy('title')->get(['id','title']),'featured'=>$featured,'cities'=>$cities,'ads'=>$ads,'seo'=>$seo,'provinces'=>Province::orderBy('title')->get(),'categories'=>Category::where('status',1)->get(),'types'=>Type::market()->get(),'total'=>self::published()->count()]);
    }
    public function requestProperty(Request $request)
    {
        $input = $request->only('mobile','city_id','category_id','requirements','name','district','sms_consent','rental_type','max_deposit','max_rent',
            'min_budget','max_budget','min_area','max_area','rooms','amenities');
        foreach (['max_deposit','max_rent','min_budget','max_budget','min_area','max_area','rooms'] as $key) {
            if (is_string($input[$key] ?? null)) $input[$key] = convertNumbers($input[$key], false);
        }
        if (is_string($input['mobile'] ?? null)) {
            $input['mobile'] = convertNumbers(trim($input['mobile']), false);
        }
        $validator = Validator::make($input, [
            'name'=>'nullable|string|max:100', 'district'=>'nullable|string|max:100',
            'sms_consent'=>'nullable|boolean',
            'rental_type'=>['nullable','integer',Rule::in(Type::rentals()->pluck('id')->all())],
            'max_rent'=>'nullable|integer|min:0|max:999999999999999',
            'max_deposit'=>'nullable|integer|min:0|max:999999999999999',
            'min_budget'=>'nullable|integer|min:0|max:999999999999999',
            'max_budget'=>'nullable|integer|min:1|max:999999999999999'.($request->filled('min_budget')?'|gte:min_budget':''),
            'min_area'=>'nullable|integer|min:1|max:10000000',
            'max_area'=>'nullable|integer|min:1|max:10000000'.($request->filled('min_area')?'|gte:min_area':''),
            'rooms'=>'nullable|integer|min:0|max:100',
            'amenities'=>'nullable|array|max:50',
            'amenities.*'=>['integer','distinct',Rule::exists('properties','id')->where('status',1)->whereNull('deleted_at')],
            'city_id' => ['required','integer',Rule::exists('cities','id')->whereNotNull('title')->whereNot('title','')],
            'category_id' => ['required','integer',Rule::exists('categories','id')->where('status',1)->whereNull('deleted_at')],
            'mobile' => ['required','string','regex:/^09[0-9]{9}$/D'],
            'requirements' => ['required','string','max:2000'],
        ], [
            'city_id.*'=>'یک شهر از فهرست انتخاب کنید.',
            'category_id.*'=>'دسته‌بندی معتبر انتخاب کنید.',
            'mobile.*'=>'شماره همراه را به صورت ۱۱ رقم و با ۰۹ وارد کنید.',
            'requirements.*'=>'ویژگی‌های ملک را در حداکثر ۲۰۰۰ نویسه بنویسید.',
        ]);
        $target = route('main').'#property-request';
        if ($validator->fails()) {
            return redirect($target)->withErrors($validator, 'propertyRequest')->withInput(array_filter($input, 'is_scalar'));
        }
        $data = $validator->validated();
        $data['type_id'] = $data['rental_type'] ?? Type::market()->where('title','خرید')->value('id');
        if (!empty($data['rental_type'])) {
            unset($data['min_budget'],$data['max_budget']);
            if (Type::rentals()->findOrFail($data['type_id'])->market_kind==='deposit') unset($data['max_rent']);
        } else unset($data['max_deposit'],$data['max_rent']);
        unset($data['rental_type']);
        $data['amenities'] = json_encode(array_values($data['amenities'] ?? []));
        DB::table('property_requests')->insert($data + ['created_at'=>now(),'updated_at'=>now()]);
        return redirect($target)->with('property_requested', true);
    }

    public function valuation(Request $request)
    {
        $values = [];
        $valuation = null;
        if ($request->isMethod('post')) {
            $input = $request->only('city_id','category_id','area','rooms','floor','amount','lat','lng');
            foreach ($input as $key=>$value) {
                if (is_string($value)) $input[$key] = str_replace(['٬',',','٫'],['','','.'],convertNumbers($value,false));
            }
            $values = Validator::make($input,[
                'city_id'=>'required|integer|exists:cities,id',
                'category_id'=>['required','integer',Rule::exists('categories','id')->where('status',1)->whereNull('deleted_at')],
                'area'=>'required|numeric|min:1|max:10000000', 'rooms'=>'nullable|integer|min:0|max:100',
                'floor'=>'nullable|integer|min:-10|max:200','amount'=>'nullable|integer|min:1|max:999999999999999',
                'lat'=>'nullable|required_with:lng|numeric|between:24,40','lng'=>'nullable|required_with:lat|numeric|between:44,64',
            ])->validate();
            $valuation = \App\Support\PropertyValuation::estimate($values);
        }
        $seo = EstateSeo::make();
        $seo['schema']['name'] = $seo['title'] = 'تخمین هوشمند قیمت فروش ملک | '.$seo['brand'];
        $seo['schema']['description'] = $seo['description'] = 'مقایسه قیمت هر متر مربع با املاک مشابه شهر و محدوده ملک.';
        $seo['noindex'] = $valuation !== null;
        return view('estate.valuation',compact('seo','values','valuation')+[
            'cities'=>City::whereNotNull('title')->orderBy('title')->get(['id','title']),
            'categories'=>Category::where('status',1)->orderBy('title')->get(),
        ]);
    }

    public function show(Request $request,$id) {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $ad=self::published()->with(['category','province','type','info','gallery'])->findOrFail($id);
        $similar=self::published()->with(['category','province','type'])->where('id','!=',$ad->id)->where('category_id',$ad->category_id)->where('type_id',$ad->type_id)->latest()->limit(3)->get();
        $slots = DB::table('visit_slots')->where('available',true)->where('starts_at','>',now())->where('starts_at','<',$ad->exp_date)
            ->whereNotIn('id',DB::table('estate_visits')->whereNotNull('active_slot')->select('active_slot'))
            ->orderBy('starts_at')->limit(100)->get();
        $rental = in_array($ad->type->market_kind,['monthly','deposit'],true);
        $history = $rental ? collect() : DB::table('listing_prices')->where('listing_id',$id)->latest('id')->limit(30)->get();
        $area = \App\Support\ListingMatch::number($ad,'area');
        $valuation = $rental ? null : \App\Support\PropertyValuation::forListing($ad);
        return view('estate.show',compact('slots','history','area','valuation')+['ad'=>$ad,'similar'=>$similar,'seo'=>EstateSeo::make($ad)]);
    }
    public function page(Request $request) {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $page=$request->path();
        $titles=['about-us'=>'درباره ما','contact-us'=>'تماس با ما','login'=>'ورود به حساب کاربری'];
        $seo=EstateSeo::make();$seo['title']=($titles[$page]??'مجله املاک').' | '.$seo['brand'];$seo['schema']['name']=$seo['title'];
        if($page==='login')$seo['noindex']=true;
        $settings=EstateSeo::settings();
        return view('estate.page',compact('page','seo','settings'));
    }

    public function magazine(Request $request)
    {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $request->validate(['q'=>'nullable|string|max:120', 'category'=>'nullable|integer|min:1', 'page'=>'nullable|integer|min:1']);
        $query = Blog::published()->with('category:id,title');
        if ($request->filled('category')) $query->where('category_id', $request->category);
        if ($request->filled('q')) {
            $query->where(function ($sub) use ($request) {
                $term = '%'.$request->q.'%';
                $sub->where('title','like',$term)->orWhere('meta','like',$term);
            });
        }
        $blogs = $query->latest()->orderByDesc('id')->paginate(9, ['id','category_id','title','url','image_url','meta','created_at'])->withQueryString();
        $categories = BlogCategory::whereHas('blogs', function ($q) { $q->published(); })->orderBy('title')->get(['id','title']);
        $seo = EstateSeo::make();
        $seo['title'] = 'مجله املاک | '.$seo['brand'];
        $seo['description'] = 'مقاله‌ها و راهنمای خرید و فروش ملک در سرعین';
        $seo['schema'] = array_merge($seo['schema'], ['@type'=>'CollectionPage', 'name'=>$seo['title'], 'description'=>$seo['description']]);
        return view('estate.magazine',compact('blogs','categories','seo'));
    }

    public function article(Request $request,$url)
    {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $blog = Blog::published()->with('category')->where('url',$url)->firstOrFail();
        $content = ArticleHtml::render($blog->description);
        $related = Blog::published()->where('category_id',$blog->category_id)->where('id','!=',$blog->id)
            ->latest()->limit(3)->get(['title','url']);
        $seo = EstateSeo::make();
        $seo['title'] = $blog->title.' | '.$seo['brand'];
        $seo['description'] = $blog->meta;
        if ($blog->image_url) $seo['image'] = $blog->image;
        $seo['schema'] = array_merge($seo['schema'], [
            '@type'=>'BlogPosting', 'name'=>$blog->title, 'headline'=>$blog->title, 'description'=>$blog->meta,
            'image'=>$seo['image'], 'datePublished'=>optional($blog->created_at)->toIso8601String(),
            'dateModified'=>optional($blog->updated_at)->toIso8601String(),
        ]);
        return view('estate.article',compact('blog','content','related','seo'));
    }
    public function bookmark($id) {
        self::published()->findOrFail($id);
        $query=\App\Models\AdsBookMark::where('user_id',auth()->id())->where('advertisings_id',$id);
        if($existing=$query->first()) $existing->delete();
        else \App\Models\AdsBookMark::create(['user_id'=>auth()->id(),'advertisings_id'=>$id]);
        return back()->with('success','فهرست نشان‌شده‌ها به‌روزرسانی شد.');
    }
    public function sitemap() {
        $ads=self::published()->where('seo_noindex',false)->select('id','updated_at')->get();
        $blogs = Blog::published()->get(['url','updated_at']);
        $areas=self::published()->where('seo_noindex',false)->select('city_id','district')->distinct()->get();
        return response()->view('estate.sitemap',compact('ads','blogs','areas'))->header('Content-Type','application/xml; charset=UTF-8');
    }
    public function robots() { return response("User-agent: *\nAllow: /\nDisallow: /dashboard\nDisallow: /user\nDisallow: /login\nSitemap: ".url('/sitemap.xml')."\n",200)->header('Content-Type','text/plain'); }
}
