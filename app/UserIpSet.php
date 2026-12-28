<?php

namespace App;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Eloquent\Model;

class UserIpSet extends Model
{
    public static function getIp() {
        if (!empty($_SERVER['HTTP_CLIENT_IP']))  //check ip from share internet
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) //to check ip is pass from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        else
            $ip = $_SERVER['REMOTE_ADDR'];
        return $ip;
    }
    public static function setProvinceByIp()
    {

//        $ip='5.234.242.114';
        $access_key='ec8e281b194eaf44afb364667d51d65c';


        if ($result=self::getApiResult($access_key) && $result=self::getApiResult($access_key)['success']==false)
        {
            $access_key='76ea89ab0f2a02e5cf8b6dee4ff9ecf0';
            $result=self::getApiResult($access_key);
        }
        else{
            $result=self::getApiResult($access_key);
        }

        return $result;
    }
    public static function getApiResult($access_key)
    {
        $ip=UserIpSet::getIp();
//        $ip='5.234.242.114';
        $apiURL = 'http://api.ipstack.com/'.$ip.'?access_key='.$access_key;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiURL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $json_resp = curl_exec($ch);
        curl_close($ch);
        $api_result = json_decode($json_resp, true);
        return $api_result;
    }
    public static function getCityId()
    {
        $provinceUrl=self::setProvinceByIp();
        if ($provinceUrl && $provinceUrl['region_name'])
        {
            $province=Province::where('Url','like','%'.$provinceUrl['region_name'].'%')->first();
            if($province!=null)
            {
                return City::where('province_id',$province['id'])->pluck('id')->toArray();
            }

        }
        return City::where('province_id',25)->pluck('id')->toArray();
    }
    public static function getProvince()
    {
//        $provinceUrl=self::setProvinceByIp();
        $provinceUrl['region_name']='east azarbaijan';
        if ($provinceUrl && array_key_exists('region_name',$provinceUrl) && $provinceUrl['region_name'])
        {
             $province=Province::where('Url','like','%'.$provinceUrl['region_name'].'%')->first();
             if ($province) return $province;
        }
        return $province=Province::where('id',4)->first();
    }
    public static function getcityOrProvince($request)
    {
        if (!empty($request))
        {
            $province=Province::where('title','like','%'.$request.'%')->get()->pluck('id')->toArray();
            if (sizeof($province)>0)
            {
                $city=City::where('province_id',$province)->pluck('id')->toArray();
            }
            else{
                $city=City::where('title','like','%'.$request.'%')->get()->pluck('id')->toArray();
            }

            return $city;
        }
    }
}
