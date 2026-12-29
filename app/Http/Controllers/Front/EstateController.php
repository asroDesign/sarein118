<?php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Models\{Advertising,Category,City,Province,Type};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use App\Support\EstateSeo;
use App\Models\Blog\{Blog, BlogCategory};
use App\Support\ArticleHtml;
use Illuminate\Http\Request;
class EstateController extends Controller {
    public static function published() { return Advertising::published(); }
    public function index(Request $request,$city=null,$cat_url=null) {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $filters=$request->validate(['q'=>'nullable|string|max:120','province'=>'nullable|integer','category'=>'nullable|integer','type'=>'nullable|integer','min'=>'nullable|integer|min:0','max'=>'nullable|integer|min:0','sort'=>'nullable|in:newest,cheapest,expensive','page'=>'nullable|integer|min:1']);
        $query=self::published()->with(['category','province','type']);
        if ($city) $query->where('province_id',Province::where('Url',$city)->firstOrFail()->id);
        if ($cat_url) $query->where('category_id',Category::where('url',$cat_url)->firstOrFail()->id);
        if ($request->filled('q')) $query->where(function($q) use($request){$q->where('title','like','%'.$request->q.'%')->orWhere('description','like','%'.$request->q.'%');});
        foreach (['province','category','type'] as $key) if ($request->filled($key)) $query->where($key.'_id',$request->$key);
        if ($request->filled('min')) $query->where('amount','>=',$request->min);
        if ($request->filled('max')) $query->where('amount','<=',$request->max);
        if ($request->sort==='cheapest') $query->orderBy('amount'); elseif($request->sort==='expensive') $query->orderByDesc('amount'); else $query->latest();
        $ads=$query->paginate(9)->withQueryString();
        $seo=EstateSeo::make();
        if ($city || $cat_url) {$seo['title']=($cat_url ? Category::where('url',$cat_url)->value('title').' در ' : 'املاک ').Province::where('Url',$city)->value('title').' | '.$seo['brand'];$seo['schema']['name']=$seo['title'];}
        $featured = $request->is('/') && !array_filter($filters)
            ? self::published()->where('is_vip', 1)->with(['category','province','type'])->latest('updated_at')->get()
            : collect();
        $cities = City::whereNotNull('title')->where('title','!=','')->orderBy('title')->get(['id','title']);
        return view('estate.index',['featured'=>$featured,'cities'=>$cities,'ads'=>$ads,'seo'=>$seo,'provinces'=>Province::orderBy('title')->get(),'categories'=>Category::where('status',1)->get(),'types'=>Type::where('status',1)->get(),'total'=>self::published()->count()]);
    }
    public function requestProperty(Request $request)
    {
        $input = $request->only('mobile','city_id','category_id','requirements');
        if (is_string($input['mobile'] ?? null)) {
            $input['mobile'] = convertNumbers(trim($input['mobile']), false);
        }
        $validator = Validator::make($input, [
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
        DB::table('property_requests')->insert($validator->validated() + ['created_at'=>now(),'updated_at'=>now()]);
        return redirect($target)->with('property_requested', true);
    }

    public function show(Request $request,$id) {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $ad=self::published()->with(['category','province','type','info','gallery'])->findOrFail($id);
        $similar=self::published()->with(['category','province','type'])->where('id','!=',$ad->id)->where('category_id',$ad->category_id)->latest()->limit(3)->get();
        return view('estate.show',['ad'=>$ad,'similar'=>$similar,'seo'=>EstateSeo::make($ad)]);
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
        $seo['description'] = 'مقاله‌ها و راهنمای خرید، فروش و اجاره ملک در سرعین';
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
        return response()->view('estate.sitemap',compact('ads','blogs'))->header('Content-Type','application/xml; charset=UTF-8');
    }
    public function robots() { return response("User-agent: *\nAllow: /\nDisallow: /dashboard\nDisallow: /user\nDisallow: /login\nSitemap: ".url('/sitemap.xml')."\n",200)->header('Content-Type','text/plain'); }
}
