<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $categories=Category::orderBy('title','ASC')->select('id','title','image_url')->get();
        return Inertia::render('Dashboard/Property/Index',[
            'categories' => $categories
        ]);
    }
    public function view($id)
    {
        $property=Property::where('category_id',$id)->orderBy('title','ASC')->get();
        return $property;
        $array=array();
        foreach ($property as $key=>$v)
        {
            $array['title'][$v->id]=$v->title;
            $array['icon'][$v->id]=$v->icon;
            $array['status'][$v->id]=$v->status??1;
            $array['id'][$v->id]=$v->id;
        }
        $array=array_merge($array,[
            'category_id'=>$id
        ]);
        return $array;
    }
    public function submit(Request $request)
    {
//        $request->validateWithBag('propertyForm',[
//            'title'        => ['required','string','max:100'],
//            'title.*'      => ['required','string','max:100'],
//            'category_id'  => ['required','exists:categories,id'],
//            'pic.*'        => ['nullable','mimes:jpeg,png,bmp,jpg'],
//            'status.*'     => ['required',Rule::in([0,1])],
//        ],[],['title.*'=>'عنوان','pic.*'=>'تصویر','status.*'=>'وضعیت']);
        foreach ($request['title'] as $key=>$value)
        {
            $property=array_key_exists('id',$request->all()) && array_key_exists($key,$request['id']) ? Property::firstWhere('id',$request['id'][$key]) : null;
            $file_name=$property->icon ?? null;
            if ($request->hasFile('pic.'.$key))
            {
                $file = $request->file('pic.'.$key);
                $request->validate(['pic.'.$key=>'image|mimes:jpeg,png,webp|max:2048']);
                $file_name = upload($file,'icon',null,'properties');
            }
            Property::updateOrCreate(
                    ['id'=>array_key_exists('id',$request->all()) && array_key_exists($key,$request['id']) ?  $request['id'][$key] : null] ,
                    [
                    'title'       => $value,
                    'icon'        => $file_name ,
                    'status'      =>  $request['status'][$key]??1 ,
                    'category_id' => $request['category_id'],
                ]);
        }
        session()->flash('success','ثبت اطلاعات با موفقیت انجام شد');
        return redirect()->route('dashboard.properties.index');
    }
    public function destroy($id)
    {
        $property=Property::findOrFail($id);
        if ($property->icon && strpos($property->icon,'properties/')===0) \Storage::disk('uploads')->delete($property->icon);
        $property->forceDelete();
        session()->flash('error','حذف اطلاعات با موفقیت انجام شد');
        return redirect()->route('dashboard.properties.index');
    }
}
