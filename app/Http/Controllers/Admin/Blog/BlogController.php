<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Possibilities\BlogSubmitRequest;
use App\Models\Blog\Blog;
use App\Models\Blog\BlogCategory;
use App\Repository\Eloquent\BaseRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class BlogController extends Controller
{
    public $repository;
    public function __construct(Blog $blog)
    {
        $this->repository=new BaseRepository($blog);
    }

    public function index(Request $request)
    {
        $attributes=$request->all();
        $attributes['orderBy']='id';
        $attributes['relation']=['creator','category'];
        $data=$this->repository->getAll($attributes);
        $dataList=$data['dataList'];
        $paginatedLinks=$data['paginatedLinks'];
        return Inertia::render('Dashboard/Blog/BlogList',
            compact('dataList','paginatedLinks','request'));
    }
    public function create()
    {
        $categories=BlogCategory::orderBy('title','ASC')->select('title','id')->get();
        return Inertia::render('Dashboard/Blog/Create',compact('categories'));
    }
    public function store(BlogSubmitRequest $request)
    {
        $user=Auth::user();
        $data=$request->validated();
        unset($data['pic']);
        $data['create_user']=$user->id;
        if ($request->hasFile('pic')){
            $data['image_url']=self::upload($request['pic'],'blog',$user->id,'blog');
            create_fit_pic(Storage::disk('public')->path($data['image_url']), $data['image_url']);
        }
        $data['url']=get_url($request['e_name']);
        $data['keyword']=json_encode($request['keyword']??[]);
        $this->repository->create($data);
        return redirect()->route('dashboard.blogs.list')->with('success','ثبت بلاگ با موفقیت انجام شد');
    }
    public function show(Request $request)
    {
        $data=Blog::findOrFail($request->route('id'))->append(['image']);
        $categories=BlogCategory::orderBy('title','ASC')->select('title','id')->get();
        return Inertia::render('Dashboard/Blog/Edit',compact('categories','data'));
    }
    public function update(BlogSubmitRequest $request)
    {
        $user=Auth::user();
        $blog=Blog::findOrFail($request->route('id'));
        $data=$request->validated();
        unset($data['pic']);
        $data['update_user']=$user->id;
        $data['url']=get_url($request['e_name']);
        if ($request->hasFile('pic'))
        {
            $data['image_url']=self::upload($request['pic'],'blog',$user->id,'blog');
            create_fit_pic(Storage::disk('public')->path($data['image_url']), $data['image_url']);
        }

        $data['keyword']=json_encode($request['keyword']??[]);
        $this->repository->update($data,$request->route('id'));
        if (isset($data['image_url']) && $blog->image_url) {
            Storage::disk('public')->delete([$blog->image_url, 'thumbnails/'.$blog->image_url]);
        }
        return redirect()->route('dashboard.blogs.list')->with('success','ویرایش بلاگ با موفقیت انجام شد');
    }
    public function destroy(Request $request)
    {
        $this->repository->delete($request->route('id'));
        return redirect()->back()->with('success','حذف بلاگ با موفقیت انجام شد');
    }
    public function restore(Request $request)
    {
        $this->repository->restore($request->validate(['id'=>'required|integer'])['id']);
        return redirect()->back()->with('success','بازگردانی وبلاگ با موفقیت انجام شد');
    }
}
