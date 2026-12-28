<?php

namespace App\Http\Controllers;

use App\Models\Blog\Blog;
use Illuminate\Http\Request;

class SiteMapController extends Controller
{
    public function sitemap(){
        $blog=Blog::published()->count();
        return response()->view('seo.sitemap',compact('blog'))
            ->header('Content-Type','text/xml');
    }
    public function sitemap_blogs($page){
        abort_if($page < 1, 404);
        $offset=($page-1)*100;
        $blogs=Blog::published()->orderBy('id')->offset($offset)->limit(100)
            ->get();
        return response()->view('seo.sitemap-blogs',['blogs'=>$blogs])
            ->header('Content-Type','text/xml');
    }
}
