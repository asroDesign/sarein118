<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdvertisingStoreRequest;
use App\Models\AdvertisigInfo;
use App\Models\Advertising;
use App\Models\AdvertisingGallery;
use App\Models\FormOption;
use App\Models\Type;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AdvertisingController extends Controller
{
    public function store(AdvertisingStoreRequest $request)
    {
        DB::beginTransaction();
        try{
            $user=Auth::user();
            if (!checkUserAccessForAdsSubmit($user,$request['type_id']))
            {
                return  response()->json([
                    'msg'  => 'شما مجاز به ثبت آگهی نیستید! باید مبلغ آگهی را پرداخت نمایید',
                    'data' => 'از این قسمت لینک پرداخت دریافت می شود'
                ],403);
            }

            Advertising::store($request);
            DB::commit();
            return response()->json([
                'mag'   => 'آگهی شما با موفقیت ثبت شد و بعد از تایید نمایش داده خواهد شد'
            ]);
        }
        catch (\Exception $exception)
        {
            return response()->json([
                'msg' => 'ثیت آگهی با خطا مواجه شد'
            ],500);
        }
    }
}
