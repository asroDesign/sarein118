<?php

namespace App\Models;

use App\Lib\FileHelper;
use App\Notifications\SMSNotification;
use App\Rules\CheckMobileNumberFormat;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

class Advertising extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable=['user_id','province_id','city_id','show_info','title','description','meta','image_url','url',
        'is_vip','status','exp_date','lat','lng','is_request','address','type_id','category_id','instantaneous',
        'for_customer','agreement_amount','amount','monthly_rent','deposit_amount','district','extraData','property_id','request_consultant'];
    protected $casts=[
        'extraData'  => 'object',
        'tour_scenes' => 'array',
        'property_id' =>'array'
    ];
    public function scopePublished($query)
    {
        return $query->where('advertisings.status', 1)->where('advertisings.exp_date', '>=', now())
            ->whereIn('advertisings.type_id',Type::market()->select('id'));
    }

    public function scopeSaleOffers($query)
    {
        return $query->where('advertisings.status',1)->where('advertisings.exp_date','>=',now())
            ->whereIn('advertisings.type_id',Type::market(true)->select('id'))
            ->where('is_request',0)->where('url','not like','estate-demo-%');
    }

    public function scopeRentalOffers($query,$kind)
    {
        $labels = $kind==='deposit' ? Type::DEPOSIT : Type::MONTHLY;
        return $query->published()->whereIn('type_id',Type::rentals()->whereIn('title',$labels)->select('id'))
            ->where('is_request',0)->where('url','not like','estate-demo-%');
    }

    public static function getDate($request)
    {
        $string='?';
        $data=Advertising::published()->with(['info','category','type','city'])->orderBy('id','DESC');
        if (array_key_exists('string',$request) && !empty($request['string']))
        {
            $data->where(function ($query) use ($request) {
                $term = '%'.$request['string'].'%';
                $query->where('title','like',$term)->orWhere('description','like',$term);
            });
            $string=create_paginate_url($string,'string='.$request['string']);
        }
        if (array_key_exists('lat',$request) && !empty($request['lat']))
        {
            $data->where(function ($query) use ($request) {
                $query->where('lat','like','%'.$request['lat'].'%');
                if (isset($request['lng'])) $query->orWhere('lng','like','%'.$request['lng'].'%');
            });
            $string=create_paginate_url($string,'lat='.$request['lat']);
        }
        if (array_key_exists('province_id',$request) && !empty($request['province_id']))
        {
            $data=$data->where('province_id',$request['province_id']);
            $string=create_paginate_url($string,'province_id='.$request['province_id']);
        }
        if (array_key_exists('city_id',$request) && !empty($request['city_id']))
        {
            $data=$data->where('city_id',$request['city_id']);
            $string=create_paginate_url($string,'city_id='.$request['city_id']);
        }
        if (array_key_exists('category_id',$request) && !empty($request['category_id']))
        {
            $data=$data->where('category_id',$request['category_id']);
            $string=create_paginate_url($string,'category_id='.$request['category_id']);
        }
        if (array_key_exists('type_id',$request) && !empty($request['type_id']))
        {
            $data=$data->where('type_id',$request['type_id']);
            $string=create_paginate_url($string,'type_id='.$request['type_id']);
        }

        if (array_key_exists('PerPage',$request))
        {
            $data=$data->paginate($request['PerPage']);
            $data->withPath($string);
        }
        else{
            $data=$data->get();
        }
        return $data;
    }

    public static function store($request)
    {
        if ($request->get('for_customer')==1 && $request->isMethod('post'))
        {
            $user=User::firstOrCreate([
                'mobile'   => $request['customer_mobile'],],[
                'password' => Hash::make(generatePassword(6)),
                'role'     => 'user'
            ]);
            $message=sprintf('مشتری عزیز آگهی تحت عنوان %s برای شما در سامانه %s ثبت شد. از آدرس زیر می توانید وارد محیط کاربری خود شده و آگهی ثبت شده را مشاهده نمایید.%s',$request['title'],env('APP_NAME'),url('login'));
            $user->notify(new SMSNotification($user->mobile,$message));
        }
        else{
            $user=Auth::user();
        }
//        $image=upload_label_file($request,'pic','ads',rand(1000,9999));
        $ads=Advertising::find( $request['id']);
        $image=$ads ? $ads->image_url : null;

//        create_fit_pic('files/ads/'.$image,$image);

        if($request->has('id') ){
            $image=$ads->image_url;
            if ($user->role=='user'){
                $user->notify(new SMSNotification($user->mobile,sprintf('آگهی شما با عنوان %s در سامانه %s ثبت شد. پس از تایید مدیریت نمایش داده خواهد شد. برای ارسال آگهی در شبکه های مجازی می توانید از لینک زیر استفاده کنید. %s',$ads->title,env('APP_NAME'),route('advertisingShow',['id'=>$ads->id]))));
            }
        }
        if ($request->hasFile('pic')){
            $image=upload($request['pic'],'ads',$user->id,'ads');

            if ($image && array_key_exists('id',$request->all()))
            {

                Storage::disk('uploads')->delete($ads->image_url);
                try{
                    ImageOptimizer::optimize(storage_path("uploads/".$image));
                }catch (\Exception $exception){

                }
//            unlink('files/ads/'.$ads->image_url);
//            unlink('files/thumbnails/'.$ads->image_url);
            }
        }
        $exp_date=$ads ? $ads->exp_date : Carbon::now()->addDays(Type::find($request['type_id'])->exp_date_ads);
        $url=get_url($request['title']);
        $data=\App\Support\HousingPrice::normalize($request->all(), Type::market()->findOrFail($request['type_id'])->market_kind);
        $data=array_merge($data,[
            'user_id'      => $user->id,
            'image_url'    => $image,
            'url'          => $url,
            'exp_date'     => $exp_date,
            'meta'         => \Illuminate\Support\Str::limit(strip_tags($request['description']),150,''),
        ]);
        $ads= Advertising::updateOrCreate(['id'=>array_key_exists('id',$request->all()) ? $request['id'] : null],$data);

        foreach(['area'=>['متراژ',' متر مربع'],'rooms'=>['اتاق خواب',' اتاق'],'floor'=>['طبقه','']] as $field=>$label) {
            $value=$request->input($field);
            if($value===null || $value==='') {
                \App\Models\AdvertisigInfo::where('advertisig_id',$ads->id)->where('key',$field)->delete();
                continue;
            }
            \App\Models\AdvertisigInfo::updateOrCreate(
                ['advertisig_id'=>$ads->id,'key'=>$field],
                ['name'=>$label[0],'value'=>$value.$label[1]]
            );
        }
        if($ads->exists && is_array($request->input('deleted_gallery'))) {
            $ads->gallery()->whereIn('id',$request->input('deleted_gallery'))->get()->each(function($item) {
                Storage::disk('uploads')->delete($item->image_url);
                $item->delete();
            });
        }

//        if ($request['extraData'])
//        {
//            foreach ($request['extraData'] as $k=>$v)
//            {
//               if ($v)
//               {
//                   $formOption=FormOption::find($k);
//                   AdvertisigInfo::updateOrCreate([
//                       'advertisig_id' => $ads->id,
//                       'key'           => $formOption->key,
//                       ],[
//                       'name'          => $formOption->name,
//                       'value'         => is_array($v) ? json_encode($v) : $v
//                   ]);
//               }
//            }
//        }
//        if ($request['property_id'])
//        {
//            AdvertisigInfo::updateOrCreate([
//                'advertisig_id' => $ads->id,
//                'key'           => 'property_id',
//                ],[
//                'name'          => 'ویژگی ها',
//                'value'         => json_encode($request['property_id'])
//            ]);
//        }
        if ($request['gallery'])
        {
            AdvertisingGallery::store($request,$ads->id);
        }
        return $ads;
    }

    protected $appends=['user','image','human_date'];
    public function getUserAttribute()
    {
       if ($this->attributes['show_info']==1)
       {
           return User::find($this->attributes['user_id']);
       }
       else{
           return null;
       }
    }
    public function getHumanDateAttribute()
    {
        return Carbon::parse($this->attributes['created_at'])->diffForHumans();
    }
    public function getImageAttribute()
    {
       return FileHelper::url($this,'medium');
    }
    public function type()
    {
        return $this->belongsTo(Type::class)->withTrashed();
    }
    public function category()
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function info()
    {
        return $this->hasMany(AdvertisigInfo::class,'advertisig_id')
            ->where('key','!=','property_id');
    }
    public function properties()
    {
        return $this->hasOne(AdvertisigInfo::class,'advertisig_id')
            ->where('key','property_id')->withTrashed();
    }
    public function gallery()
    {
        return $this->hasMany(AdvertisingGallery::class,'advertisig_id');
    }
    public function province()
    {
        return $this->belongsTo(Province::class);
    }
    public function city(){
        return $this->belongsTo(City::class);
    }
    public function bookmark()
    {
        return $this->hasOne(AdsBookMark::class,'advertisings_id')->where('user_id',Auth::id());
    }
    public function bookmarks(){
        return $this->hasMany(AdsBookMark::class,'advertisings_id');
    }
    public function order()
    {
        return $this->hasMany(Order::class,'advertising_id');
    }
    public function delete()
    {
        $this->gallery()->delete();
        $this->properties()->delete();
        $this->info()->delete();
        return parent::delete(); // TODO: Change the autogenerated stub
    }
    public function forceDelete()
    {
        foreach ($this->gallery() as $gallery){
            remove_file($gallery->image_url,'ads');
        }
        $this->gallery()->forceDelete();
        $this->properties()->forceDelete();
        $this->info()->forceDelete();
        $this->bookmarks()->forceDelete();
        remove_file('$this->image_url','ads');
        remove_file('$this->image_url','thumbnails');
        return parent::forceDelete(); // TODO: Change the autogenerated stub
    }

    protected static function boot()
    {
        self::saving(function ($ad) {
            if ($ad->isDirty('status')) $ad->status_changed_at=now();
        });
        self::saved(function ($ad) {
            if ((int)$ad->status !== 1 || !$ad->exp_date || Carbon::parse($ad->exp_date)->isPast()) return;
            if (!$ad->wasRecentlyCreated && !$ad->wasChanged(['amount','agreement_amount','status','exp_date'])) return;
            if (!Type::market(true)->whereKey($ad->type_id)->exists()) return;
            $prices = \Illuminate\Support\Facades\DB::table('listing_prices')->where('listing_id',$ad->id);
            $last = $prices->latest('id')->first();
            $amount = $ad->agreement_amount ? null : $ad->amount;
            if (!$last || (string)$last->amount !== (string)$amount) {
                $prices->insert(['listing_id'=>$ad->id,'amount'=>$amount,'created_at'=>now()]);
            }
        });
        self::restored(function ($ads){
            $ads->bookmarks()->each(function ($bookmark){
                if ($bookmark) $bookmark->restore();
            });
            $ads->gallery()->onlyTrashed()->each(function ($gallery){
                if ($gallery) $gallery->restore();
            });
            $ads->properties()->each(function ($property){
                if ($property) $property->restore();
            });
            $ads->info()->onlyTrashed()->each(function ($info){
                if ($info) $info->restore();
            });
        });
        self::updated(function ($ads){
            if ($ads->wasChanged('status')){
                message_create($ads->user_id,sprintf('آگهی شما با عنوان %s توسط مدیریت تغییر وضعیت داده شد. %s',$ads->title,'<a class="text-indigo-400 px-2 border border-indigo-400" href="'.route('advertisingShow',['id'=>$ads->id]).'">مشاده آگهی</a>'),'تغییر وضعیت آگهی','user_notify');
            }
        });
        self::created(function ($ads){
            foreach (User::where('role','admin')->get() as $item) {
                message_create($item->id,sprintf('آگهی جدیدی توسط کاربر %s ثبت شده است. از %s می توانید آگهی را تایید کنید.',auth()->user()->fullName,'<a class="text-indigo-500 px-2 border-green-400" href="'.route('dashboard.ads.view',['id'=>$ads->id]).'">اینجا</a>'),'آگهی  جدید','admin_notify');
            }
        });
        parent::boot(); // TODO: Change the autogenerated stub
    }

    public function getGallery($featuredIncluded = false)
    {
        if (empty($this->gallery))
            return $this->gallery;
        $list_item = [];
        if ($featuredIncluded and $this->image_id) {
            $list_item[] = [
                'large' => FileHelper::url($this->image_id, 'full'),
                'thumb' => FileHelper::url($this->image_id, 'thumb')
            ];
        }
        foreach ($this->gallery as $k => $item) {
            $large = FileHelper::url($item, 'full');
            $thumb = FileHelper::url($item, 'thumb');
            $list_item[] = [
                'large' => $large,
                'thumb' => $thumb
            ];
        }
        return $list_item;
    }
    public function views(){
        return $this->hasMany(View::class,'model_id');
    }
}
