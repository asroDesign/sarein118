<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstateCommerceTables extends Migration
{
    public function up()
    {
        Schema::create('listing_packages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->unsignedInteger('amount');
            $table->unsignedInteger('quota');
            $table->unsignedInteger('days');
            $table->boolean('active')->default(true);
        });
        Schema::create('estate_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->constrained();
            $table->string('purpose', 20);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedInteger('amount');
            $table->string('description');
            $table->unsignedInteger('quota')->default(0);
            $table->unsignedInteger('remaining')->default(0);
            $table->unsignedInteger('days')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->string('token_hash', 64)->nullable();
            $table->string('receipt_hash', 64)->nullable()->unique();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['user_id','purpose','expires_at']);
        });
        Schema::create('estate_referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('mobile', 11)->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('estate_referrals');
        Schema::dropIfExists('estate_payments');
        Schema::dropIfExists('listing_packages');
    }
}
