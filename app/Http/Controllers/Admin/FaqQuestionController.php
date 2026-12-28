<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Possibilities\FaqCategory;
use App\Models\Possibilities\FaqQuestion;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FaqQuestionController extends Controller
{
    public function index(Request $request)
    {
        $dataList=FaqQuestion::with('category')->orderBy('title','ASC')->paginate();
        $paginatedLinks = paginationLinks($dataList);
        $categories=FaqCategory::orderBy('title','ASC')->get();

        return Inertia::render('Dashboard/Possibilities/Faq',
            compact('dataList','paginatedLinks','categories'));
    }

    public function store(Request $request)
    {
        $request->validateWithBag('faqForm',[
            'title' => ['required','max:250'],
            'body'  => ['required'],
            'faq_category_id' => ['required','exists:faq_categories,id'],
            'location' => ['required']
        ],[],['title'=>'عنوان','location'=>'محل نمایش','faq_category_id'=>'دسته بندی سوال متداول']);
        FaqQuestion::create($request->all());
        session()->flash('success','پرسش متداول جدید با موفقیت ثبت شد');
        return redirect()->back();
    }

    public function update(Request $request)
    {
        $FaqQuestion=FaqQuestion::findOrFail($request['id']);
        $FaqQuestion->update($request->all());
        session()->flash('success','ویرایش پرسش متداول با موفقیت انجام شد');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $FaqQuestion=FaqQuestion::findOrFail($request['id']);
        $FaqQuestion->delete();
        session()->flash('success','حذف آیتم با موفقیت انجام شد');
        return redirect()->back();
    }
}
