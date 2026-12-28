<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\In;
use Inertia\Inertia;
use Laravel\Jetstream\Rules\Role;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $dataList=Category::orderBy('title','DESC')->paginate();
        $paginatedLinks=paginationLinks($dataList);
        return Inertia::render('Dashboard/Category/List',[
            'dataList'       => $dataList,
            'paginatedLinks' => $paginatedLinks
        ]);
    }
    public function store(Request $request)
    {
        $request->validateWithBag('categoryForm',[
            'title'  =>  ['required','max:100'],
            'ename'  => ['required','max:200','unique:categories,ename']
        ],[],['ename'=> 'نام انگلیسی','title'=>'عنوان']);
        $data=new Category($request->all());
        $imageUrl=upload_file($request,'pic','uploads');
        $data->image_url=$imageUrl;
        $data->url=get_url($request->get('ename'));
        $data->save();
        session()->flash('success','دسته بندی با موفقیت ثبت شد');
        return redirect()->route('dashboard.categories.list');
    }
    public function edit($id)
    {
        $data=Category::findOrFail($id);
        return Inertia::render('Dashboard/Category/Edit',[
            'data' => $data
        ]);
    }
    public function update(Request $request,$id)
    {
        $data=Category::findOrFail($id);
        $request->validateWithBag('categoryForm',[
            'title'  =>  ['required','max:100'],
            'ename'  => 'required|unique:categories,ename,'.$id
        ],[],['ename'=> 'نام انگلیسی','title'=>'عنوان']);

        $imageUrl=upload_file($request,'pic','uploads');
        if (!empty($imageUrl)) {
            remove_file($data->imageUrl, 'uploads');
            $data->image_url=$imageUrl;
        }
        $data->url=get_url($request->get('ename'));
        $data->update($request->all());
        session()->flash('success','دسته بندی با موفقیت ویرایش شد');
        return redirect()->route('dashboard.categories.list');
    }
    public function destroy($id)
    {
        $data=Category::findOrFail($id);
        if ($data->forceDelete())
        {
            session()->flash('success','دسته بندی با موفقیت حذف شد');
        }
        else{
            session()->flash('error','حذف دسته بندی با خطا مواجه شد');
        }
        return redirect()->route('dashboard.categories.list');
    }
}
