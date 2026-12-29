<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdvertisingRequest;
use App\Http\Requests\AdvertisingStoreRequest;
use App\Models\Advertising;
use App\Models\Blog\Blog;
use App\Models\Blog\BlogCategory;
use App\Models\City;
use App\Models\FormOption;
use App\Models\Property;
use App\Models\Province;
use App\Models\Type;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Support\Str;
use App\Lib\FileHelper;
use phpDocumentor\Reflection\DocBlock\Tags\Throws;
use Psy\Exception\ErrorException;

class IndexController extends Controller
{
    public function main_page(Request $request)
    {
//        $city= Str::lower(getIpInfo('city')->Url);
        return redirect()->route('user_location_main_page','ardabil');
    }
    public function result_main_page($city)
    {
        $provinces=Province::orderBy('Title','ASC')->get();
        $province=Province::where('Url','like','%'.$city.'%')->first();
        abort_if(!$province,403,'امکان دسترسی وجود ندارد');
        $types=Type::market()->orderBy('id','DESC')->get();
        $ads=getAds($province->id)->paginate();
        $pagination=paginationLinks($ads);
        return Inertia::render('Site/Index',[
            'provinces'  => $provinces,
            'types'      => $types,
            'ads'        => $ads,
            'pagination' => $pagination
        ]);
    }
    public function show($id)
    {
        $advertising=Advertising::published()->with(['category','type','user','info','properties','gallery','province','bookmark'])->where(['id'=>$id,'status'=>1])
            ->where('exp_date','>=' , Carbon::now())->firstOrFail();
//        $gallery=view('tools.gallery',['gallery'=>$advertising->getGallery(),'alt'=>$advertising->title])->render();
        $gallery=$advertising->getGallery();
        abort_if(!$advertising,404,' آگهی مورد نظر یافت نشد.');
        $similar=getAds($advertising->province_id)->whereNotIn('id',[$id])->where(function ($q) use ($advertising) {
                $q->where('type_id',$advertising->type_id)->orWhere('category_id',$advertising->category_id);
            });
        $similar=$similar->where('id','!=',$advertising->id)
            ->limit(10)->get();
        DB::table('views')->insert([
            'position'   =>'ads',
            'model_id' => $advertising->id,
            'ip'  => \request()->ip()
        ]);
        return Inertia::render('Site/AdvertisingShow',compact('advertising','similar','gallery'));
    }
    public function categoryPage($city,$cat_url)
    {
        $provinces=Province::orderBy('Title','ASC')->get();
        $province=collect($provinces)->where('Url',$city)->first();
        if (!$province) $province=collect($provinces)->where('Url','like','%'.ucfirst($city).'%')->first();
        $types=Type::market()->orderBy('title','ASC')->get();
        $ads=getAds($province ? $province->id : 27)->whereHas('category',function ($query) use($cat_url){
                $query->where('url',$cat_url);
            })->paginate();
        return Inertia::render('Site/Index',[
            'provinces'  => $provinces,
            'types'      => $types,
            'ads'        => $ads
        ]);
    }
    public function search(Request $request)
    {
        $ads=getAds();
        if ($request['type_id'])
        {
            $ads=$ads->where('type_id',$request['type_id']);
        }
        $ads->where(function ($query) use ($request) {
            $term = '%'.$request['input'].'%';
            $query->where('title','like',$term)->orWhere('description','like',$term);
        });
        return $ads->paginate();
    }
    public function filterAds(Request $request)
    {
        $ads=getAds();
        if ($request['category_id'])
        {
            $ads=$ads->whereHas('category',function ($query) use($request){
                $query->where('url',$request['category_id']);
            });
        }
        if ($request['isVip']){
            $ads=$ads->where('is_vip',1);
        }
        if ($request['instantaneous'])
        {
            $ads=$ads->where('instantaneous',1);
        }
        if ($request['province_id'])
        {
            $ads=$ads->whereIn('province_id',$request['province_id']);
        }
        if ($request['type_id'])
        {
            $ads=$ads->whereIn('type_id',$request['type_id']);
        }
        $ads=$ads->paginate();
        return $ads;
    }
    public function adsSubmit()
    {
        return Inertia::render('Site/AdsSubmit',[
            'types'     => Type::market()->orderBy('title','ASC')->get(),
            'provinces' => Province::orderBy('title','ASC')->get(),
            'cities'    => City::orderBy('title','ASC')->get(),
        ]);
    }
    public function blogsPage()
    {
        return Inertia::render('Site/Blog/List');
    }
    public function getBlogSideInfo()
    {
        $categories=BlogCategory::orderBy('title','ASC')->get();
        $recent_blog=Blog::published()->select(['id','title','url','status'])->latest()->limit(10)->get();
        return compact('categories','recent_blog');
    }
    public function getBlogList(Request $request)
    {
        $request->validate(['category_id'=>'nullable|integer|min:1','page'=>'nullable|integer|min:1']);
        $dataList=Blog::published()->with('category')->orderBy('id','DESC');
        if (array_key_exists('category_id',$request->all()) && !empty($request['category_id']))
        {
            $dataList=$dataList->where('category_id',$request['category_id']);
        }
        $dataList=$dataList->paginate()->withQueryString();
        $dataList->each(function ($query){
            $query->append(['thumImage']);
        });
        $paginatedLinks = paginationLinks($dataList);
        return compact('dataList','paginatedLinks');
    }
    public function blogShow($url)
    {
        $blog=Blog::published()->with(['category','creator'])->where('url',$url)->firstOrFail();
        return Inertia::render('Site/Blog/Show',compact('blog'));
    }
    public function share_product(Request $request)
    {
        $request->validateWithBag('',[
            'email'       => ['required','email'],
            'advertise_id'  => ['required','exists:advertisings,id']
        ],[],['email'=>'ایمیل','advertisings'=>'آگهی']);
        if($request->ajax())
        {
            $email=$request->get('email');
            $product_id=$request->get('advertise_id');
            $user_name=(Auth::check() && !empty(Auth::user()->name)) ? Auth::user()->name :'کاربر ناشناس';
            $product=Advertising::published()->where('id',$product_id)->select(['id','title','image_url','url'])
                ->first();
            if($product)
            {
                try{
                    \Mail::to( $email)->send(new \App\Mail\ShareEmail($user_name, $product));
                    return 'ok';
                }
                catch(\Exception $e){
                    return 'error';
                }
            }
            else{
                return 'error';
            }

        }
    }
}
