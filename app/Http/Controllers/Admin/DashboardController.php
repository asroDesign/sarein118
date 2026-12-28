<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Advertising;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $data=array();
        $ads=Advertising::with(['category','type','order']);
        $collect=collect($ads->get());
        $data['total_ads_count']=$ads->count();
        $data['total_active_ads']=$collect->where('status',1)->count();
        $data['total_earn']=$ads->getRelation('order')->where('status',1)
            ->sum('amount_with_offer');
        $data['total_today_ads_count']=$collect->whereIn('status',[1,2,3])
            ->where('created',[Carbon::today()->format('Y-m-d')])->count();

        $result['آگهی های vip']=$collect->where('is_vip',1)->count();
        $result['آگهی های فوری']=$collect->where('instantaneous',1)->count();
        $result['ثبت آگهی توسط مشتری']=$collect->where('for_customer',0)->count();
        $result['ثبت آگهی توسط اپراتور']=$collect->where('for_customer',1)->count();
        $result['آگهی های درخواستی']=$collect->where('is_request',1)->count();
        foreach (Category::all() as $v)
        {
            $result[$v->title]=$collect->where('category_id',$v->id)->count();
        }

        foreach ($result as $key=>$v)
        {
            $data['pie']['labels'][]=str_replace('_',' ',$key);
            $data['pie']['datasets']['data'][]=$v;
            $data['pie']['datasets']['label']='course reports';
            $data['pie']['datasets']['backgroundColor'][]=generateRandomColor();
        }
        $number_day_current_month=cal_days_in_month(CAL_GREGORIAN,Carbon::now()->month,Carbon::now()->year);
        $list=getDateValues('month_day');
        foreach ($list as $v)
        {
            $data['line']['labels'][]=$v;
            $data['line']['datasets']['data'][]=$collect->where('status',1)
                ->where('created_at',shamsitoGorgia($v))->count();
            $data['line']['datasets']['label']='month course reports';
            $data['line']['datasets']['backgroundColor']=generateRandomColor();
        }
//        dd($data);
        return Inertia::render('Dashboard',compact('data'));
    }
}
