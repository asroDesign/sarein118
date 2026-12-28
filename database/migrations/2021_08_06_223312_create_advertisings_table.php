<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvertisingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advertisings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('province_id');
            $table->unsignedBigInteger('city_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('type_id');
            $table->boolean('show_info')->default(false);
            $table->string('title');
            $table->text('description');
            $table->string('meta',150);
            $table->string('url')->unique();
            $table->string('image_url')->nullable();
            $table->boolean('is_vip')->default(false);
            $table->boolean('instantaneous')->default(false);
            $table->tinyInteger('status')->default(0);
            $table->dateTime('exp_date');
            $table->double('lat')->nullable();
            $table->double('lng')->nullable();
            $table->boolean('is_request')->default(false);
            $table->tinyInteger('for_customer')->default(0);
            $table->boolean('agreement_amount')->default(false);
            $table->bigInteger('amount')->nullable();
            $table->string('address');
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('advertisings');
    }
}
