<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Enums\Role;
use App\Models\BlogPost;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BlogTest extends ChurchTestCase
{
    public function test_admin_can_edit_and_publish_another_authors_article(): void
    {
        $author = $this->account(Role::Admin);
        $editor = $this->account(Role::Admin);
        $post = $this->article($author);
        $this->get('/blogs/'.$post->slug)->assertNotFound();
        $this->actingAs($editor)->put('/admin/blogs/'.$post->id, $this->postData(['title' => 'Editado por otro administrador']))->assertSessionHasNoErrors();
        $this->assertSame($author->id, $post->fresh()->author_id);
        $this->assertSame($editor->id, $post->fresh()->last_editor_id);
        $this->post('/admin/blogs/'.$post->id.'/publicar')->assertRedirect();
        $this->get('/blogs/'.$post->slug)->assertOk()->assertSee('Editado por otro administrador');
        $this->get('/blogs')->assertSee('Editado por otro administrador');
        $this->get('/')->assertDontSee('Editado por otro administrador');
        $this->get('/sitemap.xml')->assertSee($post->slug);
        $this->post('/admin/blogs/'.$post->id.'/retirar')->assertRedirect();
        $this->get('/blogs/'.$post->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee($post->slug);
        $this->delete('/admin/blogs/'.$post->id)->assertRedirect('/admin/blogs');
        $this->assertSoftDeleted($post);
    }

    public function test_slug_is_unique_and_stays_fixed_after_withdrawal(): void
    {
        $admin = $this->account(Role::Admin);
        $post = $this->article($admin);
        $this->actingAs($admin)->post('/admin/blogs', $this->postData())->assertSessionHasErrors('slug');
        $this->post('/admin/blogs/'.$post->id.'/publicar');
        $this->post('/admin/blogs/'.$post->id.'/retirar');
        $this->put('/admin/blogs/'.$post->id, $this->postData(['slug' => 'otra-direccion']))->assertSessionHasErrors('slug');
        $this->assertSame('una-fe-que-nos-une', $post->fresh()->slug);
    }

    public function test_upload_validation_and_storage(): void
    {
        Storage::fake('public');
        $admin = $this->account(Role::Admin);
        $this->actingAs($admin)->post('/admin/blogs', $this->postData(['cover' => UploadedFile::fake()->create('unsafe.svg', 1, 'image/svg+xml')]))->assertSessionHasErrors('cover');
        $this->post('/admin/blogs', $this->postData(['cover' => UploadedFile::fake()->image('large.jpg')->size(5121), 'cover_alt' => 'Portada']))->assertSessionHasErrors('cover');
        $this->post('/admin/blogs', $this->postData(['cover' => UploadedFile::fake()->image('portada.png'), 'cover_alt' => 'Nuestra iglesia']))->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists(BlogPost::firstOrFail()->cover_path);
    }

    public function test_public_markdown_and_publication_scope(): void
    {
        $post = $this->article($this->account(Role::Admin), ['status' => PostStatus::Published, 'published_at' => now(), 'body' => "<script>alert(1)</script>\n\n[x](javascript:alert(1)) **Fe**"]);
        $this->get('/blogs/'.$post->slug)->assertOk()->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('href="javascript:', false)->assertSee('<strong>Fe</strong>', false);
        $post->published_at = now()->addDay();
        $post->save();
        $this->get('/blogs/'.$post->slug)->assertNotFound();
    }

    public function test_editor_keeps_saved_content_and_has_no_preview_panel(): void
    {
        $admin = $this->account(Role::Admin);
        $post = $this->article($admin, ['body' => "## Un título\n\n**Fe** y ==esperanza=="]);
        $this->actingAs($admin)->get('/admin/blogs/'.$post->id.'/edit')
            ->assertOk()
            ->assertSee('data-blog-editor', false)
            ->assertSee('**Fe** y ==esperanza==')
            ->assertDontSee('Vista previa')
            ->assertDontSee('wire:model.live', false);
    }

    public function test_editor_formatting_survives_saving_and_publication(): void
    {
        $admin = $this->account(Role::Admin);
        $body = "## Caminar en la fe\n\n**Firmes** y *unidos* con ==**esperanza**==.\n\n- Oración\n- Servicio\n\n> Un mensaje de fe\n\n<script>alert(1)</script>\n\n[x](javascript:alert(1))";
        $this->actingAs($admin)->post('/admin/blogs', $this->postData(['body' => $body]))->assertSessionHasNoErrors();
        $post = BlogPost::firstOrFail();
        $this->assertSame($body, $post->body);
        $this->post('/admin/blogs/'.$post->id.'/publicar')->assertRedirect();
        $this->get('/blogs/'.$post->slug)->assertOk()
            ->assertSee('<h2>Caminar en la fe</h2>', false)
            ->assertSee('<strong>Firmes</strong>', false)
            ->assertSee('<em>unidos</em>', false)
            ->assertSee('<mark><strong>esperanza</strong></mark>', false)
            ->assertSee('<li>Oración</li>', false)
            ->assertSee('<blockquote>', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('href="javascript:', false);
    }

    public function test_user_cannot_write_articles_or_forge_publication_metadata(): void
    {
        $this->actingAs($this->account())->post('/admin/blogs', $this->postData())->assertForbidden();
        $this->actingAs($this->account(Role::Admin))->post('/admin/blogs', $this->postData(['author_id' => 1, 'status' => 'publicado']))->assertSessionHasErrors(['author_id', 'status']);
    }
}
