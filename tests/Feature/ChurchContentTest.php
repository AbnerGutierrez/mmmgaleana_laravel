<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Mail\ContactMessage;
use App\Models\ChurchProfile;
use App\Models\LandingSection;
use App\Models\Pastor;
use App\Models\ServiceSchedule;
use Illuminate\Support\Facades\Mail;

class ChurchContentTest extends ChurchTestCase
{
    public function test_public_pages_and_seed_idempotency(): void
    {
        $this->seed();
        $this->assertSame(1, ChurchProfile::count());
        $this->assertSame(5, LandingSection::count());
        $this->assertSame(1, Pastor::count());
        $this->assertSame(5, ServiceSchedule::count());
        $this->get('/')->assertOk()->assertSee('Nuestros pastores');
        $this->get('/blogs')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /superadmin');
    }

    public function test_superadmin_updates_content_and_it_appears_publicly(): void
    {
        $this->actingAs($this->account(Role::SuperAdmin));
        foreach (['iglesia', 'secciones', 'pastores', 'horarios'] as $kind) {
            $this->get('/superadmin/'.$kind)->assertOk();
        }
        $this->get('/superadmin/iglesia/1/editar')->assertOk();
        $profile = ChurchProfile::first()->only(['name', 'introduction', 'motto', 'address', 'phone', 'email', 'maps_url', 'facebook_url', 'instagram_url']);
        $profile['address'] = 'Dirección actualizada de prueba';
        $this->put('/superadmin/iglesia/1', $profile)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Dirección actualizada de prueba');
        $section = LandingSection::first();
        $this->get('/superadmin/secciones/'.$section->id.'/editar')->assertOk();
        $this->put('/superadmin/secciones/'.$section->id, ['title' => 'Nuestra historia renovada', 'body' => 'Contenido institucional actualizado.', 'sort_order' => 0])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Nuestra historia renovada');
        $this->get('/superadmin/pastores/crear')->assertOk();
        $this->post('/superadmin/pastores', ['name' => 'Nombre de prueba', 'description' => 'Descripción de prueba.', 'sort_order' => 1, 'is_visible' => 1])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Nombre de prueba');
        $pastor = Pastor::where('name', 'Nombre de prueba')->firstOrFail();
        $this->delete('/superadmin/pastores/'.$pastor->id)->assertRedirect();
        $this->get('/')->assertDontSee('Nombre de prueba');
    }

    public function test_schedules_and_external_links_are_validated(): void
    {
        $this->actingAs($this->account(Role::SuperAdmin))->post('/superadmin/horarios', ['day' => 'No existe', 'starts_at' => '18:00', 'ends_at' => '17:00', 'description' => 'Culto', 'sort_order' => 0, 'is_visible' => 1])->assertSessionHasErrors(['day', 'ends_at']);
        $data = ChurchProfile::first()->only(['name', 'introduction', 'motto', 'address', 'phone', 'email']);
        $this->put('/superadmin/iglesia/1', $data + ['maps_url' => 'javascript:alert(1)'])->assertSessionHasErrors('maps_url');
    }

    public function test_contact_sends_mail_without_storing_messages_and_is_throttled(): void
    {
        Mail::fake();
        $data = ['name' => 'Visitante', 'email' => 'visitor@example.com', 'message' => 'Quisiera conocer los horarios de culto.'];
        $this->post('/contacto', $data)->assertRedirect();
        Mail::assertSent(ContactMessage::class, fn ($mail) => $mail->hasTo('mmmgaleana@gmail.com') && $mail->data === $data);
        $this->post('/contacto', $data);
        $this->post('/contacto', $data);
        $this->post('/contacto', $data)->assertStatus(429);
    }

    public function test_csrf_is_required_for_browser_writes(): void
    {
        $this->app['env'] = 'local';
        $this->post('/contacto', ['name' => 'Visitante'])->assertStatus(419);
    }
}
