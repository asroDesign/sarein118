<?php
namespace App\Lib;
use Illuminate\Support\Facades\Log;

class SMS
{
    protected $phone;
    protected $message;
    protected $pattern_code;
    public function __construct($phone,$message,$pattern_code)
    {
        $this->phone=$phone;
        $this->message=$message;
        $this->pattern_code=$pattern_code;
    }

    public function paternSMS()
    {

        $client = new \SoapClient("http://ippanel.com/class/sms/wsdlservice/server.php?wsdl");
        $user = "reseller09143966311";
        $pass = "255860390Amor%";
        $fromNum = "+983000505";
        $toNum = array($this->phone);
        $pattern_code = $this->pattern_code;
        $input_data = array( "verification-code" => $this->message);

        $res=$client->sendPatternSms($fromNum,$toNum,$user,$pass,$pattern_code,$input_data);
        Log::info('pppp',[$res,$this->phone]);
    }
    public function sendSMS()
    {
        $url = "https://ippanel.com/services.jspd";
        $toNum = array($this->phone);
        $param = array
        (
            'uname'=>'09198878255',
            'pass'=>'faraz4322364411',
            'from'=>'+985000125475',
            'message'=>$this->message,
            'to'=>json_encode($toNum),
            'op'=>'send'
        );

        $handler = curl_init($url);
        curl_setopt($handler, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($handler, CURLOPT_POSTFIELDS, $param);
        curl_setopt($handler, CURLOPT_RETURNTRANSFER, true);
        $response2 = curl_exec($handler);

        $response2 = json_decode($response2);
        $res_code = $response2[0];
        $res_data = $response2[1];


        echo $res_data;
    }


}
