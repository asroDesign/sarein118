<?php

use App\Lib\ResizeImage;
use App\Models\Advertising;
use App\Models\Users\Message;
use App\Models\Users\Transaction;
use Carbon\Carbon;
use Illuminate\Pagination\UrlWindow;
use \Morilog\Jalali\Jalalian;
use Intervention\Image\ImageManagerStatic as Image;
use App\Models\Setting;
use Illuminate\Support\Str;

if (!function_exists('paginationLinks')) {
    function paginationLinks(Illuminate\Contracts\Pagination\LengthAwarePaginator $lengthAwarePaginator)
    {

        $window = UrlWindow::make($lengthAwarePaginator);

        $isCurrentPageSet = false;

        $array = array_filter([
            $window['first'],
            is_array($window['slider']) ? '...' : null,
            $window['slider'],
            is_array($window['last']) ? '...' : null,
            $window['last'],
        ]);
        $i = 1;
        foreach ($array as $index => $urlsArray) {

            if (is_array($urlsArray)) {
                foreach ($urlsArray as $pageNumber => $link) {
                    $currentPage = $lengthAwarePaginator->currentPage();
                    $n[] = [
                        'pageNumber' => $pageNumber,
                        'url' => $link,
                        'indexKey' => $i,
                        'type' => 'URLS',
                        'isCurrentPage' => $currentPage === $pageNumber,
                    ];
                    $i++;
                }
            } elseif (is_string($urlsArray)) {
                $n[] = [
                    'url' => $urlsArray,
                    'indexKey' => $i,
                    'type' => 'ELIPSIS',
                ];
                $i++;
            }

        }

        return count($n) === 1 ? null : $n;
    }
}

if (!function_exists('generateRandomColor')) {
    function generateRandomColor()
    {
        $color = '#';
        $colorHexLighter = array("7", "8", "9", "A", "B", "C", "D");
        for ($x = 0; $x < 6; $x++) {
            $color .= $colorHexLighter[array_rand($colorHexLighter, 1)];
        }
        return substr($color, 0, 7);
    }
}

if (!function_exists('systemConfig')) {
    function systemConfig($key, $default = null)
    {
        $value = \App\Models\Setting::where('key', $key)->get()->first();
        if (is_null($value)) return $default;

        return $value->value;
    }
}

if (!function_exists('toEnglishNumbers')) {
    function toEnglishNumbers($string = null)
    {
        if (is_null($string)) return null;
        if (is_array($string)) {
            $x = [];
            foreach ($string as $item) {
                $x[] = toEnglishNumbers($item);
            }
            return $x;
        } else {
            $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
            $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١', '٠'];

            $num = range(0, 9);
            $convertedPersianNums = str_replace($persian, $num, $string);
            return str_replace($arabic, $num, $convertedPersianNums);
        }
    }
}

if (!function_exists('clearAddress')) {
    function clearAddress($address)
    {
        return preg_replace('/\s+/', ' ', str_replace([',', '-', '/', '،', '?', '؟'], ' ', $address));
    }
}
function checkUserAccessForAdsSubmit($user,$type_id)
{
    if ($user->role=='admin' || $user->role=='consultant' )
    {
        return true;
    }
    else{
        $type=\App\Models\Type::find($type_id);
        if ($type && $type->is_planed===1 && $type->amount){
            return false;
        }else{
            return true;
        }
    }
}
function get_url($string)
{
    $url=str_replace('-','-',$string);
    $url=str_replace('-',' ',$string);
    $url=str_replace('/',' ',$url);
    $url=preg_replace('/\s+/','-',$url);
    return $url;
}
function upload_file($request,$name,$directory,$pix='',$size='',$w=false)
{
    if($request->hasFile($name) && isUploadableImage($request->file($name))) {
        $file = $request->file($name);
        $file_name = $pix . time() . '.' . $file->getClientOriginalExtension();

        if($file->move($directory, $file_name))
        {
            return $file_name;
        }
        else{
            return null;
        }
    }
    else{
        return null;
    }
}

function isUploadableImage($file)
{
    return $file->isValid() && in_array($file->getMimeType(), ['image/gif', 'image/jpeg', 'image/png']);
}

