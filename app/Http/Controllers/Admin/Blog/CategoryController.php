<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Models\Blog\BlogCategory;
use App\Repository\Eloquent\BaseRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public $repository;
    public function __construct(BlogCategory $blogCategory)
    {
        $this->repository=new BaseRepository($blogCategory);
    }
    public function index(Request $request)
    {
        $attributes=$request->all();
        $attributes['orderBy']='id';
        $attributes['append']='image';
        $data=$this->repository->getAll($attributes);
        $dataList=$data['dataList'];
        $paginatedLinks=$data['paginatedLinks'];
        return Inertia::render('Dashboard/Blog/Category',
            compact('dataList','paginatedLinks','request'));
    }
    public function store(Request $request)
    {
        $user=Auth::user();
        $data=$request->validate(['title'=>'required|string|max:150','e_name'=>'required|string|max:180','pic'=>'nullable|image|mimes:jpeg,png,webp|max:5120']);
        unset($data['pic']);
        $data['create_user']=$user->id;
        $data['url']=get_url($request['e_name']);
        if ($request->hasFile('pic')){
            $data['image_url']=self::upload($request['pic'],'blog',$user->id,'blog');
        }
        $this->repository->create($data);
        return redirect()->back()->with('success','ثبت دسته بندی وبلاگ با موفقیت انجام شد');
    }
    public function update(Request $request)
    {
        $user=Auth::user();
        $blog=BlogCategory::findOrFail($request->route('id'));
        $data=$request->validate(['title'=>'required|string|max:150','e_name'=>'required|string|max:180','pic'=>'nullable|image|mimes:jpeg,png,webp|max:5120']);
        unset($data['pic']);
        $data['url']=get_url($request['e_name']);
        $data['update_user']=$user->id;
        if ($request->hasFile('pic'))
        {
            $data['image_url']=self::upload($request['pic'],'blog',$user->id,'blog');
        }
        $this->repository->update($data,$request->route('id'));
        if (isset($data['image_url']) && $blog->image_url) {
            Storage::disk('public')->delete([$blog->image_url, 'thumbnails/'.$blog->image_url]);
        }
        return redirect()->back()->with('success','ویرایش دسته بندی وبلاگ با موفقیت انجام شد');
    }
    public function destroy(Request $request)
    {
        $this->repository->delete($request->route('id'));
        return redirect()->back()->with('success','حذف دسته بندی وبلاگ با موفقیت انجام شد');
    }
    public function restore(Request $request)
    {
        $this->repository->restore($request->validate(['id'=>'required|integer'])['id']);
        return redirect()->back()->with('success','بازگردانی دسته بندی با موفقیت انجام شد');
    }
}
