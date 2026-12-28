<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryFormOption;
use App\Models\FormOption;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class FormsController extends Controller
{
    public function index(Request $request)
    {
        $dataList=FormOption::orderBy('id','DESC')->paginate();
        $categories=Category::orderBy('title','ASC')->get();
        return Inertia::render('Dashboard/Forms/FormsList',[
            'dataList'   => $dataList,
            'type'       => FormOption::type(),
            'categories' => $categories,
        ]);
    }
    public function store(Request $request)
    {

        $data= FormOption::updateOrCreate(['id'=>$request['id']??null],[
            'name'  => $request['name'],
            'key'   => get_url($request->get('key')),
            'type'  => $request['type'],
            'value' => $request['value']
        ]);
         if (!$data){
             session()->flash('error','ثبت اطلاعات با خطا مواجه شد');
         }
         else{
             session()->flash('success','ثبت اطلاعات با موفقیت انجام شد');
         }
         return back();
    }
    public function destroy($id)
    {
        $data=FormOption::findOrFail($id);
        if (!$data->delete()){
            session()->flash('error','حذف پاارمتر با خطا مواجه شد');
        }
        else{
            session()->flash('success','حذف پارامتر با موفقیت انجام شد');
        }
        return back();
    }
    public function categoryFormStore(Request $request)
    {
       $s=CategoryFormOption::where('form_option_id',$request['form_option_id'])->get();
        $cat=[];
        foreach ($s as $value)
        {
           if (!in_array($value->category_id,$request->input('category_id',[])))
           {
               $value->delete();
           }
           else{
               $cat[]=$value->category_id;
           }
        }
        foreach (array_diff($request->input('category_id',[]),$cat) as $v)
        {
            CategoryFormOption::create([
                'category_id'    => $v,
                'form_option_id' => $request['form_option_id']
            ]);
        }
        session()->flash('success','ثبت اطلاعات با موفقیت انجام شد');
        return back();
    }
    public function getFormOptionsByForm_option_id($id)
    {
        $data=CategoryFormOption::where('form_option_id',$id)->get();
        $array=array();
        foreach ($data as $v)
        {
            $array['category_id'][]=$v->category_id;
        }
        $array['form_option_id']=$id;
        return $array;
    }
    public function getFormOptionsByCategory_id($id)
    {
        $formOptions=CategoryFormOption::with('form_option')->where('category_id',$id)->get();
        $property=Property::where(['category_id'=>$id,'status'=>1])->orderBy('title','ASC')->get();
        return response()->json([
            'formOptions'  => $formOptions,
            'property'     => $property
        ]);
    }
}
