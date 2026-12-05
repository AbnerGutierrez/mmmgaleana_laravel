<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Devotional;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DevotionalTest extends ChurchTestCase
{
    private function data(array $overrides = []): array
    {
        return array_replace([
            'title' => 'El Señor es mi pastor',
            'main_book' => 'Salmos 23',
            'image_alt' => 'Un camino entre montañas',
            'is_active' => false,
        ], $overrides);
    }

    public function test_only_active_devotionals_appear_directly_after_the_motto(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="devocionales"', false);
        Devotional::create($this->data(['title' => 'Devocional inactivo', 'image_path' => 'devotionals/inactivo.jpg']));
        $active = Devotional::create($this->data(['is_active' => true, 'image_path' => 'devotionals/activo.jpg']));

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['id="lema"', 'id="devocionales"', $active->main_book, $active->title, 'id="servicios"'], false)
            ->assertSee('src="'.Storage::disk('public')->url($active->image_path).'"', false)
            ->assertDontSee('Devocional inactivo');

        $active->update(['is_active' => false]);
        $this->get('/')->assertDontSee('id="devocionales"', false);
    }

    public function test_photo_urls_preserve_the_current_origin_when_local_site_uses_a_port(): void
    {
        config(['app.url' => 'http://localhost']);
        $admin = $this->account(Role::Admin);
        $devotional = Devotional::create($this->data([
            'is_active' => true,
            'image_path' => 'devotionals/foto.jpg',
        ]));

        $this->get('http://127.0.0.1:8000/')->assertOk()
            ->assertSee('src="/storage/devotionals/foto.jpg"', false)
            ->assertDontSee('src="http://localhost/storage/devotionals/', false);
        $this->actingAs($admin)->get('http://127.0.0.1:8000/admin/devocionales/'.$devotional->id.'/edit')
            ->assertOk()->assertSee('src="/storage/devotionals/foto.jpg"', false);
    }

    public function test_admin_and_superadmin_can_create_edit_toggle_and_delete_devotionals(): void
    {
        Storage::fake('public');
        foreach ([Role::Admin, Role::SuperAdmin] as $role) {
            $this->actingAs($this->account($role));
            $this->get('/admin/devocionales')->assertOk()->assertSee('Devocionales');
            $this->get('/admin/devocionales/create')->assertOk()->assertSee('Libro principal');
            $this->post('/admin/devocionales', $this->data([
                'image' => UploadedFile::fake()->image('devocional.jpg'),
            ]))->assertSessionHasNoErrors()->assertRedirect();
            $devotional = Devotional::latest('id')->firstOrFail();
            $this->assertFalse($devotional->is_active);
            Storage::disk('public')->assertExists($devotional->image_path);
            $this->get('/admin/devocionales/'.$devotional->id.'/edit')->assertOk();
            $this->put('/admin/devocionales/'.$devotional->id, $this->data([
                'title' => 'Confía en Dios', 'main_book' => 'Proverbios 3:5',
            ]))->assertSessionHasNoErrors();
            $this->assertSame($devotional->image_path, $devotional->fresh()->image_path);
            $this->patch('/admin/devocionales/'.$devotional->id.'/estado', ['is_active' => true])->assertRedirect();
            $this->get('/')->assertSee('Confía en Dios')->assertSee('Proverbios 3:5');
            $this->patch('/admin/devocionales/'.$devotional->id.'/estado', ['is_active' => false])->assertRedirect();
            $this->get('/')->assertDontSee('Confía en Dios');
            $this->put('/admin/devocionales/'.$devotional->id, $this->data([
                'image' => UploadedFile::fake()->image('nueva.jpg'),
            ]))->assertSessionHasNoErrors();
            $newPath = $devotional->fresh()->image_path;
            $this->assertNotSame($devotional->image_path, $newPath);
            Storage::disk('public')->assertExists($newPath);
            $this->delete('/admin/devocionales/'.$devotional->id)->assertRedirect('/admin/devocionales');
            $this->assertSoftDeleted($devotional);
            Storage::disk('public')->assertMissing($newPath);
            $this->get('/admin/devocionales/'.$devotional->id.'/edit')->assertNotFound();
        }
    }

    public function test_visitors_and_ordinary_users_cannot_manage_devotionals(): void
    {
        $devotional = Devotional::create($this->data(['image_path' => 'devotionals/foto.jpg']));
        foreach ([null, $this->account(Role::User)] as $user) {
            if ($user) {
                $this->actingAs($user);
            }
            foreach ([
                ['GET', '/admin/devocionales', []],
                ['GET', '/admin/devocionales/create', []],
                ['GET', '/admin/devocionales/'.$devotional->id.'/edit', []],
                ['POST', '/admin/devocionales', $this->data()],
                ['PUT', '/admin/devocionales/'.$devotional->id, $this->data()],
                ['PATCH', '/admin/devocionales/'.$devotional->id.'/estado', ['is_active' => true]],
                ['DELETE', '/admin/devocionales/'.$devotional->id, []],
            ] as [$method, $url, $data]) {
                $response = $this->call($method, $url, $data);
                $user ? $response->assertForbidden() : $response->assertRedirect('/login');
            }
        }
        $this->assertFalse($devotional->fresh()->is_active);
        $this->assertNotSoftDeleted($devotional);
    }

    public function test_validation_requires_title_book_and_safe_photo_and_escapes_content(): void
    {
        Storage::fake('public');
        $this->actingAs($this->account(Role::Admin));
        $this->post('/admin/devocionales', [])->assertSessionHasErrors(['title', 'main_book', 'image', 'image_alt', 'is_active']);
        foreach ([
            UploadedFile::fake()->create('unsafe.svg', 1, 'image/svg+xml'),
            UploadedFile::fake()->image('large.jpg')->size(5121),
        ] as $image) {
            $this->post('/admin/devocionales', $this->data(['image' => $image]))->assertSessionHasErrors('image');
        }
        $this->post('/admin/devocionales', $this->data([
            'title' => '<script>alert(1)</script>', 'main_book' => '<b>Salmos</b>',
            'image' => UploadedFile::fake()->image('foto.webp'), 'is_active' => true,
        ]))->assertSessionHasNoErrors();
        $this->get('/')->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;b&gt;Salmos&lt;/b&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        $devotional = Devotional::firstOrFail();
        $this->patch('/admin/devocionales/'.$devotional->id.'/estado', ['is_active' => 'invalid'])->assertSessionHasErrors('is_active');
    }

    public function test_failed_photo_deletion_keeps_the_devotional(): void
    {
        $devotional = Devotional::create($this->data(['image_path' => 'devotionals/foto.jpg']));
        Storage::shouldReceive('disk')->once()->with('public')->andReturnSelf();
        Storage::shouldReceive('delete')->once()->with($devotional->image_path)->andReturn(false);

        $this->actingAs($this->account(Role::Admin))->from('/admin/devocionales')
            ->delete('/admin/devocionales/'.$devotional->id)->assertSessionHasErrors('image');

        $this->assertNotSoftDeleted($devotional);
    }
}
