<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', ['published' => BlogPost::published()->count(), 'drafts' => BlogPost::where('status', PostStatus::Draft->value)->count()]);
    }
}
