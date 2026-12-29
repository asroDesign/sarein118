<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstatePreferences extends Migration
{
    public function up()
    {
        Schema::create('estate_paths',function (Blueprint $t) {
            $t->id();
            $t->string('source',180)->unique();
            $t->string('target',180)->nullable();
            $t->unsignedBigInteger('hits')->default(0);
            $t->timestamps();
        });
        Schema::create('estate_searches',function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->onDelete('cascade');
            $t->string('name',80);
            $t->json('filters');
            $t->boolean('notify')->default(true);
            $t->timestamps();
        });
        Schema::table('users',function (Blueprint $t) {
            $t->boolean('estate_sms')->default(false);
        });
    }
    public function down()
    {
        Schema::dropIfExists('estate_paths');
        Schema::dropIfExists('estate_searches');
        Schema::table('users',function (Blueprint $t) { $t->dropColumn('estate_sms'); });
    }
}
