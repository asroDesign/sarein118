<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB,Schema};

class AddLongTermHousing extends Migration
{
    public function up()
    {
        Schema::table('advertisings',function (Blueprint $t) {
            $t->unsignedBigInteger('deposit_amount')->nullable();
            $t->unsignedBigInteger('monthly_rent')->nullable();
            $t->string('district',100)->nullable()->index();
            $t->dateTime('status_changed_at')->nullable();
            $t->json('tour_scenes')->nullable();
        });
        Schema::table('property_requests',function (Blueprint $t) {
            $t->unsignedBigInteger('max_deposit')->nullable();
            $t->unsignedBigInteger('max_rent')->nullable();
            $t->boolean('sms_consent')->default(false);
        });
        foreach (['رهن کامل','اجاره ماهانه','رهن و اجاره'] as $title) {
            if (!DB::table('types')->whereNull('deleted_at')->where('title',$title)->exists()) {
                DB::table('types')->insert(['title'=>$title,'status'=>1,'is_planed'=>0,'exp_date_ads'=>365,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
    }

    public function down()
    {
        // Types may now be in use. Never delete pre-existing or referenced rows.
        Schema::table('advertisings',function (Blueprint $t) {
            $t->dropColumn(['deposit_amount','monthly_rent','district','tour_scenes','status_changed_at']);
        });
        Schema::table('property_requests',function (Blueprint $t) {
            $t->dropColumn(['max_deposit','max_rent','sms_consent']);
        });
    }
}
