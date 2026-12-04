<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Announcement;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AnnouncementTest extends ChurchTestCase
{
    private function data(array $overrides = []): array
    {
        return array_replace(['title' => 'Reunión de la comunidad', 'body' => 'Nos reunimos este sábado en la iglesia.', 'is_active' => false], $overrides);
    }

    public function test_only_active_announcements_appear_between_welcome_and_about(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="anuncios"', false);
        $inactive = Announcement::create($this->data());
        $this->get('/')->assertDontSee('id="anuncios"', false)->assertDontSee($inactive->body);
        $active = Announcement::create($this->data(['title' => 'Anuncio vigente', 'is_active' => true]));
        $this->get('/')->assertOk()->assertSeeInOrder(['id="conocenos"', 'id="anuncios"', $active->title, 'id="acerca"'], false)
            ->assertDontSee($inactive->title);
        $active->update(['is_active' => false]);
        $this->get('/')->assertDontSee('id="anuncios"', false);
    }

    public function test_admin_and_superadmin_can_manage_announcements(): void
    {
        foreach ([Role::Admin, Role::SuperAdmin] as $role) {
            $this->actingAs($this->account($role));
            $this->get('/admin/anuncios')->assertOk()->assertSee('Anuncios locales');
            $this->get('/admin/anuncios/create')->assertOk();
            $this->post('/admin/anuncios', $this->data())->assertSessionHasNoErrors()->assertRedirect();
            $announcement = Announcement::latest('id')->firstOrFail();
            $this->assertFalse($announcement->is_active);
            $this->get('/admin/anuncios/'.$announcement->id.'/edit')->assertOk();
            $this->put('/admin/anuncios/'.$announcement->id, $this->data(['title' => 'Título actualizado']))->assertSessionHasNoErrors();
            $this->patch('/admin/anuncios/'.$announcement->id.'/estado', ['is_active' => true])->assertRedirect();
            $this->get('/')->assertSee('Título actualizado');
            $this->patch('/admin/anuncios/'.$announcement->id.'/estado', ['is_active' => false])->assertRedirect();
            $this->get('/')->assertDontSee('Título actualizado');
            $this->patch('/admin/anuncios/'.$announcement->id.'/estado', ['is_active' => true]);
            $this->delete('/admin/anuncios/'.$announcement->id)->assertRedirect('/admin/anuncios');
            $this->assertSoftDeleted($announcement);
            $this->get('/')->assertDontSee('Título actualizado');
        }
    }

    public function test_visitors_and_ordinary_users_cannot_manage_announcements(): void
    {
        $announcement = Announcement::create($this->data());
        $this->get('/admin/anuncios')->assertRedirect('/login');
        $this->post('/admin/anuncios', $this->data())->assertRedirect('/login');
        $this->actingAs($this->account(Role::User));
        $this->get('/admin/anuncios')->assertForbidden();
        $this->get('/admin/anuncios/create')->assertForbidden();
        $this->get('/admin/anuncios/'.$announcement->id.'/edit')->assertForbidden();
        $this->post('/admin/anuncios', $this->data())->assertForbidden();
        $this->put('/admin/anuncios/'.$announcement->id, $this->data())->assertForbidden();
        $this->patch('/admin/anuncios/'.$announcement->id.'/estado', ['is_active' => true])->assertForbidden();
        $this->delete('/admin/anuncios/'.$announcement->id)->assertForbidden();
        $this->assertFalse($announcement->fresh()->is_active);
    }

    public function test_validation_images_and_escaped_public_content(): void
    {
        Storage::fake('public');
        $this->actingAs($this->account(Role::Admin));
        $this->post('/admin/anuncios', $this->data(['title' => '', 'body' => '', 'is_active' => 'invalid']))
            ->assertSessionHasErrors(['title', 'body', 'is_active']);
        $this->post('/admin/anuncios', $this->data(['image' => UploadedFile::fake()->create('unsafe.svg', 1, 'image/svg+xml')]))
            ->assertSessionHasErrors(['image', 'image_alt']);
        $this->post('/admin/anuncios', $this->data([
            'title' => '<script>alert(1)</script>', 'is_active' => true,
            'image' => UploadedFile::fake()->image('anuncio.jpg'), 'image_alt' => 'Cartel del evento',
        ]))->assertSessionHasNoErrors();
        $announcement = Announcement::firstOrFail();
        Storage::disk('public')->assertExists($announcement->image_path);
        $this->get('/')->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)->assertSee('Cartel del evento');
        $this->put('/admin/anuncios/'.$announcement->id, $this->data())->assertSessionHasNoErrors();
        $this->assertNotNull($announcement->fresh()->image_path);
        $this->patch('/admin/anuncios/'.$announcement->id.'/estado', ['is_active' => 'invalid'])->assertSessionHasErrors('is_active');
    }
}
