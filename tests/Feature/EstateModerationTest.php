<?php

namespace Tests\Feature;

use App\Models\{Advertising, Category, City, User};
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EstateModerationTest extends TestCase
{
    use DatabaseTransactions;

    private function admin()
    {
        return User::where('is_admin', 1)->firstOrFail();
    }

    public function test_admin_can_label_suspend_republish_and_soft_delete_a_listing()
    {
        $ad = Advertising::published()->firstOrFail();
        $url = route('advertisingShow', $ad->id);
        $this->actingAs($this->admin())->get('/dashboard/ads')->assertOk()->assertSee('تعلیق آگهی');
        foreach (['is_vip','is_certified'] as $label) {
            $this->patch(route('dashboard.ads.label', $ad->id), ['label'=>$label, 'enabled'=>1])->assertSessionHasNoErrors();
        }
        $this->get('/')->assertViewHas('featured', function ($items) use ($ad) { return $items->contains($ad); });
        $this->get($url)->assertSee('تأیید گواهی‌شده');
        $this->put(route('dashboard.ads.status', $ad->id), ['status'=>2])->assertSessionHasNoErrors();
        $this->get($url)->assertNotFound();
        $this->get('/api/v1/get-advertising?ads_id='.$ad->id)->assertNotFound();
        $this->get('/')->assertViewHas('featured', function ($items) use ($ad) { return !$items->contains($ad); });
        $this->put(route('dashboard.ads.status', $ad->id), ['status'=>1])->assertSessionHasNoErrors();
        $this->get($url)->assertOk();
        $this->delete(route('dashboard.ads.destroy', $ad->id))->assertRedirect();
        $this->get($url)->assertNotFound();
        $this->delete(route('dashboard.ads.destroy', $ad->id))->assertNotFound();
        $this->assertSoftDeleted($ad);
    }

    public function test_guest_request_is_private_and_admin_can_record_contact()
    {
        $payload = [
            'mobile'=>'۰۹۱۲۳۴۵۶۷۸۹', 'requirements'=>'دوخوابه با پارکینگ',
            'category_id'=>Category::where('status',1)->firstOrFail()->id,
            'city_id'=>City::whereNotNull('title')->firstOrFail()->id,
        ];
        $this->post('/property-requests', $payload)->assertRedirect(route('main').'#property-request')
            ->assertSessionHas('property_requested');
        $row = DB::table('property_requests')->where('mobile','09123456789')->latest('id')->first();
        $this->assertSame($payload['requirements'], $row->requirements);
        $this->get('/')->assertDontSee($row->mobile);
        $this->actingAs(User::where('is_admin',0)->firstOrFail())->get('/dashboard/property-requests')->assertForbidden();
        $this->patch('/dashboard/property-requests/'.$row->id, ['contacted'=>1])->assertForbidden();
        $this->actingAs($this->admin())->get('/dashboard')->assertOk()->assertViewHas('stats', function ($stats) {
            return $stats['requests']->weekly > 0 && $stats['requests']->pending > 0;
        });
        $this->get('/dashboard/property-requests?state=pending')->assertSee('tel:'.$row->mobile, false);
        $this->patch('/dashboard/property-requests/'.$row->id, ['contacted'=>1])->assertRedirect();
        $this->assertNotNull(DB::table('property_requests')->where('id',$row->id)->value('contacted_at'));
    }

    public function test_invalid_request_is_rejected()
    {
        $this->post('/property-requests',['mobile'=>'abc','category_id'=>-1,'city_id'=>-1])
            ->assertSessionHasErrors(['mobile','category_id','city_id','requirements'], null, 'propertyRequest');
        $this->assertDatabaseMissing('property_requests',['mobile'=>'abc']);
    }
}
