<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Support\Str;
class EstateSeeder extends Seeder {
    public function run() {
        DB::transaction(function(){
            $now=now();
            $defaults=['COMPANY_NAME'=>'خانه‌نو','PAGE_TITLE'=>'خانه‌نو | خرید، فروش، رهن و اجاره ماهانه ملک','COMPANY_LOGO'=>'/images/logo.png','SITE_DESCRIPTION'=>'همراه شما در جستجوی خانه و انتخاب ملک','SEO_HOME_TITLE'=>'خرید، فروش، رهن و اجاره ماهانه ملک | خانه‌نو','SEO_HOME_DESCRIPTION'=>'آگهی‌های خرید، فروش، رهن و اجاره ماهانه آپارتمان، ویلا و زمین را در خانه‌نو ببینید. جستجو بر اساس موقعیت و بودجه، مشاهده مشخصات و ارتباط با آگهی‌دهنده.','SYSTEM_STATUS'=>'1','MAXIMUM_UPLOAD_SIZE'=>'5120'];
            foreach($defaults as $key=>$value) if(!DB::table('settings')->where('key',$key)->exists()) DB::table('settings')->insert(compact('key','value')+['created_at'=>$now,'updated_at'=>$now]);
            $user=DB::table('users')->where('email','demo@estate.test')->value('id');
            if(!$user) $user=DB::table('users')->insertGetId(['first_name'=>'آگهی','last_name'=>'نمونه','mobile'=>'09000000000','email'=>'demo@estate.test','password'=>Hash::make(Str::random(40)),'role'=>'user','account_status'=>'active','created_at'=>$now,'updated_at'=>$now]);
            if(env('ESTATE_ADMIN_PASSWORD') && !DB::table('users')->where('email','admin@estate.test')->exists()) DB::table('users')->insert(['first_name'=>'مدیر','last_name'=>'سامانه','mobile'=>'09000000001','email'=>'admin@estate.test','username'=>'estate-admin','password'=>Hash::make(env('ESTATE_ADMIN_PASSWORD')),'role'=>'admin','is_admin'=>1,'account_status'=>'active','email_verified_at'=>$now,'created_at'=>$now,'updated_at'=>$now]);
            $locations=[];
            foreach(['tehran'=>'تهران','ardabil'=>'اردبیل','gilan'=>'گیلان','alborz'=>'البرز'] as $slug=>$title){
                $p=DB::table('provinces')->where('Url',$slug)->value('id');
                if(!$p)$p=DB::table('provinces')->insertGetId(['title'=>$title,'Url'=>$slug,'is_active'=>1,'created_at'=>$now,'updated_at'=>$now]);
                $c=DB::table('cities')->where('province_id',$p)->where('title',$title)->value('id');
                if(!$c)$c=DB::table('cities')->insertGetId(['title'=>$title,'province_id'=>$p,'created_at'=>$now,'updated_at'=>$now]);
                $locations[]=[$p,$c];
            }
            $cats=[];
            foreach(['apartment'=>'آپارتمان','villa'=>'ویلا','land'=>'زمین','office'=>'اداری و تجاری'] as $slug=>$title){
                $id=DB::table('categories')->where('ename',$slug)->value('id');
                if(!$id)$id=DB::table('categories')->insertGetId(['title'=>$title,'ename'=>$slug,'url'=>$slug,'status'=>1,'created_at'=>$now,'updated_at'=>$now]);
                $cats[]=$id;
            }
            $types=[];foreach(['فروش','خرید','رهن کامل','اجاره ماهانه','رهن و اجاره'] as $title){$id=DB::table('types')->where('title',$title)->value('id');if(!$id)$id=DB::table('types')->insertGetId(['title'=>$title,'status'=>1,'is_planed'=>0,'amount'=>0,'exp_date_ads'=>365,'created_at'=>$now,'updated_at'=>$now]);$types[]=$id;}
            $titles=['آپارتمان روشن با تراس دلباز','ویلای مدرن در دل طبیعت','آپارتمان نوساز با چشم‌انداز شهر','دفتر کار آرام و خوش‌دسترسی','خانه‌ای دلباز برای خانواده','زمین مسکونی با موقعیت مناسب','آپارتمان دوخوابه نزدیک پارک','ویلای خانوادگی با حیاط سبز','واحد اداری با نور طبیعی','آپارتمان نقلی و خوش‌نقشه','ویلای دوبلکس با تراس سبز','آپارتمان بازسازی‌شده در مرکز شهر'];
            foreach($titles as $i=>$title){
                $slug='estate-demo-'.($i+1);if(DB::table('advertisings')->where('url',$slug)->exists()) continue;
                [$province,$city]=$locations[$i%4];$cat=$cats[in_array($i,[1,7,10])?1:($i===5?2:(in_array($i,[3,8])?3:0))];
                $id=DB::table('advertisings')->insertGetId(['user_id'=>$user,'province_id'=>$province,'city_id'=>$city,'category_id'=>$cat,'type_id'=>$types[0],'title'=>$title,'description'=>'این آگهی صرفاً دادهٔ نمایشی برای معرفی امکانات سامانه است و ملک واقعی برای معامله نیست. فضای خوش‌نقشه، نورگیری مطلوب و دسترسی مناسب به خدمات شهری از ویژگی‌های این نمونه است. اطلاعات و تصاویر این آگهی نمونه هستند.','meta'=>'آگهی نمونه املاک برای معرفی امکانات سامانه','url'=>$slug,'image_url'=>'/estate/house-'.($i%3).'.svg','status'=>1,'show_info'=>0,'is_vip'=>$i<3,'amount'=>($i+3)*125000000,'address'=>'محله نمونه، خیابان بهار','exp_date'=>now()->addYear(),'created_at'=>$now->copy()->subMinutes($i),'updated_at'=>$now]);
                foreach(['area'=>['متراژ',(80+$i*15).' متر مربع'],'rooms'=>['اتاق خواب',(1+$i%3).' اتاق'],'floor'=>['طبقه',(1+$i%5)],'parking'=>['پارکینگ','دارد']] as $key=>$info) DB::table('advertisig_infos')->insert(['advertisig_id'=>$id,'name'=>$info[0],'key'=>$key,'value'=>(string)$info[1],'created_at'=>$now,'updated_at'=>$now]);
            }
        });
        cache()->forget('configs');
    }
}