function upload(\Illuminate\Http\UploadedFile $file, $key, $profileId, $dir)
{
    $path = $file->store($dir, 'uploads');
    if (!$path) throw new \RuntimeException('Image upload failed.');
    return $path;
}
function resizeSimple($fileObj,$size = [150,150]){
    $resize = new ResizeImage(storage_path('uploads/'.$fileObj['image_url']));

    $resizeFile = substr($fileObj['image_url'], 0, strrpos($fileObj['image_url'], '.')) . '-' . $size[0] . '.' . pathinfo(storage_path('uploads/'.$fileObj['image_url']))['extension'];

    $resize->resizeTo($size[0], $size[0], 'maxWidth');

    $resize->saveImage(storage_path('uploads/'.$resizeFile), "100");

    return asset('files/' . $resizeFile);
}
function replace_number($number)
{
    $number=str_replace("0",'۰',$number);
    $number=str_replace("1",'۱',$number);
    $number=str_replace("2",'۲',$number);
    $number=str_replace("3",'۳',$number);
    $number=str_replace("4",'۴',$number);
    $number=str_replace("5",'۵',$number);
    $number=str_replace("6",'۶',$number);
    $number=str_replace("7",'۷',$number);
    $number=str_replace("8",'۸',$number);
    $number=str_replace("9",'۹',$number);

    return $number;
}
function replace_number2($number)
{
    $number=str_replace("۰",'0',$number);
    $number=str_replace("۱",'1',$number);
    $number=str_replace("۲",'2',$number);
    $number=str_replace("۳",'3',$number);
    $number=str_replace("۴",'4',$number);
    $number=str_replace("۵",'5',$number);
    $number=str_replace("۶",'6',$number);
    $number=str_replace("۷",'7',$number);
    $number=str_replace("۸",'8',$number);
    $number=str_replace("۹",'9',$number);

    return $number;
}
function inTrashed($req)
{
    if(array_key_exists('trashed',$req) && ($req['trashed']=='true' || $req['trashed']==1))
    {
        return true;
    }
    else{
        return false;
    }
}
function create_paginate_url($string,$text)
{
    if($string=='?')
    {
        $string=$string.$text;
    }
    else{
        $string=$string.'&'.$text;
    }
    return $string;
}
function remove_file($file_name,$directory)
{
    if(!empty($file_name) && file_exists('files/'.$directory.'/'.$file_name))
    {
        unlink('files/'.$directory.'/'.$file_name);
    }
}
function generatePassword($_len) {

    $_alphaSmall = 'abcdefghijklmnopqrstuvwxyz';            // small letters
    $_alphaCaps  = strtoupper($_alphaSmall);                // CAPITAL LETTERS
    $_numerics   = '1234567890';                            // numerics
    $_specialChars = '~!@$%^&*()-_=+]}[{;:<';   // Special Characters

    $_container = $_alphaSmall.$_alphaCaps.$_numerics.$_specialChars;   // Contains all characters
    $password = '';         // will contain the desired pass

    for($i = 0; $i < $_len; $i++) {                                 // Loop till the length mentioned
        $_rand = rand(0, strlen($_container) - 1);                  // Get Randomized Length
        $password .= substr($_container, $_rand, 1);                // returns part of the string [ high tensile strength ;) ]
    }

    return $password;       // Returns the generated Pass
}
function getUserIp(){
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP'])) {
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    } else if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else if (isset($_SERVER['HTTP_X_FORWARDED'])) {
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    } else if (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    } else if (isset($_SERVER['HTTP_FORWARDED'])) {
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    } else if (isset($_SERVER['REMOTE_ADDR'])) {
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    } else {
        $ipaddress = 'UNKNOWN';
    }
    return $ipaddress;
}
function getIpInfo($req)
{
    $json=\App\UserIpSet::getProvince();
    return $json;
}
function getAds($province_id=null){
    $ads=Advertising::with(['category','type','properties'])
        ->where('exp_date','>=',Carbon::now())
        ->where(['status'=>1]);
    if ($province_id){
        $ads=$ads->where('province_id',$province_id);
    }
    return $ads->orderByDesc('is_vip')->orderBy('id','DESC');
}
function georgiaToShamsi($date){
    $date=explode('-',$date);
    $shamsiDate=implode('/',\App\Lib\jalali\CalendarUtils::toJalali($date[0],$date[1],$date[2]));
    return $shamsiDate;
}
function shamsitoGorgia($shamsiDate) {
    $dateArr=explode('/', convertNumbers($shamsiDate, false));
    $date = \Morilog\Jalali\CalendarUtils::toGregorian($dateArr[0], $dateArr[1], $dateArr[2]); // [2016, 5, 7]
    if($date[1] < 10)
        $date[1] = '0'.$date[1];
    if($date[2] < 10)
        $date[2] = '0'.$date[2];
    $date = implode('-', $date);
    return $date;
}
if (!function_exists('systemConfig')) {
    function systemConfig($key, $default = null)
    {
        $value = \App\Models\Setting::where('key', $key)->get()->first();
        if (is_null($value)) return $default;

        return $value->value;
    }
}
function convertNumbers($srting,$toPersian=true)
{
    $en_num = array('0','1','2','3','4','5','6','7','8','9');
    $fa_num = array('۰','۱','۲','۳','۴','۵','۶','۷','۸','۹');
    if( $toPersian ) return str_replace($en_num, $fa_num, $srting);
    else return str_replace($fa_num, $en_num, $srting);
}
function getDateValues($date)
{
    switch ($date) {
        case 'today':
            return [
                Carbon::today()->hour(0)->minute(0)->second(0),
                Carbon::today()->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'yesterday':
            return [
                Carbon::yesterday()->hour(0)->minute(0)->second(0),
                Carbon::yesterday()->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'week':
            $gDateStart = Jalalian::now()->subDays(7)->toCarbon();
//            return $dayStart;
//            $month = Jalalian::now()->getMonth();
//            $year = Jalalian::now()->getYear();
//            $jDate = new Jalalian($year, $month, $dayStart);
//            $gDateStart = $jDate->toCarbon();
            $gDateEnd = Jalalian::now()->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'lastWeek':
            $gDateStart = Jalalian::forge('last saturday')->subDays(7)->toCarbon();
            $gDateEnd = Jalalian::forge('last saturday')->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'month':
            $month = Jalalian::now()->getMonth();
            $year = Jalalian::now()->getYear();
            $jDate = new Jalalian($year, $month, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = Jalalian::now()->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'month_day':
            $month = Jalalian::now()->getMonth();
            $year = Jalalian::now()->getYear();
            $jDate = new Jalalian($year, $month, 1);
            $list=[];
            for ($i=0; $i<Jalalian::now()->getMonthDays(); $i++)
            {
                $list[]=$jDate->addDays($i)->format('Y/m/d');
            }
            return $list;
            break;
        case 'lastMonth':
            $month = Jalalian::now()->subMonths(1)->getMonth();
            $year = Jalalian::now()->subMonths(1)->getYear();
            $jDate = new Jalalian($year, $month, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = $jDate->addMonths(1)->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'nextMonth':
            $gDateEnd=Jalalian::now()->addMonths(1)->toCarbon();
            $gDateStart = Jalalian::now()->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case '3month':
            $month = Jalalian::now()->subMonths(2)->getMonth();
            $year = Jalalian::now()->subMonths(2)->getYear();
            $jDate = new Jalalian($year, $month, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = Jalalian::now()->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'last3month':
            $month = Jalalian::now()->subMonths(5)->getMonth();
            $year = Jalalian::now()->subMonths(5)->getYear();
            $jDate = new Jalalian($year, $month, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = $jDate->addMonths(3)->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case '6month':
            $month = Jalalian::now()->subMonths(5)->getMonth();
            $year = Jalalian::now()->subMonths(5)->getYear();
            $jDate = new Jalalian($year, $month, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = Jalalian::now()->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'last6month':
            $month = Jalalian::now()->subMonths(11)->getMonth();
            $year = Jalalian::now()->subMonths(11)->getYear();
            $jDate = new Jalalian($year, $month, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = $jDate->addMonths(6)->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'year':
            $year = Jalalian::now()->getYear();
            $jDate = new Jalalian($year, 1, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = Jalalian::now()->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
        case 'lastYear':
            $year = Jalalian::now()->subYears(1)->getYear();
            $jDate = new Jalalian($year, 1, 1);
            $gDateStart = $jDate->toCarbon();
            $gDateEnd = $jDate->addYears(1)->toCarbon();
            return [
                $gDateStart->hour(0)->minute(0)->second(0),
                $gDateEnd->hour(23)->minute(59)->second(59)
            ];
            break;
    }
}
function create_fit_pic($pic_url,$pic_name)
{
    if($pic_name!=null)
    {
        $thum=Image::make($pic_url);
        $thum->resize(200,250);
        $directory=Storage::disk('public')->path('thumbnails/'.dirname($pic_name));
        if(!is_dir($directory)) mkdir($directory,0755,true);
        $thum->save($directory.'/'.basename($pic_name));
    }
}
function upload_label_file($request,$name,$directory,$pix='',$size='',$w=false)
{
    if($request->hasFile($name) && isUploadableImage($request->file($name))) {
        $file = $request->file($name);
        $file_name = $pix . time() . '.' . $file->getClientOriginalExtension();
        $img = Image::make($file->path());
        $img->resize(792, 460);
        $img->insert('images/logo1.png','bottom-left', 10, 10);
        $img->save('files/'.$directory.'/'.$file_name);
        return $file_name;
//        if($file->move('files/i', $file_name))
//        {
//            $thum=Image::make('files/i/'.$file_name);
//            if ($w==true)
//            {
//                $size ='t' ? $thum->resize(792, 460) : $thum->resize($size) ;
////                $watermark = Image::make(public_path('files/images/logo_photo.png'));
//                $thum->insert(public_path('files/images/logo_photo.png'), 'top-left', 10, 10);
//                $thum->encode('png');
//                $type = 'png';
//                $new_image = 'data:image/' . $type . ';base64,' . base64_encode($thum);
//            }
//
//
//            $thum->save('files/'.$directory.'/'.$file_name);
//            unlink('files/i/'.$file_name);
//            return $file_name;
//        }
//        else{
//            return null;
//        }
    }
    else{
        return null;
    }
}
function get_thumbnail_image_url($image,$origin_file,$size)
{
    return $image;
    if (!$image)return null;
    if (file_exists('files/thumbnails/' .$image)) {
        return asset('files/thumbnails/' . $image);
    }else{
        $e=explode(',',$size);
        if (file_exists($origin_file.'/' . $image)){
            $img = Image::make($origin_file.'/' . $image)
                ->resize($e[0], $e[1]??'', function ($constraint) {
                    $constraint->aspectRatio();
                })->save('files/thumbnails/' . $image);
            return asset('files/thumbnails/' . $image).'?version='.time();
        }
    }
    return url('files/'.$image);
}
function setting_cash(){
    $configs=cache('configs');
    if(!$configs)
    {
        Setting::orderBy('id', 'ASC')->get()->each(function ($item) use (&$configs) {
            $configs[Str::camel(strtolower($item->key))] = $item->key=='FUTURE' ? json_decode($item->value) :$item->value;
        });
        $minutes=30*24*60*60;
        cache()->put('configs',$configs,$minutes);
    }
    return $configs;
}
function message_create($user_id,$message,$subject,$role){
    return Message::create([
        'value'    => $message,
        'user_id' => $user_id,
        'role'    => $role,
        'subject' => $subject
    ]);
}
function wallet_charge($amount,$back_url,$role,$des,$model_id=null)
{
    $user=Auth::user();
    $order_id=time().$user->id;
    $wallet=Transaction::create([
        'user_id'  => $user->id,
        'amount'   => $amount,
        'order_id' => $order_id,
        'role'     => $role,
        'description' => $des,
        'user_ip'     => getClientIPaddress(),
        'model_id'  => $model_id
    ]);

    $pay=new \App\Lib\Saman_Bank();
    return $pay->pay($order_id,$amount,$back_url);
}
function getClientIPaddress() {

    $clientIp='127.0.0.1';
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
        $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
        $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = $_SERVER['REMOTE_ADDR'];

    if(filter_var($client, FILTER_VALIDATE_IP)){
        $clientIp = $client;
    }
    elseif(filter_var($forward, FILTER_VALIDATE_IP)){
        $clientIp = $forward;
    }
    else{
        $clientIp = $remote;
    }

    return $clientIp;
}
