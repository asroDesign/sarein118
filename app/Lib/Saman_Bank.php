<?php
namespace App\Lib;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class Saman_Bank{

    protected $MID='12435899';
    public function pay($order_id,$amount,$back_url)
    {
        $result=Http::accept('application/json')->post('https://sep.shaparak.ir/MobilePG/MobilePayment',[
            'Action'      => 'TOKEN',
            'Amount'      => $amount,
            'ResNum'      => $order_id,
            'MID'         => $this->MID,
            'RedirectURL' => $back_url
        ]);
        if ($result->json()['status']==1)
        {
            return Inertia::render('Components/Payment',[
                'token'  => $result->json()['token']
            ]);
        }else{
            return Inertia::render('Components/Payment',[
                'error'  => $result->json()['errorDesc']
            ]);
        }
    }
    public function verify($order_id)
    {
        include('nusoap.php');
        require_once('nusoap.php');
        $Verify_URL='https://sep.shaparak.ir/payments/referencepayment.asmx?WSDL';
        $soapclient = new \soapclient($Verify_URL);
        $res=  $soapclient->VerifyTransaction($order_id,$this->MID);#reference number and sellerid
        if( $res <= 0 )
        {
            echo 'verification failed' ;
            echo $res;
        }
        if ($res>0)
        {
            return $res;
        }
    }
}
