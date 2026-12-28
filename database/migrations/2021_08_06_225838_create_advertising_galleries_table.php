<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvertisingGalleriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advertising_galleries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('advertisig_id');
            $table->string('image_url');
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('advertisig_id')
                ->references('id')->on('advertisings')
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
        Schema::dropIfExists('advertising_galleries');
    }
}
