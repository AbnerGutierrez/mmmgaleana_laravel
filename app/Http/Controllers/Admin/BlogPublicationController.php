<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BlogPublicationController extends Controller
{
    public function store(Request $request, BlogPost $blog)
    {
        Gate::authorize('publish', $blog);
        $blog->status = PostStatus::Published;
        $blog->published_at ??= now();
        $blog->last_editor_id = $request->user()->id;
        $blog->save();

        return back()->with('status', 'Artículo publicado.');
    }

    public function destroy(Request $request, BlogPost $blog)
    {
        Gate::authorize('publish', $blog);
        $blog->status = PostStatus::Draft;
        $blog->last_editor_id = $request->user()->id;
        $blog->save();

        return back()->with('status', 'Publicación retirada.');
    }
}
