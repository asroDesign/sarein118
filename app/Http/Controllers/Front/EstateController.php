<?php
namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Models\{Advertising,Category,Province,Type};
use App\Support\EstateSeo;
use Illuminate\Http\Request;
class EstateController extends Controller {
    public static function published() { return Advertising::where('status',1)->where('exp_date','>=',now()); }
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
        return view('estate.index',['ads'=>$ads,'seo'=>$seo,'provinces'=>Province::orderBy('title')->get(),'categories'=>Category::where('status',1)->get(),'types'=>Type::where('status',1)->get(),'total'=>self::published()->count()]);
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
        $titles=['about-us'=>'درباره ما','contact-us'=>'تماس با ما','blogs'=>'مجله املاک','login'=>'ورود به حساب کاربری'];
        $seo=EstateSeo::make();$seo['title']=($titles[$page]??'مجله املاک').' | '.$seo['brand'];$seo['schema']['name']=$seo['title'];
        if($page==='login')$seo['noindex']=true;
        $settings=EstateSeo::settings();
        $blogs=$page==='blogs' ? \App\Models\Blog\Blog::where('status',1)->latest()->paginate(9) : null;
        return view('estate.page',compact('page','seo','settings','blogs'));
    }
    public function article(Request $request,$url) {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        $blog=\App\Models\Blog\Blog::where('status',1)->where('url',$url)->firstOrFail();
        $seo=EstateSeo::make();$seo['title']=$blog->title.' | '.$seo['brand'];$seo['description']=$blog->meta;$seo['schema']['name']=$blog->title;$seo['schema']['description']=$blog->meta;
        return view('estate.article',compact('blog','seo'));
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
        return response()->view('estate.sitemap',compact('ads'))->header('Content-Type','application/xml; charset=UTF-8');
    }
    public function robots() { return response("User-agent: *\nAllow: /\nDisallow: /dashboard\nDisallow: /user\nDisallow: /login\nSitemap: ".url('/sitemap.xml')."\n",200)->header('Content-Type','text/plain'); }
}
