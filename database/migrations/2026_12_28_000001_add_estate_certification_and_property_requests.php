<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstateCertificationAndPropertyRequests extends Migration
{
    public function up()
    {
        Schema::table('advertisings', function (Blueprint $table) {
            $table->boolean('is_certified')->default(false);
        });
        Schema::create('property_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained('cities');
            $table->foreignId('category_id')->constrained('categories');
            $table->string('mobile', 11);
            $table->text('requirements');
            $table->timestamp('contacted_at')->nullable()->index();
            $table->timestamps();
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('property_requests');
        Schema::table('advertisings', function (Blueprint $table) {
            $table->dropColumn('is_certified');
        });
    }
}
