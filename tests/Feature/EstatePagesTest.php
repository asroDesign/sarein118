<?php
namespace Tests\Feature;
use Tests\TestCase;
use App\Models\{Advertising,User};
use App\Http\Controllers\Front\EstateController;
use Illuminate\Support\Facades\DB;
class EstatePagesTest extends TestCase {
    public function test_home_is_server_rendered_and_filterable() {
        $this->get('/')->assertOk()->assertSee('جای خوب زندگی')->assertSee('rel="canonical"',false)->assertSee('application/ld+json',false);
        $this->get('/?q=nonexistent-estate-test')->assertOk()->assertSee('هنوز ملکی')->assertSee('noindex,follow',false);
        $this->get('/?sort=cheapest')->assertOk();
        foreach(['/about-us','/contact-us','/blogs','/login'] as $page) $this->get($page)->assertOk();
        $this->get('/?page=2')->assertOk()->assertSee('?page=2',false);
    }
    public function test_listing_and_sitemap_exclude_unpublished_properties() {
        $ad=Advertising::where('url','estate-demo-1')->firstOrFail();
        $this->get('/advertising/'.$ad->id)->assertOk()->assertSee($ad->title)->assertSee('RealEstateListing',false);
        DB::beginTransaction();
        try {
            DB::table('advertisings')->where('id',$ad->id)->update(['status'=>0]);
            $this->get('/advertising/'.$ad->id)->assertNotFound();
            $this->get('/sitemap.xml')->assertOk()->assertDontSee('<loc>'.url('/advertising/'.$ad->id).'</loc>',false);
            $this->get('/?q='.urlencode($ad->title))->assertDontSee('href="'.url('/advertising/'.$ad->id).'"',false);
        } finally {DB::rollBack();}
        $this->get('/robots.txt')->assertOk()->assertSee(url('/sitemap.xml'),false);
    }
    public function test_seo_permissions_and_persistence() {
        $this->get('/dashboard/seo')->assertRedirect();
        $this->actingAs(User::where('email','demo@estate.test')->firstOrFail())->get('/dashboard/seo')->assertForbidden();
        $this->flushSession();
        $admin=User::where('email','admin@estate.test')->firstOrFail();
        $ad=Advertising::where('url','estate-demo-1')->firstOrFail();
        DB::beginTransaction();
        try {
            $this->actingAs($admin)->get('/dashboard/seo')->assertOk();
            $this->post('/estate/bookmark/'.$ad->id)->assertRedirect();
            $this->get('/advertising/'.$ad->id)->assertOk()->assertSee('حذف از نشان‌شده‌ها');
            $this->post('/estate/bookmark/'.$ad->id)->assertRedirect();
            $this->get('/advertising/'.$ad->id)->assertOk()->assertSee('ذخیره در نشان‌شده‌ها');
            $this->put('/dashboard/seo',['SEO_HOME_TITLE'=>'عنوان تست سئو','SEO_HOME_DESCRIPTION'=>'توضیحات تست'])->assertRedirect();
            $this->get('/')->assertSee('<title>عنوان تست سئو</title>',false);
            $this->put('/dashboard/seo/'.$ad->id,['seo_title'=>'عنوان اختصاصی','seo_description'=>'توضیح اختصاصی','seo_noindex'=>1])->assertRedirect();
            $this->get('/advertising/'.$ad->id)->assertSee('<title>عنوان اختصاصی</title>',false)->assertSee('noindex,follow',false);
            $this->get('/sitemap.xml')->assertDontSee('<loc>'.url('/advertising/'.$ad->id).'</loc>',false);
            $this->put('/dashboard/seo/'.$ad->id,['seo_title'=>'','seo_description'=>''])->assertRedirect();
            $this->assertNull($ad->fresh()->seo_title);
            $this->assertEquals(0,$ad->fresh()->seo_noindex);
        } finally {DB::rollBack();cache()->forget('configs');}
    }
}
