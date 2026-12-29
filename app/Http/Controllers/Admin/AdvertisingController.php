<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdvertisingRequest;
use App\Http\Requests\AdvertisingStoreRequest;
use App\Models\AdvertisigInfo;
use App\Models\Advertising;
use App\Models\AdvertisingGallery;
use App\Models\Category;
use App\Models\City;
use App\Models\FormOption;
use App\Models\Province;
use App\Models\Type;
use App\Models\User;
use App\Notifications\SMSNotification;
use App\Repository\Eloquent\BaseRepository;
use App\Rules\CheckMobileNumberFormat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AdvertisingController extends Controller
{
    protected $repository;
    public function __construct(Advertising $advertising)
    {
        $this->repository=new BaseRepository($advertising);
    }

    public function index(Request $request)
    {
        $dataList=Advertising::with(['type','category','user'])->orderBy('id','DESC');
        if(inTrashed($request->all()))
        {
            $dataList=$dataList->onlyTrashed();
        }
        if (array_key_exists('string',$request->all()) && !empty($request['string'])){
            $string=$request['string'];
            $dataList=$dataList->where('title','like','%'.$string.'%')->orWhere('description','like','%'.$string.'%')
                ->orWhereHas('user',function ($query) use($string){
                    $query->where('mobile','like','%'.$string.'%');
                });
        }
        $dataList=$dataList->paginate();
        $paginatedLinks=paginationLinks($dataList);
        return Inertia::render('Dashboard/Advertising/List',[
           'dataList' => $dataList,
            'paginatedLinks' => $paginatedLinks
        ]);
    }
    public function create()
    {
        $province=Province::select('id','title')->orderBy('title','ASC')->get();
        $cities=City::select('province_id','id','title')->orderBy('title','ASC')->get();
        $category=Category::select('id','title','image_url')->orderBy('title','ASC')->get();
        $type=Type::market()->select('id','title')->orderBy('title','ASC')->get();
        return Inertia::render('Dashboard/Advertising/Create',[
            'types'      => $type,
            'categories' => $category,
            'cities'     => $cities,
            'provinces'  => $province
        ]);
    }
    public function store(AdvertisingStoreRequest $request)
    {
        return $this->saveListing($request);
    }

    public function update(AdvertisingStoreRequest $request, $id)
    {
        return $this->saveListing($request, $id);
    }

    private function saveListing(AdvertisingStoreRequest $request, $id = null)
    {
        $created = [];
        $obsolete = [];
        try {
            DB::transaction(function () use ($request, $id, &$created, &$obsolete) {
                $listing = $id === null ? new Advertising : Advertising::lockForUpdate()->findOrFail($id);
                $data = $request->validated();
                if (!$listing->exists) {
                    $listing->user_id = $request->user()->id;
                    if ($request->boolean('for_customer')) {
                        $customer = User::firstOrCreate(['mobile'=>$data['customer_mobile']], [
                            'password'=>Hash::make(generatePassword(6)), 'role'=>'user'
                        ]);
                        $listing->user_id = $customer->id;
                        $customer->notify(new SMSNotification($customer->mobile, 'آگهی شما در سامانه ثبت شد.'));
                    }
                    $listing->exp_date = now()->addDays(Type::findOrFail($data['type_id'])->exp_date_ads);
                    $listing->url = get_url($data['title']);
                } else {
                    unset($data['for_customer']);
                }
                if ((int)$request->user()->is_admin === 1 && isset($data['is_certified'])) {
                    $listing->is_certified = $request->boolean('is_certified');
                }
                unset($data['is_certified']);
                $listing->fill(\App\Support\HousingPrice::normalize($data,Type::market()->findOrFail($data['type_id'])->market_kind));
                $listing->description = \App\Support\RichText::sanitize($data['description']);
                $listing->meta = \Illuminate\Support\Str::limit(strip_tags($listing->description), 150, '');
                $listing->property_id = $data['property_id'] ?? [];
                $extra = (array)($listing->getOriginal('extraData') ?? []);
                $listing->extraData = array_filter($extra, function ($key) {
                    return !is_numeric($key);
                }, ARRAY_FILTER_USE_KEY) + array_filter($data['extraData'] ?? [], 'is_numeric', ARRAY_FILTER_USE_KEY);
                if ($request->boolean('agreement_amount')) $listing->amount = null;
                if ($request->hasFile('pic')) {
                    $obsolete[] = $listing->image_url;
                    $listing->image_url = $created[] = upload($request->file('pic'), 'ads', $listing->user_id, 'ads');
                }
                if (($listing->extraData->payment_required ?? false) && (int)$listing->status === 1) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['status'=>'هزینه آگهی هنوز تسویه نشده است.'])->errorBag('adsStoreForm');
                }
                $listing->save();
                $details = AdvertisigInfo::where('advertisig_id',$listing->id)->get();
                foreach ($details as $detail) {
                    if (preg_match('/^(form|amenity)_\d+$/',$detail->key)) $detail->delete();
                }
                foreach (\App\Models\Property::whereIn('id',$listing->property_id)->get() as $property) {
                    $listing->info()->create(['key'=>'amenity_'.$property->id,'name'=>$property->title,'value'=>'دارد']);
                }
                foreach (\App\Models\CategoryFormOption::with('form_option')->where('category_id',$listing->category_id)->get() as $link) {
                    $field = $link->form_option;
                    if (!$field || !$field->status) continue;
                    $value = $data['extraData'][$field->id] ?? null;
                    if ($value === null || $value === '' || $value === []) continue;
                    $listing->info()->create(['key'=>'form_'.$field->id, 'name'=>$field->name,
                        'value'=>is_array($value) ? implode('، ',$value) : $value]);
                }
                foreach (['area'=>['متراژ',' متر مربع'], 'rooms'=>['اتاق خواب',' اتاق'], 'floor'=>['طبقه','']] as $key=>$label) {
                    $query = AdvertisigInfo::where('advertisig_id', $listing->id)->where('key', $key);
                    if (!isset($data[$key])) $query->delete();
                    else AdvertisigInfo::updateOrCreate(['advertisig_id'=>$listing->id,'key'=>$key],
                        ['name'=>$label[0], 'value'=>$data[$key].$label[1]]);
                }
                foreach ($listing->gallery()->whereIn('id', $data['deleted_gallery'] ?? [])->get() as $photo) {
                    $obsolete[] = $photo->image_url;
                    $photo->forceDelete();
                }
                foreach ($request->file('gallery', []) as $file) {
                    $path = $created[] = upload($file, 'gallery', $listing->user_id, 'ads');
                    $listing->gallery()->create(['image_url'=>$path]);
                }
            });
        } catch (\Throwable $exception) {
            \Storage::disk('uploads')->delete($created);
            throw $exception;
        }
        foreach (array_filter($obsolete) as $path) {
            if (strpos($path, 'ads/') === 0) \Storage::disk('uploads')->delete($path);
        }
        return redirect()->route('dashboard.ads.list')->with('success','آگهی ذخیره شد.');
    }

    public function view($id)
    {
        $province=Province::select('id','title')->get();
        $cities=City::select('province_id','id','title')->get();
        $data=Advertising::with(['gallery','info'])->findOrFail($id);
        $extra = (array)$data->extraData;
        foreach ($data->info as $info) {
            if (preg_match('/^form_(\d+)$/',$info->key,$match) && !array_key_exists($match[1],$extra)) {
                $field = FormOption::find($match[1]);
                $extra[$match[1]] = $field && $field->type === 'checkbox' ? explode('، ',$info->value) : $info->value;
            }
        }
        $data->extraData = (object)$extra;
        $category=Category::select('id','title','image_url')->orderBy('title','ASC')->get();
        $type=Type::market()->select('id','title')->orderBy('title','ASC')->get();
        return Inertia::render('Dashboard/Advertising/Edit',[
            'types'      => $type,
            'categories' => $category,
            'ads'        => $data,
            'cities'     => $cities,
            'provinces'  => $province
        ]);
    }
    public function changeStatus($id)
    {
        $ads=Advertising::findOrFail($id);
        abort_if(!$ads->status && !Type::market()->whereKey($ads->type_id)->exists(),422,'نوع معامله فعال یا مجاز نیست.');
        abort_if(!$ads->status && ($ads->extraData->payment_required ?? false),422,'هزینه آگهی هنوز تسویه نشده است.');
        $ads->status==0 ?  $ads->status=1 : $ads->status=0;
        $ads->update();
        session()->flash('success','تغییر وضعیت آگهی با موفقیت انجام شد');
        return redirect()->back();
    }
    public function destroy($id)
    {
        abort_unless((int) auth()->user()->is_admin === 1, 403);
        DB::transaction(function () use ($id) {
            Advertising::lockForUpdate()->findOrFail($id)->delete();
        });
        return back()->with('success','آگهی حذف شد.');
    }
    public function restore($id){
        $this->repository->restore($id);
        return redirect()->back()->with('success','بازیابی آگهی با موفقیت انجام شد');
    }
}
