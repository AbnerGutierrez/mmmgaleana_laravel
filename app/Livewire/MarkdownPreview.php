<?php

namespace App\Livewire;

use App\Models\BlogPost;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class MarkdownPreview extends Component
{
    public string $body = '';

    public function render()
    {
        Gate::authorize('create', BlogPost::class);
        abort_unless(auth()->user()->hasVerifiedEmail(), 403);
        $this->validate(['body' => ['string', 'max:100000']]);

        return view('livewire.markdown-preview', ['html' => BlogPost::renderMarkdown($this->body)]);
    }
}
