<?php

namespace Tests\Feature;

use App\Models\{Advertising,Type,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{DB,Http};
use Tests\TestCase;

class EstateCommerceTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_package_is_credited_once_and_used_for_paid_listing()
    {
        $user=User::where('email','demo@estate.test')->firstOrFail();
        $this->actingAs($user)->get('/dashboard/packages')->assertForbidden();
        $user->forceFill(['is_admin'=>1])->save();
        $this->get('/dashboard/packages')->assertOk();
        $this->post('/dashboard/packages',['title'=>'دو آگهی','amount'=>120000,'days'=>30,'quota'=>2,'active'=>1])->assertSessionHasNoErrors();
        $package=DB::table('listing_packages')->latest('id')->first();
        $user->forceFill(['is_admin'=>0])->save();
        $this->get('/user/package')->assertOk()->assertSee('دو آگهی');
        config(['services.saman.terminal'=>'123']);
        Http::fake([
            '*/OnlinePG/OnlinePG'=>Http::response(['status'=>1,'token'=>'test-token']),
            '*/VerifyTransaction'=>Http::response(['ResultCode'=>0,'Success'=>true,'TransactionDetail'=>[
                'RefNum'=>'ref-001','TerminalNumber'=>123,'OrginalAmount'=>120000]])
        ]);
        $this->post('/user/package',['package_id'=>$package->id,'amount'=>1])->assertOk()->assertSee('test-token');
        $order=DB::table('estate_payments')->first();
        $this->assertEquals(120000,$order->amount);
        $callback=['ResNum'=>$order->id,'Token'=>'test-token','Status'=>2,'RefNum'=>'ref-001'];
        $this->post('/user/wallet/charge/verify',array_merge($callback,['Token'=>'invalid']))->assertNotFound();
        $this->post('/user/wallet/charge/verify',$callback)->assertRedirect('/user/package');
        $this->post('/user/wallet/charge/verify',$callback)->assertRedirect();
        $this->assertEquals(1,DB::table('transactions')->where('order_id',$order->id)->count());
        $this->assertEquals(2,DB::table('estate_payments')->find($order->id)->remaining);
        $ad=Advertising::firstOrFail();
        Type::whereKey($ad->type_id)->update(['is_planed'=>1,'amount'=>50000]);
        $this->post('/ads/submit',$ad->only('title','description','amount','address','city_id','province_id','category_id','type_id'))
            ->assertSessionHasNoErrors()->assertSessionHas('payment_pending',false);
        $this->assertEquals(1,DB::table('estate_payments')->find($order->id)->remaining);
    }

    public function test_customer_referral_and_duplicate_protection()
    {
        $user=User::where('email','demo@estate.test')->firstOrFail();
        $this->actingAs($user)->get('/user/introduction-link')->assertOk();
        $this->post('/user/introduction-add-mobile',['mobile'=>'09121111111'])->assertSessionHasNoErrors();
        $this->post('/user/introduction-add-mobile',['mobile'=>'09121111111'])->assertSessionHasErrors('mobile');
        $this->assertDatabaseHas('estate_referrals',['user_id'=>$user->id,'mobile'=>'09121111111']);
        $this->get('/dashboard/referrals')->assertForbidden();
    }
}
