<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Mail\ContactMessage;
use App\Models\ChurchProfile;
use App\Models\LandingSection;
use App\Models\Pastor;
use App\Models\ServiceSchedule;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ChurchContentTest extends ChurchTestCase
{
    public function test_home_shows_preparation_page_without_creating_church_content(): void
    {
        ChurchProfile::query()->delete();
        $this->get('/')->assertOk()->assertSee('Sitio en preparación');
        $this->assertSame(0, ChurchProfile::count());
    }

    public function test_about_cards_link_to_dedicated_pages_without_repeating_content_on_home(): void
    {
        foreach (['concilio', 'fundadores'] as $key) {
            $section = LandingSection::where('key', $key)->firstOrFail();
            $this->get('/')->assertOk()
                ->assertSee(route('public.about.show', $key))
                ->assertDontSee($section->body);
            $this->get('/nosotros/'.$key)->assertOk()->assertSee($section->title)->assertSee($section->body);
        }

        $pastor = Pastor::firstOrFail();
        $this->get('/')->assertSee(route('public.pastors'))->assertSee(route('public.blogs.index'))
            ->assertDontSee($pastor->description)->assertDontSee('id="pastores"', false);
        $this->get('/nosotros/pastores')->assertOk()->assertSee($pastor->name)->assertSee($pastor->description);
        $pastor->update(['is_visible' => false]);
        $this->get('/nosotros/pastores')->assertOk()->assertDontSee($pastor->name);
        $this->get('/nosotros/no-existe')->assertNotFound();
        $this->get('/sitemap.xml')->assertSee(route('public.pastors'))
            ->assertSee(route('public.about.show', 'concilio'))->assertSee(route('public.about.show', 'fundadores'));
    }

    public function test_superadmin_can_edit_content_on_the_dedicated_pages(): void
    {
        $this->actingAs($this->account(Role::SuperAdmin));
        foreach (['concilio', 'fundadores'] as $key) {
            $section = LandingSection::where('key', $key)->firstOrFail();
            $data = ['title' => 'Título actualizado '.$key, 'body' => 'Contenido actualizado de '.$key, 'sort_order' => 2];
            $this->put('/superadmin/secciones/'.$section->id, $data)->assertSessionHasNoErrors();
            $this->get('/nosotros/'.$key)->assertOk()->assertSee($data['title'])->assertSee($data['body']);
            $this->get('/')->assertDontSee($data['body']);
        }
    }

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
        $this->get('/nosotros/pastores')->assertSee('Nombre de prueba');
        $pastor = Pastor::where('name', 'Nombre de prueba')->firstOrFail();
        $this->delete('/superadmin/pastores/'.$pastor->id)->assertRedirect();
        $this->get('/nosotros/pastores')->assertDontSee('Nombre de prueba');
    }

    public function test_schedules_and_external_links_are_validated(): void
    {
        $this->actingAs($this->account(Role::SuperAdmin))->post('/superadmin/horarios', ['day' => 'No existe', 'starts_at' => '18:00', 'ends_at' => '17:00', 'description' => 'Culto', 'sort_order' => 0, 'is_visible' => 1])->assertSessionHasErrors(['day', 'ends_at']);
        $data = ChurchProfile::first()->only(['name', 'introduction', 'motto', 'address', 'phone', 'email']);
        $this->put('/superadmin/iglesia/1', $data + ['maps_url' => 'javascript:alert(1)'])->assertSessionHasErrors('maps_url');
    }

    public function test_motto_has_its_own_editor_and_updates_public_content(): void
    {
        Storage::fake('public');
        $section = LandingSection::where('key', 'lema')->firstOrFail();
        $this->actingAs($this->account(Role::SuperAdmin));
        $this->get('/superadmin/lema')->assertRedirect(route('superadmin.lema.edit', $section->id));
        $this->get('/superadmin/lema/'.$section->id.'/editar')->assertOk()
            ->assertSee('name="motto"', false)->assertSee(ChurchProfile::first()->motto);
        $this->get('/superadmin/iglesia/1/editar')->assertOk()->assertDontSee('name="motto"', false);
        $this->get('/superadmin/secciones')->assertOk()->assertDontSee($section->title);
        $this->get('/superadmin/secciones/'.$section->id.'/editar')->assertNotFound();
        $data = ['motto' => 'Caminamos en la fe', 'title' => 'Un nuevo lema', 'body' => 'El contenido actualizado del lema.'];
        $this->put('/superadmin/lema/'.$section->id, array_replace($data, ['motto' => '']))->assertSessionHasErrors('motto');
        $this->put('/superadmin/lema/'.$section->id, $data + [
            'image' => UploadedFile::fake()->image('lema.jpg'), 'image_alt' => 'Imagen del nuevo lema',
        ])->assertRedirect()->assertSessionHasNoErrors();
        Storage::disk('public')->assertExists($section->fresh()->image_path);
        $this->assertSame($data['motto'], ChurchProfile::first()->motto);
        $this->get('/')->assertOk()->assertSee($data['motto'])->assertSee($data['title'])->assertSee($data['body']);
        $other = LandingSection::where('key', '!=', 'lema')->firstOrFail();
        $this->put('/superadmin/lema/'.$other->id, $data)->assertNotFound();
        $this->actingAs($this->account(Role::Admin))->put('/superadmin/lema/'.$section->id, $data)->assertForbidden();
    }

    public function test_contact_sends_mail_without_storing_messages_and_is_throttled(): void
    {
        Mail::fake();
        $data = ['name' => 'Visitante', 'email' => 'visitor@example.com', 'message' => 'Quisiera conocer los horarios de culto.'];
        $this->post('/contacto', $data)->assertRedirect();
        Mail::assertSent(ContactMessage::class, fn ($mail) => $mail->hasTo('contacto@mmmgaleana.com') && $mail->data === $data);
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
