<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Livewire\MarkdownPreview;
use Livewire\Livewire;

class AuthorizationTest extends ChurchTestCase
{
    public function test_guests_are_sent_to_login(): void
    {
        foreach (['/cuenta', '/admin', '/superadmin', '/superadmin/usuarios'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_role_access_matrix(): void
    {
        foreach (Role::cases() as $role) {
            $user = $this->account($role);
            $this->actingAs($user)->get('/cuenta')->assertOk();
            $this->get('/cuenta/perfil')->assertOk();
            $this->get('/admin')->assertStatus($role === Role::User ? 403 : 200);
            $this->get('/admin/blogs')->assertStatus($role === Role::User ? 403 : 200);
            $this->get('/admin/blogs/create')->assertStatus($role === Role::User ? 403 : 200);
            $this->get('/superadmin')->assertStatus($role === Role::SuperAdmin ? 200 : 403);
            $this->get('/superadmin/usuarios')->assertStatus($role === Role::SuperAdmin ? 200 : 403);
            $this->get('/superadmin/iglesia')->assertStatus($role === Role::SuperAdmin ? 200 : 403);
        }
    }

    public function test_unverified_and_suspended_accounts_cannot_access_private_areas(): void
    {
        $user = $this->account(Role::SuperAdmin, false);
        $this->actingAs($user)->get('/admin')->assertRedirect('/email/verify');
        $user->forceFill(['email_verified_at' => now(), 'is_active' => false])->save();
        foreach (['/cuenta', '/admin', '/superadmin'] as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_superadmin_can_change_other_accounts_but_not_self(): void
    {
        $root = $this->account(Role::SuperAdmin);
        $target = $this->account();
        $this->actingAs($root)->patch('/superadmin/usuarios/'.$target->id, ['role' => Role::Admin->value, 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->assertSame(Role::Admin, $target->fresh()->role);
        $this->patch('/superadmin/usuarios/'.$root->id, ['role' => Role::User->value, 'is_active' => '0'])->assertForbidden();
        $this->assertTrue($root->fresh()->isSuperAdmin());
        $this->patch('/superadmin/usuarios/'.$target->id, ['role' => Role::Admin->value, 'is_active' => '0'])->assertSessionHasNoErrors();
        $this->actingAs($target->fresh())->get('/admin')->assertForbidden();
    }

    public function test_ordinary_admin_cannot_modify_users_or_church(): void
    {
        $admin = $this->account(Role::Admin);
        $target = $this->account();
        $this->actingAs($admin)->patch('/superadmin/usuarios/'.$target->id, ['role' => Role::SuperAdmin->value, 'is_active' => 1])->assertForbidden();
        $this->put('/superadmin/iglesia/1', [])->assertForbidden();
        $this->post('/admin/blogs', $this->postData())->assertRedirect();
    }

    public function test_livewire_preview_is_authorized_and_sanitized(): void
    {
        Livewire::actingAs($this->account(Role::Admin))->test(MarkdownPreview::class)->set('body', '<script>alert(1)</script> [x](javascript:alert(1))')->assertDontSee('<script>', false)->assertDontSee('href="javascript:', false);
        Livewire::actingAs($this->account())->test(MarkdownPreview::class)->assertForbidden();
        $admin = $this->account(Role::Admin);
        $component = Livewire::actingAs($admin)->test(MarkdownPreview::class);
        $admin->forceFill(['is_active' => false])->save();
        $component->set('body', 'No permitido')->assertForbidden();
    }
}
