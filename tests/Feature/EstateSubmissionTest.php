<?php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{Advertising,User,Category,City,Type};
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB,Storage};

class EstateSubmissionTest extends TestCase
{
    use DatabaseTransactions;

    private function payload()
    {
        $city=City::whereNotNull('province_id')->firstOrFail();
        return ['title'=>'آگهی آزمایشی فرم جدید','description'=>str_repeat('توضیحات تست ملک. ',30),
            'category_id'=>Category::where('status',1)->firstOrFail()->id,
            'type_id'=>Type::market(true)->where('is_planed',0)->firstOrFail()->id,
            'province_id'=>$city->province_id,'city_id'=>$city->id,'address'=>'نشانی آزمایشی',
            'amount'=>'۵۰۰۰۰۰۰۰۰','area'=>'۱۱۰','rooms'=>'۲','floor'=>'۳'];
    }

    public function test_guest_sees_login_prompt_and_cannot_submit()
    {
        $this->get('/ads/submit')->assertOk()->assertSee('برای ثبت آگهی وارد حساب خود شوید')->assertDontSee('data-estate-form',false)->assertSessionHas('url.intended',route('adsSubmit'));
        $this->post('/ads/submit',$this->payload())->assertRedirect('/login');
        $this->get('/ads/submit',['X-Inertia'=>'true'])->assertStatus(409)->assertHeader('X-Inertia-Location',url('/ads/submit'));
    }

    public function test_authenticated_form_and_actual_submission_are_persisted_once_as_pending()
    {
        Storage::fake('uploads');
        $user=User::where('email','demo@estate.test')->firstOrFail();
        $this->actingAs($user)->get('/ads/submit')->assertOk()->assertSee('data-estate-form',false)->assertSee('ثبت آگهی برای بررسی');
        $payload=$this->payload()+['status'=>1,'is_vip'=>1,'user_id'=>999999,'pic'=>UploadedFile::fake()->image('main.jpg'),'gallery'=>[UploadedFile::fake()->image('one.png'),UploadedFile::fake()->image('two.png')]];
        $count=Advertising::count();
        $this->post('/ads/submit',$payload)->assertRedirect(route('adsSubmit'))->assertSessionHasNoErrors()->assertSessionHas('submission_id');
        $this->assertEquals($count+1,Advertising::count());
        $ad=Advertising::latest('id')->first();
        $this->assertEquals($user->id,$ad->user_id);
        $this->assertEquals(0,$ad->status);
        $this->assertEquals(0,$ad->is_vip);
        $this->assertEquals(500000000,$ad->amount);
        $this->assertLessThanOrEqual(150,mb_strlen($ad->meta));
        $this->assertDatabaseHas('advertisig_infos',['advertisig_id'=>$ad->id,'key'=>'area','value'=>'110 متر مربع']);
        Storage::disk('uploads')->assertExists($ad->image_url);
        $this->assertNotEmpty($ad->image); // Admin thumbnail uses the configured upload disk.
        $gallery=DB::table('advertising_galleries')->where('advertisig_id',$ad->id)->pluck('image_url');
        $this->assertCount(2,$gallery);
        foreach($gallery as $path) Storage::disk('uploads')->assertExists($path);
        $this->assertDatabaseHas('messages',['subject'=>'آگهی جدید برای بررسی']);
        $this->get('/ads/submit')->assertOk()->assertSee('آگهی شما ثبت شد');
        $this->get('/advertising/'.$ad->id)->assertNotFound();
    }

    public function test_validation_keeps_input_and_rejects_wrong_city_and_bad_images()
    {
        $this->actingAs(User::where('email','demo@estate.test')->firstOrFail());
        $payload=$this->payload();
        $payload['city_id']=City::where('province_id','!=',$payload['province_id'])->firstOrFail()->id;
        $payload['pic']=UploadedFile::fake()->create('unsafe.svg',1,'image/svg+xml');
        $count=Advertising::count();
        $this->from('/ads/submit')->post('/ads/submit',$payload)->assertRedirect('/ads/submit')->assertSessionHasErrors(['city_id','pic'])->assertSessionHasInput('title',$payload['title']);
        $this->assertEquals($count,Advertising::count());
        $this->from('/ads/submit')->post('/ads/submit',$this->payload()+['pic'=>UploadedFile::fake()->image('large.jpg')->size(2100)])->assertSessionHasErrors('pic');
        $this->from('/ads/submit')->post('/ads/submit',$this->payload()+['gallery'=>array_fill(0,4,UploadedFile::fake()->image('large.jpg')->size(1800))])->assertSessionHasErrors('gallery');
    }

    public function test_agreement_without_photo_duplicate_titles_and_paid_status()
    {
        $this->actingAs(User::where('email','demo@estate.test')->firstOrFail());
        $payload=$this->payload();unset($payload['amount']);$payload['agreement_amount']=1;
        $this->post('/ads/submit',$payload)->assertSessionHasNoErrors()->assertSessionHas('submission_id');
        $first=Advertising::latest('id')->first();
        $this->assertNull($first->amount);$this->assertNull($first->image_url);
        DB::table('types')->where('id',$payload['type_id'])->update(['is_planed'=>1,'amount'=>50000]);
        $this->post('/ads/submit',$payload)->assertSessionHasNoErrors()->assertSessionHas('payment_pending',true);
        $second=Advertising::latest('id')->first();
        $this->assertNotEquals($first->url,$second->url);
        $this->assertEquals(0,$second->status);
        $this->assertTrue($second->extraData->payment_required);
    }

    public function test_storage_failure_rolls_back_and_shows_error_instead_of_success()
    {
        $this->actingAs(User::where('email','demo@estate.test')->firstOrFail());
        $disk=\Mockery::mock();$disk->shouldReceive('putFileAs')->once()->andThrow(new \RuntimeException('Test upload failure'));$disk->shouldReceive('delete')->once()->with([]);
        Storage::shouldReceive('disk')->with('uploads')->andReturn($disk);
        $count=Advertising::count();
        $this->from('/ads/submit')->post('/ads/submit',$this->payload()+['pic'=>UploadedFile::fake()->image('main.jpg')])->assertRedirect('/ads/submit')->assertSessionHasErrors('submission')->assertSessionMissing('success');
        $this->assertEquals($count,Advertising::count());
    }
}
