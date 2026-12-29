<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

class AddEstateOperations extends Migration
{
    public function up()
    {
        Schema::table('advertisings', function (Blueprint $t) {
            $t->string('video_path')->nullable();
            $t->string('tour_url',500)->nullable();
        });
        Schema::table('property_requests', function (Blueprint $t) {
            $t->string('name', 100)->nullable();
            $t->string('district', 100)->nullable();
            $t->unsignedBigInteger('type_id')->nullable();
            $t->unsignedBigInteger('listing_id')->nullable();
            $t->unsignedBigInteger('advisor_id')->nullable()->index();
            foreach (['min_budget','max_budget','min_area','max_area','rooms','commission'] as $key) {
                $t->unsignedBigInteger($key)->nullable();
            }
            $t->json('amenities')->nullable();
            $t->string('stage', 20)->default('new')->index();
            $t->dateTime('follow_at')->nullable()->index();
        });
        DB::table('property_requests')->whereNotNull('contacted_at')->update(['stage'=>'contacted']);
        Schema::create('lead_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lead_id')->constrained('property_requests')->onDelete('cascade');
            $t->unsignedBigInteger('author_id');
            $t->string('stage', 20);
            $t->text('note')->nullable();
            $t->dateTime('created_at');
        });
        Schema::create('visit_slots', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('advisor_id');
            $t->dateTime('starts_at')->index();
            $t->boolean('available')->default(true);
            $t->unique(['advisor_id','starts_at']);
        });
        Schema::create('estate_visits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('slot_id')->constrained('visit_slots');
            $t->unsignedBigInteger('active_slot')->nullable()->unique();
            $t->foreignId('lead_id')->constrained('property_requests');
            $t->string('state', 20)->default('pending')->index();
            $t->boolean('sms_consent')->default(false);
            $t->text('result')->nullable();
            $t->timestamps();
        });
        Schema::create('estate_deliveries', function (Blueprint $t) {
            $t->string('reference',150)->primary();
            $t->string('status',15);
            $t->dateTime('created_at');
        });
        Schema::create('estate_events', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('listing_id')->nullable()->index();
            $t->string('kind', 20);
            $t->dateTime('created_at');
            $t->index(['kind','created_at']);
        });
        Schema::create('listing_prices', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('listing_id')->index();
            $t->unsignedBigInteger('amount')->nullable();
            $t->dateTime('created_at');
        });
        // Snapshot today's public asking prices, never infer past price changes.
        $observed = now();
        DB::table('listing_prices')->insertUsing(['listing_id','amount','created_at'],
            DB::table('advertisings')->whereNull('deleted_at')->where('status',1)->where('exp_date','>=',$observed)
                ->selectRaw('id, CASE WHEN agreement_amount = 1 THEN NULL ELSE amount END, ?', [$observed]));
        Schema::create('listing_reports', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('listing_id')->index();
            $t->string('reason', 500);
            $t->dateTime('created_at');
            $t->dateTime('resolved_at')->nullable();
        });
    }

    public function down()
    {
        Schema::table('advertisings', function (Blueprint $t) {
            $t->dropColumn(['video_path','tour_url']);
        });
        foreach (['estate_deliveries','listing_reports','listing_prices','estate_events','estate_visits','visit_slots','lead_events'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('property_requests', function (Blueprint $t) {
            $t->dropColumn(['name','district','type_id','listing_id','advisor_id','min_budget','max_budget','min_area','max_area','rooms','commission','amenities','stage','follow_at']);
        });
    }
}
