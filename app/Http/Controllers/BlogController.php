<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;

class BlogController extends Controller
{
    public function index()
    {
        return view('public.blogs', ['posts' => BlogPost::published()->latest('published_at')->paginate(9)]);
    }

    public function show(string $slug)
    {
        return view('public.article', ['post' => BlogPost::published()->with('author')->where('slug', $slug)->firstOrFail()]);
    }
}
