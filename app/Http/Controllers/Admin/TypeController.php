<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\TypeRequest;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class TypeController extends Controller
{
    public function index(Request $request)
    {
        $dataList=Type::orderBy('id','DESC')->paginate();
        return Inertia::render('Dashboard/Type/List',[
            'dataList' => $dataList
        ]);
    }
    public function store(TypeRequest $request)
    {
        $data=new Type($request->all());
        if (!$data->exp_date_ads) $data->exp_date_ads=365;
        $data->save();
        session()->flash('success','نوع آگهی با موفقیت ثبت شد');
        return redirect()->route('dashboard.types.list');
    }
    public function update(TypeRequest $request,$id)
    {
        $data=Type::findOrFail($id);
        $request->validateWithBag('typeForm',[
            'title'        => ['required',Rule::unique('types')->ignore($data)],
            'is_planed'    => ['required','numeric'],
        ],[],['is_planed'=>'وضعیت هزینه آگهی']);
        if ($request->get('is_planed')==1)
        {
            $request->validateWithBag('typeForm',[
                'amount'       => ['required','numeric'],
                'exp_date_ads' => ['required','numeric'],
                'offer'        => ['required','numeric'],
            ]);
        }
        if ($data->market_kind!==Type::kind($request->title)) return back()->withErrors(['title'=>'برای تغییر ماهیت معامله نوع جدید بسازید.'],'typeForm');
        $data->update($request->filled('exp_date_ads')?$request->all():$request->except('exp_date_ads'));
        session()->flash('success','نوع آگهی با موفقیت ویرایش شد');
        return redirect()->route('dashboard.types.list');
    }
    public function destroy($id)
    {
        $data=Type::findOrFail($id);
        if ($data->delete())
        {
            session()->flash('success','نوع آگهی با موفقیت حذف شد');
        }
        else{
            session()->flash('error','حذف نوع آگهی با خطا مواجه شد');
        }
        return redirect()->route('dashboard.types.list');
    }
}
