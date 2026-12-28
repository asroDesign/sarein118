<?php

namespace Tests\Feature;

use App\Models\Blog\Blog;
use App\Models\Blog\BlogCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EstateMagazineTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_articles_are_public()
    {
        $category = BlogCategory::create(['title'=>'راهنما', 'e_name'=>'guide', 'url'=>'guide']);
        foreach (['draft'=>-1, 'disabled'=>0, 'removed'=>1, 'published'=>1] as $slug=>$status) {
            $post = Blog::create([
                'title'=>'story-'.$slug, 'url'=>$slug, 'e_name'=>$slug, 'category_id'=>$category->id,
                'meta'=>'خلاصه', 'status'=>$status,
                'description'=>'<h2>راهنما</h2><p onclick="bad()">متن</p><script>bad()</script><a href="javascript:bad()">link</a>',
            ]);
            if ($slug === 'removed') $post->delete();
        }
        foreach (['/blogs','/blog/published','/sitemap.xml','/blog-list','/get-blog-side-info'] as $url) {
            $this->get($url)->assertOk()->assertSee('published')->assertDontSee('story-draft')
                ->assertDontSee('story-disabled')->assertDontSee('story-removed');
        }
        foreach (['draft','disabled','removed','missing'] as $slug) {
            $this->get('/blog/'.$slug)->assertNotFound();
            $this->get('/sitemap.xml')->assertDontSee('/blog/'.$slug, false);
        }
        $this->get('/blog/published')->assertSee('BlogPosting')->assertSee('<h2>راهنما</h2>',false)
            ->assertSee('<p>متن</p>',false)->assertDontSee('bad()',false);
        $this->get('/blogs?q=missing')->assertOk()->assertDontSee('story-published');
    }

    public function test_search_and_category_are_preserved_when_paginating()
    {
        $category = BlogCategory::create(['title'=>'سرعین','e_name'=>'city','url'=>'city']);
        foreach (range(1,10) as $id) {
            Blog::create(['title'=>'guide-'.$id,'url'=>'guide-'.$id,'e_name'=>'guide-'.$id,
                'category_id'=>$category->id,'description'=>'مقاله','meta'=>'خلاصه','status'=>1]);
        }
        $filter = '/blogs?q=guide&category='.$category->id;
        $this->get($filter)->assertOk()->assertSee('rel="next"',false)->assertSee('q=guide')->assertSee('category='.$category->id);
        $this->get($filter.'&page=2')->assertOk()->assertSee('guide-1')->assertDontSee('guide-10');
    }
}
