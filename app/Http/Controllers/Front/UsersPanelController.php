<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdvertisingStoreRequest;
use App\Http\Requests\Users\UserUpdateRequest;
use App\Models\AdsBookMark;
use App\Models\Advertising;
use App\Models\Category;
use App\Models\City;
use App\Models\Province;
use App\Models\Type;
use App\Models\User;
use App\Models\Users\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

class UsersPanelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request){
        $advertiseList=Advertising::where('user_id',Auth::id())->latest();
        $ads_count=$advertiseList->count();
        $advertiseList=$advertiseList->take(10)->get();
        return Inertia::render(
            'FrontDashboard/Index',compact('ads_count','advertiseList'));
    }
    public function profileShow()
    {
        $provinces=Province::orderBy('title','ASC')->get();
        $cities=City::all();
        return Inertia::render('FrontDashboard/Profile',compact('cities','provinces'));
    }
    public function profileUpdate(UserUpdateRequest $request)
    {
        $user=User::find(\auth()->id());
        if ($request->hasFile('profile_image')){
            $image=upload($request['profile_image'],'ads',$user->id,'avatar');
            resizeSimple(['image_url'=>$image],[350,350]);
            if ($image)
            {
                Storage::disk('uploads')->delete($user->profile_photo_path);
                try{
                    ImageOptimizer::optimize(storage_path("uploads/".$image));
                }catch (\Exception $exception){

                }
                $user->profile_photo_path=$image;
            }

        }
        if ($request->hasFile('banner_image')){
            $banner_image=upload($request['banner_image'],'ads',$user->id,'avatar');
            resizeSimple(['image_url'=>$banner_image],[350,350]);
            if ($banner_image)
            {
                Storage::disk('uploads')->delete($user->benner_url);
                try{
                    ImageOptimizer::optimize(storage_path("uploads/".$banner_image));
                }catch (\Exception $exception){

                }
                $user->benner_url=$banner_image;
            }
        }
        if ($request['password'] && !empty($request['password']))
        {
            $user->password=Hash::make($request['password']);
        }
        $user->update($request->except(['password']));
        session()->flash('success','ویرایش اطلاعات پروفایل با موفقیت انجام شد.');
        return redirect()->back();
    }
    public function adsList(Request $request){
        $adsList=Advertising::withCount('views')->where('user_id',\auth()->id())->orderBy('id','DESC');
        if (array_key_exists('search',$request->all()) && !empty($request->get('search'))){
            $adsList->where('title','like','%'.$request['search'].'%')->orWhere('description','like','%'.$request['search'].'%');
        }
        $dataList=$adsList->paginate();
        $paginatedLinks=paginationLinks($dataList);
        return Inertia::render('FrontDashboard/AdsList',compact('dataList','paginatedLinks'));
    }
    public function adsStore(AdvertisingStoreRequest $request)
    {
        DB::beginTransaction();
        try{
            $user=Auth::user();
            $ads=Advertising::store($request);
            if (!$request->has('id') and !checkUserAccessForAdsSubmit($user,$request['type_id']))
            {
                $ads->update(['need_pay'=>1]);
                return Inertia::render('Components/PaymentModal',['id'=>$ads->id]);
            }

            DB::commit();
            $r_name=app('router')->getRoutes()->match(app('request')->create(\URL::previous()))->getName();
            return redirect()->route($r_name=='user.ads.show' ? 'user.ads.list' :$r_name )->with('success','آگهی شما با موفقیت ثبت شد و بعد از تایید نمایش داده خواهد شد');
        }
        catch (\Exception $exception)
        {
            session()->flash('success','ثبت آگهی با خطا مواجه شد');
            return redirect()->back();
        }
    }
    public function adsPayment(Request $request){
        $ads=Advertising::with('type')->find($request->get('id'));
        \Session::put('order',$ads);
        $amount=$ads->type->offer ? $ads->type->amount - $ads->type->offer : $ads->type->amount;
        if ($request['payment']=='wallet'){
            $user=\auth()->user();
            if ($user->balance>=$amount){
                $ads->update(['is_payed'=>1]);
                return redirect()->route('user.ads.list')->with('success','آگهی شما با موفقیت ثبت شد و بعد از تایید نمایش داده خواهد شد');
            }else{
                return wallet_charge($amount,route('user.walletChargeVerify'),'deposit',sprintf('پرداخت هزینه آگهی %s. پرداخت %s ریال از کیف پول و مقدار %s ریال بصورت پرداخت آنلاین ',$ads->title,replace_number(number_format($user->balance)),replace_number(number_format($amount-$user->balance))),$ads->id);
            }
        }else{

           return wallet_charge($amount,route('user.walletChargeVerify'),'deposit',sprintf('پرداخت هزینه آگهی %s ',$ads->title),$ads->id);
        }
    }
    public function adsShow($id)
    {
        $province=Province::select('id','title')->get();
        $cities=City::select('province_id','id','title')->get();
        $data=Advertising::with(['gallery','info'])->firstWhere('id',$id);
        $category=Category::select('id','title','image_url')->orderBy('title','ASC','image_url')->get();
        $type=Type::market()->select('id','title')->orderBy('title','ASC')->get();
        return Inertia::render('FrontDashboard/AdvertisingEdit',[
            'types'      => $type,
            'categories' => $category,
            'ads'        => $data,
            'cities'     => $cities,
            'provinces'  => $province
        ]);
    }
    public function walletShow(Request $request)
    {
        $dataList=Transaction::where('user_id',Auth::id())->orderBy('id','DESC');
        $collect=collect(Transaction::where('user_id',Auth::id())->where('status',1)->get());
        $sum=$collect->where('role','deposit')->sum('amount');
        $last=$collect->where('role','deposit')->last();
        $dataList=$dataList->paginate();
        $paginatedLinks = paginationLinks($dataList);
        return Inertia::render('FrontDashboard/Wallet',
            compact('dataList','last','sum','paginatedLinks'));
    }
    public function wallatCharge(Request $request)
    {
        $request->validate([
            'amount'  => 'required|integer|min:1000000'
        ],[],[]);
        return wallet_charge($request['amount'],route('site.walletChargeVerify'),'deposit','شارژ مستقیم کیف پول');
//        return redirect();
    }
    public function bookmark(Request $request,$id)
    {
        abort_if(!Auth::check(),401,'ابتدا باید وارد شوید');
        $bookmark=AdsBookMark::where(['advertisings_id'=>$id,'user_id'=>Auth::id()])->first();
        if ($bookmark)
        {
            $bookmark->delete();
            $msg= 'آگهی از لیست ذخیره ها حذف شد';
        }
        else{
            AdsBookMark::create([
                'advertisings_id' =>$id,
                'user_id'         => Auth::id()
            ]);
            $msg='‌ذخیره آگهی با موفقیت انجام شد ';
        }

        session()->flash('success',$msg);
        return redirect()->back();
    }
    public function getBookmarkedAds()
    {
        return getAds()->with('bookmark')->whereHas('bookmark',function ($query){
            $query->where('user_id',Auth::id());
        })->limit(10)->get();
    }
}
