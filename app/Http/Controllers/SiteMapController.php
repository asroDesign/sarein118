<?php

namespace App\Http\Controllers;

use App\Models\Blog\Blog;
use Illuminate\Http\Request;

class SiteMapController extends Controller
{
    public function sitemap(){
        $blog=Blog::where('status',1)->count();
        return response()->view('seo.sitemap',compact('blog'))
            ->header('Content-Type','text/xml');
    }
    public function sitemap_blogs($page){
        $offset=($page-1)*100;
        $blogs=Blog::where('status',1)->offset($offset)->limit(100)
            ->get();
        return response()->view('seo.sitemap-blogs',['blogs'=>$blogs])
            ->header('Content-Type','text/xml');
    }
}
