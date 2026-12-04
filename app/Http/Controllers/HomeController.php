<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\BlogPost;
use App\Models\ChurchProfile;
use App\Models\LandingSection;
use App\Models\Pastor;
use App\Models\ServiceSchedule;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('public.home', [
            'profile' => ChurchProfile::findOrFail(1),
            'announcements' => Announcement::where('is_active', true)->latest('id')->get(),
            'sections' => LandingSection::orderBy('sort_order')->get(),
            'pastors' => Pastor::where('is_visible', true)->orderBy('sort_order')->limit(1)->get(),
            'schedules' => ServiceSchedule::where('is_visible', true)->orderBy('sort_order')->get(),
            'posts' => BlogPost::published()->latest('published_at')->limit(1)->get(),
        ]);
    }
}
