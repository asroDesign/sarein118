<?php

namespace Tests\Feature;

use App\Models\{Advertising,Type,User};
use App\Support\{EstateSearch,ListingMatch};
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EstateLeaseTest extends TestCase
{
    use DatabaseTransactions;

    public function test_short_term_types_are_never_public_or_accepted_even_when_active()
    {
        $user=User::where('email','demo@estate.test')->firstOrFail();
        $ad=Advertising::published()->firstOrFail();
        foreach (['اجاره روزانه','اجاره ساعتی','فروش و اجاره روزانه','hourly rent'] as $title) {
            $id=DB::table('types')->insertGetId(['title'=>$title,'status'=>1,'exp_date_ads'=>30]);
            DB::table('advertisings')->where('id',$ad->id)->update(['type_id'=>$id]);
            $this->assertNull(Type::kind($title));
            $this->assertFalse(Advertising::published()->whereKey($ad->id)->exists());
            $this->actingAs($user)->post('/ads/submit',['type_id'=>$id])->assertSessionHasErrors('type_id');
        }
    }

    public function test_monthly_and_full_deposit_never_enter_sale_prices_or_each_others_matches()
    {
        $this->actingAs(User::where('email','demo@estate.test')->firstOrFail());
        $input=Advertising::published()->firstOrFail()->only('description','city_id','category_id','address','province_id');
        $input['title']='ملک آزمایش رهن';
        $input['amount']=987654321;
        foreach (['اجاره ماهانه'=>[0,5000000],'رهن کامل'=>[350000000,0]] as $title=>[$deposit,$rent]) {
            $type=Type::rentals()->where('title',$title)->firstOrFail();
            $input['type_id']=$type->id;
            $input['deposit_amount']=$deposit;
            $input['monthly_rent']=$rent ?: null;
            $this->post('/ads/submit',$input)->assertSessionHasNoErrors()->assertSessionHas('submission_id');
            $id=session('submission_id');
            $this->assertDatabaseHas('advertisings',['id'=>$id,'amount'=>null,'monthly_rent'=>$rent,'deposit_amount'=>$deposit]);
            DB::table('advertisings')->where('id',$id)->update(['url'=>'lease-test-'.$id,'status'=>1,'is_request'=>0]);
            $this->assertFalse(Advertising::saleOffers()->whereKey($id)->exists());
            $this->assertTrue(EstateSearch::listings(['rent_max'=>$rent,'deposit_max'=>$deposit])->whereKey($id)->exists());
            $this->assertFalse(EstateSearch::listings(['max'=>999999999])->whereKey($id)->exists());
            $lead=(object)['type_id'=>$type->id,'city_id'=>$input['city_id'],'category_id'=>$input['category_id'],
                'rooms'=>null,'min_area'=>null,'max_area'=>null,'district'=>null,'max_deposit'=>$deposit,'max_rent'=>$rent];
            $matches=ListingMatch::suggestions($lead);
            $this->assertNotEmpty($matches);
            foreach ($matches as $match) $this->assertSame($type->market_kind,$match['ad']->type->market_kind);
        }
    }

    public function test_saved_search_is_private_and_preserves_zero_limits()
    {
        $user=User::where('email','demo@estate.test')->firstOrFail();
        $this->actingAs($user)->post('/user/searches',['name'=>'بدون ودیعه','deposit_max'=>0])->assertRedirect('/user/saved');
        $row=DB::table('estate_searches')->where('user_id',$user->id)->latest('id')->first();
        $this->assertEquals(0,json_decode($row->filters,true)['deposit_max']);
        $this->patch('/user/searches/'.$row->id,['notify'=>0])->assertSessionHasNoErrors();
        $this->actingAs(User::where('is_admin',1)->firstOrFail())->delete('/user/searches/'.$row->id)->assertNotFound();
        $this->assertDatabaseHas('estate_searches',['id'=>$row->id,'notify'=>0]);
    }

    public function test_redirects_are_for_local_missing_pages_only()
    {
        $this->actingAs(User::where('is_admin',1)->firstOrFail())->get('/dashboard/estate-settings')->assertOk();
        $this->get('/old-district')->assertNotFound();
        $this->post('/dashboard/estate-paths',['source'=>'/old-district','target'=>'//example.org'])->assertSessionHasErrors('target');
        $this->post('/dashboard/estate-paths',['source'=>'/old-district','target'=>'/valuation'])->assertSessionHasNoErrors();
        $this->get('/old-district')->assertStatus(301)->assertRedirect('/valuation');
    }
}
