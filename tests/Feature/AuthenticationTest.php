<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;

class AuthenticationTest extends ChurchTestCase
{
    public function test_authentication_pages_render(): void
    {
        foreach (['/login', '/register', '/forgot-password', '/reset-password/example?email=member@example.com'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_registration_normalizes_email_and_requires_verification(): void
    {
        Notification::fake();
        $this->post('/register', ['name' => 'María', 'email' => 'MARIA@example.com', 'password' => 'UnaClaveSegura123', 'password_confirmation' => 'UnaClaveSegura123'])->assertRedirect('/cuenta');
        $user = User::where('email', 'maria@example.com')->firstOrFail();
        $this->assertSame(Role::User, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
        $this->get('/cuenta')->assertRedirect('/email/verify');
    }

    public function test_registration_rejects_privileged_fields(): void
    {
        $this->post('/register', ['name' => 'Ataque', 'email' => 'attack@example.com', 'password' => 'UnaClaveSegura123', 'password_confirmation' => 'UnaClaveSegura123', 'role' => 'superadministrador', 'is_active' => true])->assertSessionHasErrors(['role', 'is_active']);
        $this->assertDatabaseMissing('users', ['email' => 'attack@example.com']);
    }

    public function test_login_logout_and_suspension(): void
    {
        $user = $this->account();
        $this->post('/login', ['email' => strtoupper($user->email), 'password' => 'password'])->assertRedirect('/cuenta');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $user->forceFill(['is_active' => false])->save();
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_and_registration_are_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'missing@example.com', 'password' => 'wrong']);
        }
        $this->post('/login', ['email' => 'missing@example.com', 'password' => 'wrong'])->assertStatus(429);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/register', []);
        }
        $this->post('/register', [])->assertStatus(429);
    }

    public function test_verification_signed_link_and_resending(): void
    {
        Notification::fake();
        $user = $this->account(verified: false);
        $this->actingAs($user)->get('/email/verify')->assertOk();
        $this->post('/email/verification-notification')->assertRedirect();
        Notification::assertSentTo($user, VerifyEmail::class);
        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(30), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->get($url)->assertRedirect();
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->get('/cuenta')->assertOk();
    }

    public function test_password_recovery_and_reset(): void
    {
        Notification::fake();
        $user = $this->account();
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPassword::class);
        $token = Password::broker()->createToken($user);
        $this->post('/reset-password', ['email' => $user->email, 'token' => $token, 'password' => 'NuevaClaveSegura123', 'password_confirmation' => 'NuevaClaveSegura123'])->assertRedirect('/login');
        $this->assertTrue(Hash::check('NuevaClaveSegura123', $user->fresh()->password));
    }

    public function test_profile_prevents_privilege_escalation_and_reverifies_email(): void
    {
        Notification::fake();
        $user = $this->account();
        $this->actingAs($user)->patch('/cuenta/perfil', ['name' => 'Nuevo nombre', 'email' => $user->email, 'role' => Role::Admin->value])->assertSessionHasErrors('role');
        $this->assertSame(Role::User, $user->fresh()->role);
        $this->patch('/cuenta/perfil', ['name' => 'Nuevo nombre', 'email' => 'NUEVO@example.com'])->assertRedirect('/email/verify');
        $this->assertSame('nuevo@example.com', $user->fresh()->email);
        $this->assertNull($user->fresh()->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_password_change_requires_current_password(): void
    {
        $user = $this->account();
        $data = ['password' => 'UnaClaveNueva123', 'password_confirmation' => 'UnaClaveNueva123'];
        $this->actingAs($user)->put('/cuenta/password', $data + ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->put('/cuenta/password', $data + ['current_password' => 'password'])->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('UnaClaveNueva123', $user->fresh()->password));
    }
}
