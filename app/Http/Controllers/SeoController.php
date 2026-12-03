<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;

class SeoController extends Controller
{
    public function sitemap()
    {
        return response()->view('public.sitemap', ['posts' => BlogPost::published()->get()], 200)->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nAllow: /\nDisallow: /cuenta\nDisallow: /admin\nDisallow: /superadmin\nDisallow: /login\nDisallow: /register\nSitemap: ".route('public.sitemap')."\n")->header('Content-Type', 'text/plain');
    }
}
