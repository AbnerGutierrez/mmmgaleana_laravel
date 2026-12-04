<?php

namespace App\Http\Controllers;

use App\Models\LandingSection;
use App\Models\Pastor;

class AboutController extends Controller
{
    public function show(string $section)
    {
        return view('public.about', [
            'section' => LandingSection::where('key', $section)->firstOrFail(),
        ]);
    }

    public function pastors()
    {
        return view('public.pastors', [
            'pastors' => Pastor::where('is_visible', true)->orderBy('sort_order')->get(),
        ]);
    }
}
