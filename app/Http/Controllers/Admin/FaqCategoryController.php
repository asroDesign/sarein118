<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Possibilities\FaqCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FaqCategoryController extends Controller
{
    public function index(Request $request)
    {
        $dataList=FaqCategory::orderBy('title','ASC')->paginate();
        $paginatedLinks = paginationLinks($dataList);
        return Inertia::render('Dashboard/Possibilities/FaqCategory',
            compact('dataList','paginatedLinks'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('faqCategoryForm',[
            'title' => ['required','unique:faq_categories']
        ],[],['title'=>'عنوان']);
        FaqCategory::create($request->all());
        session()->flash('success','دسته جدید با موفقیت ثبت شد');
        return redirect()->back();
    }

    public function update(Request $request)
    {
        $item=FaqCategory::findOrFail($request['id']);
        $item->update($request->all());
        session()->flash('success','ویرایش دسته با موفقیت انجام شد');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $item=FaqCategory::findOrFail($request['id']);
        $item->delete();
        session()->flash('success','حذف آیتم با موفقیت انجام شد');
        return redirect()->back();
    }
}
