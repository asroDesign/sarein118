<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\EstateSubmissionRequest;
use App\Models\{Category,CategoryFormOption,City,Province,Type,Property};
use App\Support\EstateSeo;
use Illuminate\Http\Request;
use Illuminate\Http\File;
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Support\Str;

class EstateSubmissionController extends Controller
{
    public function create(Request $request)
    {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        if (!$request->user()) $request->session()->put('url.intended',route('adsSubmit'));
        $seo=EstateSeo::make();
        $seo['title']='ثبت آگهی ملک | '.$seo['brand'];
        $seo['noindex']=true;
        $seo['schema']['name']=$seo['title'];
        return view('estate.submit',[
            'seo'=>$seo,
            'categories'=>Category::where('status',1)->orderBy('title')->get(),
            'types'=>Type::market()->orderBy('title')->get(),
            'provinces'=>Province::where('is_active',1)->orderBy('title')->get(),
            'cities'=>City::orderBy('title')->get(),
            'properties'=>Property::where('status',1)->orderBy('title')->get(),
            'categoryFormOptions'=>CategoryFormOption::with('form_option')->get()->filter(function($item){ return $item->form_option && (int)$item->form_option->status===1; })->values(),
        ]);
    }

    public function store(EstateSubmissionRequest $request)
    {
        $data=$request->validated();
        $type=Type::market()->findOrFail($data['type_id']);
        $data=\App\Support\HousingPrice::normalize($data,$type->market_kind);
        $needsPayment=(bool)$type->is_planed && ($type->amount-$type->offer)>0 && !in_array($request->user()->role,['admin','consultant']);
        $pending=$request->hasSession() ? (array)$request->session()->get('estate_pending_uploads',[]) : [];
        $files=[];
        try {
            $id=DB::transaction(function() use($request,$data,$type,&$needsPayment,$pending,&$files) {
                $package = null;
                if ($needsPayment) {
                    $package = DB::table('estate_payments')->where('user_id',$request->user()->id)
                        ->where('purpose','package')->whereNotNull('paid_at')->where('remaining','>',0)
                        ->where('expires_at','>',now())->orderBy('expires_at')->orderBy('id')->lockForUpdate()->first();
                    if ($package) {
                        DB::table('estate_payments')->where('id',$package->id)->decrement('remaining');
                        $needsPayment = false;
                    }
                }
                $image=null;
                if($request->hasFile('pic')) {
                    $image=\App\Support\ListingImage::store($request->file('pic'));
                    if (!$image) throw new \RuntimeException('Could not store listing image.');
                    $files[]=$image;
                } elseif(!empty($pending['pic'][0]['path']) && Storage::disk('local')->exists($pending['pic'][0]['path'])) {
                    $image=\App\Support\ListingImage::store(new File(Storage::disk('local')->path($pending['pic'][0]['path'])));
                    if (!$image) throw new \RuntimeException('Could not restore listing image.');
                    $files[]=$image;
                }
                $now=now();
                // Explicit fields prevent clients from publishing listings or choosing another owner.
                $id=DB::table('advertisings')->insertGetId([
                    'user_id'=>$request->user()->id,'province_id'=>$data['province_id'],'city_id'=>$data['city_id'],
                    'category_id'=>$data['category_id'],'type_id'=>$type->id,'title'=>$data['title'],
                    'description'=>\App\Support\RichText::sanitize($data['description']),'meta'=>Str::limit(strip_tags($data['description']),150,''),
                    'url'=>Str::uuid()->toString(),'address'=>$data['address'],'image_url'=>$image,
                    'deposit_amount'=>$data['deposit_amount'],'monthly_rent'=>$data['monthly_rent'],'district'=>$data['district']??null,
                    'amount'=>$request->boolean('agreement_amount')?null:($data['amount']??null),
                    'agreement_amount'=>$request->boolean('agreement_amount'),'show_info'=>$request->boolean('show_info'),
                    'instantaneous'=>$request->boolean('instantaneous'),'is_request'=>$request->boolean('is_request'),
                    'request_consultant'=>$request->boolean('request_consultant'),'status'=>0,'is_vip'=>0,
                    'lat'=>$data['lat']??null,'lng'=>$data['lng']??null,
                    'property_id'=>json_encode($data['property_id']??[]),'extraData'=>json_encode(['payment_required'=>$needsPayment, 'package_payment'=>$package->id ?? null, 'fee'=>max(0,$type->amount-$type->offer)] + array_filter($data['extraData'] ?? [], 'is_numeric', ARRAY_FILTER_USE_KEY)),
                    'exp_date'=>now()->addDays(max(1,(int)$type->exp_date_ads)),'created_at'=>$now,'updated_at'=>$now,
                ]);
                foreach(['area'=>['متراژ',' متر مربع'],'rooms'=>['اتاق خواب',' اتاق'],'floor'=>['طبقه','']] as $key=>$label) {
                    if(isset($data[$key])) DB::table('advertisig_infos')->insert(['advertisig_id'=>$id,'key'=>$key,'name'=>$label[0],'value'=>$data[$key].$label[1],'created_at'=>$now,'updated_at'=>$now]);
                }
                foreach(Property::whereIn('id',$data['property_id']??[])->get() as $property) {
                    DB::table('advertisig_infos')->insert(['advertisig_id'=>$id,'key'=>'amenity_'.$property->id,'name'=>$property->title,'value'=>'دارد','created_at'=>$now,'updated_at'=>$now]);
                }
                $configuredOptions=CategoryFormOption::with('form_option')->where('category_id',$data['category_id'])->whereHas('form_option',function($query){$query->where('status',1);})->get();
                foreach($configuredOptions as $link) {
                    $option=$link->form_option;
                    if(!$option) continue;
                    $value=$data['extraData'][$option->id]??null;
                    if($value===null || $value==='' || $value===[]) continue;
                    DB::table('advertisig_infos')->insert([
                        'advertisig_id'=>$id,'key'=>'form_'.$option->id,'name'=>$option->name,
                        'value'=>is_array($value)?implode('، ',array_map('strval',$value)):(string)$value,
                        'created_at'=>$now,'updated_at'=>$now,
                    ]);
                }
                $galleryUploads=$request->hasFile('gallery') ? $request->file('gallery',[]) : [];
                if(!$galleryUploads) $galleryUploads=array_map(function($item){return $item['path']??null;},(array)($pending['gallery']??[]));
                foreach($galleryUploads as $file) {
                    if(is_string($file)) {
                        if(!Storage::disk('local')->exists($file)) continue;
                        $path=\App\Support\ListingImage::store(new File(Storage::disk('local')->path($file)));
                    } else {
                        $path=\App\Support\ListingImage::store($file);
                    }
                    if (!$path) throw new \RuntimeException('Could not store gallery image.');
                    $files[]=$path;
                    DB::table('advertising_galleries')->insert(['advertisig_id'=>$id,'image_url'=>$path,'created_at'=>$now,'updated_at'=>$now]);
                }
                // Persist the admin inbox notification locally: Pusher downtime must not lose an ad.
                foreach(DB::table('users')->where('is_admin',1)->pluck('id') as $admin) DB::table('messages')->insert([
                    'user_id'=>$admin,'role'=>'admin_notify','subject'=>'آگهی جدید برای بررسی',
                    'value'=>'آگهی شماره '.$id.' برای بررسی ثبت شد.'.($needsPayment?' این آگهی پیش از انتشار نیازمند تسویه هزینه نوع آگهی است.':''),
                    'created_at'=>$now,'updated_at'=>$now,
                ]);
                return $id;
            });
        } catch (\Throwable $exception) {
            Storage::disk('uploads')->delete($files);
            report($exception);
            return back()->withInput($request->except(['pic','gallery','_token']))->withErrors(['submission'=>'ثبت آگهی انجام نشد. اطلاعات فرم حفظ شده است؛ لطفاً دوباره تلاش کنید.']);
        }
        foreach(array_merge((array)($pending['pic']??[]),(array)($pending['gallery']??[])) as $item) if(!empty($item['path'])) Storage::disk('local')->delete($item['path']);
        if (!$request->hasSession() || $request->expectsJson()) {
            return response()->json(['id'=>$id, 'payment_required'=>$needsPayment, 'mag'=>'آگهی ثبت شد.']);
        }
        $request->session()->forget('estate_pending_uploads');
        if ($request->routeIs('user.adsStore')) return redirect()->route('user.ads.list')->with('success','آگهی ثبت شد.');
        return redirect()->route('adsSubmit')->with('submission_id',$id)->with('success','آگهی شما با کد '.$id.' ذخیره شد و پس از بررسی مدیریت نمایش داده می‌شود.')->with('payment_pending',$needsPayment);
    }
}
