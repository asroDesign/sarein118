<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Advertising;
use App\Rules\CheckMobileNumberFormat;
use App\Support\EstateSeo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Http, URL};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EstateCommerceController extends Controller
{
    public function packages(Request $request)
    {
        $admin = $request->is('dashboard/*');
        abort_if($admin && !$request->user()->is_admin, 403);
        $packages = DB::table('listing_packages')->when(!$admin, function ($q) { $q->where('active', true); })->orderBy('amount')->get();
        $purchases = DB::table('estate_payments')->where('user_id', $request->user()->id)
            ->where('purpose','package')->whereNotNull('paid_at')->latest()->paginate(15);
        return $this->panel($request, 'packages', 'بسته‌های آگهی', compact('packages','purchases','admin'));
    }

    public function savePackage(Request $request, $id = null)
    {
        abort_unless($request->user()->is_admin, 403);
        $data = $request->validate(['title'=>'required|string|max:150', 'amount'=>'required|integer|between:1,2000000000',
            'quota'=>'required|integer|between:1,100000', 'days'=>'required|integer|between:1,3650', 'active'=>'required|boolean']);
        if ($id === null) DB::table('listing_packages')->insert($data);
        else {
            abort_unless(DB::table('listing_packages')->where('id',$id)->exists(),404);
            DB::table('listing_packages')->where('id',$id)->update($data);
        }
        return back()->with('success','بسته ذخیره شد.');
    }

    public function buy(Request $request)
    {
        $id = $request->validate(['package_id'=>'required|integer'])['package_id'];
        $package = DB::table('listing_packages')->where('active',true)->find($id);
        abort_unless($package,404);
        return $this->start($request,'package',$package->amount,$package->title,$package->id,$package->quota,$package->days);
    }

    public function charge(Request $request)
    {
        $data = $request->validate(['amount'=>'required|integer|between:1000000,2000000000']);
        return $this->start($request,'wallet',$data['amount'],'شارژ کیف پول');
    }

    public function payListing(Request $request)
    {
        $id = $request->validate(['id'=>'required|integer'])['id'];
        $ad = Advertising::with('type')->where('user_id',$request->user()->id)->findOrFail($id);
        abort_unless($ad->extraData->payment_required ?? false,409);
        $amount = $ad->extraData->fee ?? max(0, $ad->type->amount - $ad->type->offer);
        if ($request->input('payment') === 'wallet') {
            DB::transaction(function () use ($request,$id) {
                $userId = $request->user()->id;
                DB::table('users')->where('id',$userId)->lockForUpdate()->first();
                $ad = Advertising::with('type')->where('user_id',$userId)->lockForUpdate()->findOrFail($id);
                $extra = (array)$ad->extraData;
                if (empty($extra['payment_required'])) return;
                $fee = $extra['fee'] ?? max(0, $ad->type->amount - $ad->type->offer);
                $ledger = DB::table('transactions')->where('user_id',$userId)->where('status',1);
                $balance = (clone $ledger)->where('role','deposit')->sum('amount') - (clone $ledger)->where('role','withdraw')->sum('amount');
                if ($balance < $fee) throw ValidationException::withMessages(['payment'=>'موجودی کیف پول کافی نیست.']);
                DB::table('transactions')->insert(['user_id'=>$userId,'role'=>'withdraw','status'=>1,'amount'=>$fee,
                    'order_id'=>(string)Str::uuid(),'description'=>'پرداخت هزینه آگهی '.$id,'model_id'=>$id,'created_at'=>now(),'updated_at'=>now()]);
                $extra['payment_required'] = false;
                $ad->update(['extraData'=>$extra]);
            });
            return redirect()->route('user.ads.list')->with('success','هزینه آگهی از کیف پول پرداخت شد.');
        }
        return $this->start($request,'listing',$amount,'پرداخت هزینه آگهی '.$id,$id);
    }

    private function start(Request $request, $purpose, $amount, $description, $subject = null, $quota = 0, $days = 0)
    {
        $terminal = config('services.saman.terminal');
        if (!$terminal || $amount < 1) return back()->withErrors(['payment'=>'اطلاعات درگاه یا مبلغ پرداخت در دسترس نیست.']);
        $id = (string) Str::uuid();
        $order = ['id'=>$id, 'user_id'=>$request->user()->id, 'purpose'=>$purpose, 'subject_id'=>$subject,
            'description'=>$description, 'amount'=>$amount, 'quota'=>$quota, 'days'=>$days, 'created_at'=>now(),'updated_at'=>now()];
        try {
            $response = Http::timeout(15)->post('https://sep.shaparak.ir/OnlinePG/OnlinePG', [
                'action'=>'token','TerminalId'=>$terminal,'Amount'=>$amount,'ResNum'=>$id,
                'RedirectUrl'=>route('user.walletChargeVerify'),'CellNumber'=>$request->user()->mobile
            ])->throw()->json();
        } catch (\Illuminate\Http\Client\HttpClientException $e) {
            return back()->withErrors(['payment'=>'درگاه سامان پاسخ نداد. دوباره تلاش کنید.']);
        }
        if (($response['status'] ?? 0) != 1 || empty($response['token'])) return back()->withErrors(['payment'=>'درگاه سامان درخواست پرداخت را نپذیرفت.']);
        $token = $response['token'];
        DB::table('estate_payments')->insert($order + ['token_hash'=>hash('sha256',$token)]);
        return view('estate.saman', compact('token'));
    }

    public function callback(Request $request)
    {
        $data = $request->validate(['ResNum'=>'required|uuid','Token'=>'required|string|max:255']);
        $order = DB::table('estate_payments')->find($data['ResNum']);
        abort_unless($order && hash_equals($order->token_hash, hash('sha256',$data['Token'])),404);
        if ($order->paid_at) return redirect()->route('user.wallet.show');
        if ($request->input('Status') != 2 || !$request->filled('RefNum')) return redirect()->route('user.wallet.show')->withErrors(['payment'=>'پرداخت تکمیل نشد.']);
        $ref = $request->validate(['RefNum'=>'required|string|max:255'])['RefNum'];
        $terminal = config('services.saman.terminal');
        try {
            $result = Http::timeout(15)->post('https://sep.shaparak.ir/verifyTxnRandomSessionkey/ipg/VerifyTransaction', [
                'RefNum'=>$ref, 'TerminalNumber'=>(int)$terminal
            ])->throw()->json();
        } catch (\Illuminate\Http\Client\HttpClientException $e) {
            abort(503,'تأیید پرداخت در دسترس نیست. همین درخواست را دوباره ارسال کنید.');
        }
        $detail = $result['TransactionDetail'] ?? [];
        abort_unless(in_array($result['ResultCode'] ?? null,[0,2],true)
            && (($result['Success'] ?? false) === true || $result['ResultCode'] === 2)
            && ($detail['RefNum'] ?? null) === $ref && (string)($detail['TerminalNumber'] ?? '') === (string)$terminal
            && (int)($detail['OrginalAmount'] ?? 0) === (int)$order->amount, 422,'مشخصات رسید بانکی با سفارش همخوانی ندارد.');
        $hash = hash('sha256',$ref);
        abort_if(DB::table('estate_payments')->where('receipt_hash',$hash)->where('id','!=',$order->id)->exists(),409);
        DB::transaction(function () use ($order,$ref) {
            $payment = DB::table('estate_payments')->where('id',$order->id)->lockForUpdate()->first();
            if ($payment->paid_at) return;
            DB::table('estate_payments')->where('id',$order->id)->update(['paid_at'=>now(), 'receipt_hash'=>hash('sha256',$ref),
                'remaining'=>$payment->quota, 'expires_at'=>$payment->days ? now()->addDays($payment->days) : null,'updated_at'=>now()]);
            $role = $payment->purpose;
            if ($role === 'listing') {
                $ad = Advertising::where('user_id',$payment->user_id)->lockForUpdate()->find($payment->subject_id);
                if ($ad && ($ad->extraData->payment_required ?? false)) {
                    $extra = (array)$ad->extraData;
                    $extra['payment_required'] = false;
                    $ad->update(['extraData'=>$extra]);
                } else $role = 'wallet';
            }
            DB::table('transactions')->insert(['user_id'=>$payment->user_id,'order_id'=>$payment->id,'amount'=>$payment->amount,
                'role'=>$role==='wallet'?'deposit':$role,'status'=>1,'pay_code1'=>$ref,'description'=>$payment->description,
                'model_id'=>$payment->subject_id,'created_at'=>now(),'updated_at'=>now()]);
        });
        return redirect()->route($order->purpose==='package'?'user.package.list':'user.wallet.show')->with('success','پرداخت تأیید شد.');
    }

    public function referrals(Request $request)
    {
        $admin = $request->is('dashboard/*');
        abort_if($admin && !$request->user()->is_admin,403);
        $referrals = DB::table('estate_referrals')->when(!$admin,function ($q) use ($request) {
            $q->where('user_id',$request->user()->id);
        })->latest()->paginate(20);
        $link = URL::signedRoute('estate.referral',['referrer'=>$request->user()->id]);
        return $this->panel($request,'referrals','معرفی مشتری',compact('admin','referrals','link'));
    }

    public function invitation(Request $request, $referrer)
    {
        $request->session()->put('estate_referrer',(int)$referrer);
        return redirect()->route('user.introduction.accept');
    }

    public function accept(Request $request)
    {
        $referrer = $request->session()->get('estate_referrer');
        if ($referrer && $request->user()->id != $referrer) {
            DB::table('estate_referrals')->insertOrIgnore(['user_id'=>$referrer,'mobile'=>$request->user()->mobile,'created_at'=>now(),'updated_at'=>now()]);
        }
        $request->session()->forget('estate_referrer');
        return redirect()->route('user.getIntroductionLink');
    }

    public function refer(Request $request)
    {
        $data = $request->validate(['mobile'=>['required',new CheckMobileNumberFormat(),'digits:11']]);
        if ($data['mobile'] === $request->user()->mobile) throw ValidationException::withMessages(['mobile'=>'شماره مشتری باید با شماره شما متفاوت باشد.']);
        $saved = DB::table('estate_referrals')->insertOrIgnore(['user_id'=>$request->user()->id,'mobile'=>$data['mobile'],'created_at'=>now(),'updated_at'=>now()]);
        return $saved ? back()->with('success','معرفی ثبت شد.') : back()->withErrors(['mobile'=>'این شماره قبلاً معرفی شده است.']);
    }

    private function panel(Request $request, $view, $title, array $data)
    {
        if ($request->header('X-Inertia')) return \Inertia\Inertia::location($request->fullUrl());
        return view('estate.panel.'.$view,$data+['title'=>$title, 'user'=>$request->user(), 'brand'=>EstateSeo::settings()['COMPANY_NAME']??'خانه‌نو']);
    }
}
