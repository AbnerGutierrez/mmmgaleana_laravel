<?php

namespace App\Http\Requests;

use App\Models\BlogPost;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('blog');

        return $post ? $this->user()->can('update', $post) : $this->user()->can('create', BlogPost::class);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('blog_posts')->ignore($this->route('blog')?->id)],
            'excerpt' => ['required', 'string', 'max:500'], 'body' => ['required', 'string', 'max:100000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'cover_alt' => ['nullable', Rule::requiredIf(fn () => $this->hasFile('cover') || (bool) $this->route('blog')?->cover_path), 'string', 'max:255'],
            'status' => ['prohibited'], 'author_id' => ['prohibited'], 'last_editor_id' => ['prohibited'], 'published_at' => ['prohibited'],
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            $post = $this->route('blog');
            if ($post?->published_at && $this->input('slug') !== $post->slug) {
                $validator->errors()->add('slug', 'La dirección de un artículo publicado no puede cambiar.');
            }
        }];
    }
}
