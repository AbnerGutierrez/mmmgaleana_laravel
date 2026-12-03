<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Enums\Role;
use App\Models\LandingSection;
use App\Models\Pastor;
use App\Models\ServiceSchedule;
use App\Models\User;

class SecurityRegressionTest extends ChurchTestCase
{
    public function test_article_metadata_is_escaped(): void
    {
        $post = $this->article($this->account(Role::Admin), ['status' => PostStatus::Published, 'published_at' => now(), 'title' => '</title><script>alert(1)</script>', 'excerpt' => '"><script>alert(2)</script>']);
        $this->get('/blogs/'.$post->slug)->assertOk()->assertDontSee('<script>alert(1)</script>', false)->assertDontSee('<script>alert(2)</script>', false)->assertSee('&lt;script&gt;', false);
    }

    public function test_invalid_input_types_do_not_cause_server_errors(): void
    {
        $this->post('/register', ['email' => ['invalid']])->assertSessionHasErrors('email');
        $this->actingAs($this->account())->patch('/cuenta/perfil', ['name' => 'Nombre', 'email' => ['invalid']])->assertSessionHasErrors('email');
    }

    public function test_invalid_verification_signature_is_rejected(): void
    {
        $user = $this->account(verified: false);
        $this->actingAs($user)->get('/email/verify/'.$user->id.'/'.sha1($user->email))->assertForbidden();
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_seeding_preserves_edited_content_and_creates_no_accounts(): void
    {
        Pastor::first()->update(['name' => 'Nombre actualizado']);
        ServiceSchedule::first()->update(['starts_at' => '16:00:00']);
        LandingSection::first()->update(['title' => 'Título actualizado']);
        $this->seed();
        $this->assertSame(1, Pastor::count());
        $this->assertSame(5, ServiceSchedule::count());
        $this->assertSame('Nombre actualizado', Pastor::first()->name);
        $this->assertSame('16:00:00', ServiceSchedule::first()->starts_at);
        $this->assertSame('Título actualizado', LandingSection::first()->title);
        $this->assertSame(0, User::count());
    }

    public function test_create_superadmin_command_requires_confirmation_and_unique_email(): void
    {
        $this->artisan('church:superadmin')->expectsQuestion('Nombre', 'Responsable')->expectsQuestion('Correo electrónico', 'root@example.com')->expectsQuestion('Contraseña (mínimo 12 caracteres, letras y números)', 'UnaClaveSegura123')->expectsQuestion('Confirmar contraseña', 'UnaClaveSegura123')->assertSuccessful();
        $user = User::where('email', 'root@example.com')->firstOrFail();
        $this->assertTrue($user->isSuperAdmin());
        $this->assertTrue($user->hasVerifiedEmail());
        $this->artisan('church:superadmin')->expectsQuestion('Nombre', 'Duplicado')->expectsQuestion('Correo electrónico', 'root@example.com')->expectsQuestion('Contraseña (mínimo 12 caracteres, letras y números)', 'OtraClaveSegura123')->expectsQuestion('Confirmar contraseña', 'OtraClaveSegura123')->assertFailed();
    }
}
