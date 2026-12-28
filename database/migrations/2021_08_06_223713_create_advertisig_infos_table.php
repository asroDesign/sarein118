<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdvertisigInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('advertisig_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('advertisig_id');
            $table->string('name');
            $table->string('key');
            $table->text('value');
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
        Schema::dropIfExists('advertisig_infos');
    }
}
