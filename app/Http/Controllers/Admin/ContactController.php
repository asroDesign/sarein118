<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Users\Contact;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $dataList=Contact::orderBy('id','DESC');

        if (array_key_exists('string',$request->all()) && !empty($request['string'])){
            $dataList=$dataList->where('title','like','%'.$request['string'].'%');
        }
        $dataList=$dataList->paginate();
        $paginatedLinks=paginationLinks($dataList);
        $dataList->each(function ($q){
            $q->append(['peoples']);
        });
        return Inertia::render('Dashboard/SMS/Contacts',compact('dataList','paginatedLinks'));
    }
    public function store(Request $request){
        $request->validateWithBag('contactsForm',[
            'title'  => ['required','string','max:150']
        ]);
        Contact::create([
            'title' => $request['title'],
            'peoples'  => json_encode($request['peoples'])
        ]);
        return redirect()->back()->with('message','گروه مخاطبین با موفقیت ایجاد شد');
    }
    public function update(Request  $request){
        $data=Contact::find($request['id']);
        $data->update([
            'title'  => $request['title'],
            'peoples'  => json_encode($request['peoples'])
        ]);
        return redirect()->back()->with('message','گروه مخاطبین با موفقیت ویرایش شد');
    }
    public function destroy(Request $request){
        $data=Contact::find($request['id']);
        if ($data->delete()){
            return redirect()->back()->with('message','گروه مخاطبین با موفقیت حذف شد');
        }
        return redirect()->back()->with('error','خطا در انجام عملیات!');
    }
    public function get_list()
    {
        return response(Contact::orderBy('title','ASC')->select(['id','title'])->get());
    }
}
