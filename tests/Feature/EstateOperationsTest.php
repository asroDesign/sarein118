<?php

namespace Tests\Feature;

use App\Models\{Advertising, User};
use App\Support\ListingMatch;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\{DB,Http};
use Tests\TestCase;

class EstateOperationsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_visit_reservation_is_exclusive_and_cancellation_releases_it()
    {
        $ad = Advertising::published()->where('exp_date','>',now()->addDays(2))->firstOrFail();
        $admin = User::where('is_admin',1)->firstOrFail();
        $slot = DB::table('visit_slots')->insertGetId(['advisor_id'=>$admin->id,'starts_at'=>today()->addDay()->setTime(11,0)]);
        $url = '/advertising/'.$ad->id.'/inquiry';
        $input = ['name'=>'تست رزرو','mobile'=>'۰۹۱۲۱۲۳۴۵۶۷','intent'=>'visit','slot'=>$slot];
        $this->post($url,$input)->assertSessionHas('inquiry');
        $this->post($url,$input)->assertSessionHasErrors('slot');
        $this->assertEquals(1,DB::table('estate_visits')->where('slot_id',$slot)->count());
        $visit = DB::table('estate_visits')->where('slot_id',$slot)->first();
        $this->assertDatabaseHas('property_requests',['id'=>$visit->lead_id,'mobile'=>'09121234567','listing_id'=>$ad->id]);
        $this->actingAs($admin)->get('/dashboard/visits')->assertOk()->assertSee('تست رزرو')
            ->assertSee('<jalali-picker><input type="date" name="day"',false);
        $this->patch('/dashboard/visits/'.$visit->id,['state'=>'confirmed'])->assertSessionHasNoErrors();
        Http::fake();
        config(['estate.sms_key'=>'testing']);
        $this->artisan('estate:reminders')->assertExitCode(0);
        Http::assertNothingSent();
        $this->patch('/dashboard/visits/'.$visit->id,['state'=>'cancelled'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('estate_visits',['id'=>$visit->id,'active_slot'=>null]);
        $this->post($url,$input)->assertSessionHas('inquiry');
        $this->assertEquals(2,DB::table('estate_visits')->where('slot_id',$slot)->count());
    }

    public function test_lead_notes_and_reporting_are_private_and_followups_are_idempotent()
    {
        $ad = Advertising::published()->firstOrFail();
        $this->post('/advertising/'.$ad->id.'/inquiry',['intent'=>'call','name'=>'پیگیری','mobile'=>'09121234567'])->assertSessionHas('inquiry');
        $id = DB::table('property_requests')->where('listing_id',$ad->id)->max('id');
        $url = '/dashboard/property-requests/'.$id;
        $this->actingAs(User::where('is_admin',0)->firstOrFail());
        foreach ([$url,'/dashboard/property-requests/export','/dashboard/visits','/dashboard/insights'] as $path) {
            $this->get($path)->assertForbidden();
        }
        $this->patch($url,['stage'=>'won'])->assertForbidden();
        $admin = User::where('is_admin',1)->firstOrFail();
        $this->actingAs($admin)->patch($url,['stage'=>'negotiating','note'=>'یادداشت خصوصی مشتری',
            'follow_at'=>now()->subHour()->format('Y-m-d\TH:i')])->assertSessionHasNoErrors();
        $this->get($url)->assertOk()->assertSee('یادداشت خصوصی مشتری')
            ->assertSee('<jalali-picker><input type="datetime-local" name="follow_at"',false);
        $this->get('/dashboard/property-requests?board=1')->assertOk()->assertSee('مذاکره');
        $this->get('/dashboard/insights')->assertOk()->assertSee('/estate/jalali.js')
            ->assertSee('<jalali-picker><input type="date" name="from"',false)
            ->assertSee('<jalali-picker><input type="date" name="to"',false);
        $this->get('/advertising/'.$ad->id)->assertDontSee('یادداشت خصوصی مشتری');
        config(['estate.sms_key'=>null]);
        $this->artisan('estate:reminders')->assertExitCode(0);
        $this->artisan('estate:reminders')->assertExitCode(0);
        $this->assertEquals(1,DB::table('estate_deliveries')->where('reference','like',"follow:$id:%:".$admin->id)->count());
    }

    public function test_unknown_criteria_are_not_counted_as_exact_matches()
    {
        $lead = (object)['type_id'=>1,'district'=>null,'min_area'=>80,'max_area'=>110,'rooms'=>2,
            'min_budget'=>null,'max_budget'=>3000000000,'amenities'=>'[1,2]'];
        $ad = (object)['type_id'=>1,'agreement_amount'=>true,'amount'=>null,'property_id'=>[1],
            'info'=>collect([(object)['key'=>'area','value'=>'۹۰ متر مربع']])];
        $this->assertSame(['اتاق','بودجه','امکانات'],ListingMatch::score($ad,$lead)['missing']);
        $ad->agreement_amount = false;
        $ad->amount = 2500000000;
        $ad->property_id = [1,2];
        $ad->info->push((object)['key'=>'rooms','value'=>'۲ اتاق']);
        $this->assertEquals(100,ListingMatch::score($ad,$lead)['score']);
    }

    public function test_private_listings_cannot_be_compared_or_booked()
    {
        $ad = Advertising::published()->firstOrFail();
        DB::table('advertisings')->where('id',$ad->id)->update(['status'=>2]);
        $this->get('/compare?ids[]='.$ad->id)->assertOk()->assertViewHas('ads',function ($ads) { return $ads->isEmpty(); });
        $this->post('/advertising/'.$ad->id.'/inquiry',['intent'=>'call','mobile'=>'09121234567','name'=>'تست'])->assertNotFound();
        $this->get('/property-tools')->assertOk()->assertSee('قیمت هر متر');
    }
}
