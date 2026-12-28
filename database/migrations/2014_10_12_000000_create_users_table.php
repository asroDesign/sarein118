<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('mobile')->unique();
            $table->string('age')->nullable();
            $table->string('national_code')->nullable()->unique();
            $table->string('birth_date')->nullable();
            $table->enum('role',['user','consultant','admin'])->default('user');
            $table->tinyInteger('is_admin')->default(0);
            $table->enum('account_status',['active','InActive'])->nullable();
            $table->integer('verification_code')->nullable();
            $table->dateTime('verification_code_generate_time')->nullable();
            $table->string('username')->nullable()->unique();
            $table->integer('forget_password_code')->nullable();
            $table->unsignedBigInteger('province_id')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->foreignId('current_team_id')->nullable();
            $table->string('profile_photo_path', 2048)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
