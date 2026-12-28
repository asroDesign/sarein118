<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class AddEstateSeoFields extends Migration {
    public function up() {
        foreach (['seo_title'=>180,'seo_description'=>500,'seo_image'=>500] as $name=>$length) {
            if (!Schema::hasColumn('advertisings',$name)) Schema::table('advertisings', function(Blueprint $t) use($name,$length){$t->string($name,$length)->nullable();});
        }
        if (!Schema::hasColumn('advertisings','seo_noindex')) Schema::table('advertisings',function(Blueprint $t){$t->boolean('seo_noindex')->default(false);});
        foreach (['extraData','property_id'] as $name) if (!Schema::hasColumn('advertisings',$name)) Schema::table('advertisings',function(Blueprint $t) use($name){$t->text($name)->nullable();});
        if (!Schema::hasColumn('advertisings','request_consultant')) Schema::table('advertisings',function(Blueprint $t){$t->boolean('request_consultant')->default(false);});
        if (!Schema::hasColumn('cities','title')) Schema::table('cities',function(Blueprint $t){$t->string('title')->nullable();});
        if (!Schema::hasColumn('cities','province_id')) Schema::table('cities',function(Blueprint $t){$t->unsignedBigInteger('province_id')->nullable();});
    }
    public function down() {
        Schema::table('advertisings',function(Blueprint $t){$t->dropColumn(['seo_title','seo_description','seo_image','seo_noindex']);});
    }
}
