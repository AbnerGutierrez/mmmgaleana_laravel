<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlogPostRequest;
use App\Models\BlogPost;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class BlogController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', BlogPost::class);

        return view('admin.blogs.index', ['posts' => BlogPost::with('author')->latest()->paginate(15)]);
    }

    public function create()
    {
        Gate::authorize('create', BlogPost::class);

        return view('admin.blogs.form', ['post' => new BlogPost]);
    }

    public function store(BlogPostRequest $request)
    {
        $post = new BlogPost($request->safe()->except('cover'));
        $post->author_id = $request->user()->id;
        $post->last_editor_id = $request->user()->id;
        if ($request->hasFile('cover')) {
            $post->cover_path = $request->file('cover')->store('blogs', 'public');
        }
        $post->save();

        return redirect()->route('admin.blogs.edit', $post)->with('status', 'Borrador guardado.');
    }

    public function edit(BlogPost $blog)
    {
        Gate::authorize('update', $blog);

        return view('admin.blogs.form', ['post' => $blog]);
    }

    public function update(BlogPostRequest $request, BlogPost $blog)
    {
        $blog->fill($request->safe()->except('cover'));
        $blog->last_editor_id = $request->user()->id;
        if ($request->hasFile('cover')) {
            $blog->cover_path = $request->file('cover')->store('blogs', 'public');
        }
        $blog->save();

        return back()->with('status', 'Artículo guardado.');
    }

    public function destroy(BlogPost $blog)
    {
        Gate::authorize('delete', $blog);
        DB::transaction(function () use ($blog) {
            $blog->delete();

            if ($blog->cover_path && ! Storage::disk('public')->delete($blog->cover_path)) {
                throw ValidationException::withMessages([
                    'cover' => 'No se pudo eliminar la portada. Revisa los permisos de almacenamiento e inténtalo de nuevo.',
                ]);
            }
        });

        return redirect()->route('admin.blogs.index')->with('status', 'Artículo eliminado.');
    }
}
