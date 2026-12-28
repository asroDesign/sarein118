<?php

namespace Tests\Feature;

use App\Models\Advertising;
use App\Models\Blog\Blog;
use App\Models\Blog\BlogCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPublishingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $admin = User::where('email', 'demo@estate.test')->firstOrFail();
        $admin->forceFill(['is_admin'=>1])->save();
        $this->actingAs($admin);
    }

    public function test_blog_image_edit_delete_and_restore()
    {
        Storage::fake('public');
        $category = BlogCategory::create(['title'=>'آزمایش', 'e_name'=>'test', 'url'=>'test', 'create_user'=>auth()->id()]);
        $data = ['title'=>'عنوان', 'category_id'=>$category->id, 'description'=>'متن', 'meta'=>'خلاصه',
            'status'=>1, 'e_name'=>'test-story', 'pic'=>UploadedFile::fake()->image('cover.jpg')];
        $this->post(route('dashboard.blogs.store'), $data)->assertSessionHasNoErrors()->assertRedirect(route('dashboard.blogs.list'));
        $blog = Blog::where('e_name','test-story')->firstOrFail();
        Storage::disk('public')->assertExists(['thumbnails/'.$blog->image_url, $blog->image_url]);
        $this->get(route('dashboard.blogs.view',$blog))->assertOk();
        unset($data['pic']);
        $data['title']='ویرایش';
        $this->put(route('dashboard.blogs.update',$blog), $data)->assertSessionHasNoErrors();
        $this->assertSame('ویرایش', $blog->fresh()->title);
        $this->delete(route('dashboard.blogs.destroy',$blog))->assertRedirect();
        $this->assertSoftDeleted($blog);
        $this->post(route('dashboard.blogs.restore'), ['id'=>$blog->id])->assertRedirect();
        $this->assertNotNull($blog->fresh());
    }

    public function test_admin_listing_multipart_update_keeps_owner_and_gallery()
    {
        Storage::fake('uploads');
        $ad = Advertising::firstOrFail();
        $originalOwner = $ad->user_id;
        $admin = User::factory()->create(['is_admin'=>1,'role'=>'admin']);
        $this->actingAs($admin);
        $data = $ad->only('title','description','type_id','category_id','province_id','city_id','address','amount','status');
        $this->get(route('dashboard.ads.create'))->assertOk();
        $this->get(route('dashboard.ads.edit-form',$ad))->assertOk();
        $this->post(route('dashboard.ads.update',$ad), $data + ['_method'=>'PUT',
            'pic'=>UploadedFile::fake()->image('cover.jpg'),
            'gallery'=>[UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')]
        ])->assertSessionHasNoErrors()->assertRedirect(route('dashboard.ads.list'));
        $ad->refresh();
        $this->assertEquals($originalOwner,$ad->user_id);
        $paths=$ad->gallery->pluck('image_url');
        $this->assertCount(2,$paths->unique());
        Storage::disk('uploads')->assertExists(array_merge([$ad->image_url],$paths->all()));
        $this->put(route('dashboard.ads.update',$ad),$data+['deleted_gallery'=>[$ad->gallery->first()->id]])->assertSessionHasNoErrors();
        Storage::disk('uploads')->assertMissing($paths[0]);
        Storage::disk('uploads')->assertExists([$paths[1],$ad->image_url]);
    }
}
