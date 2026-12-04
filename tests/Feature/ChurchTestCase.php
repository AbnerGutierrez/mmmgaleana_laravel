<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class ChurchTestCase extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = config('database.default');
        if ($connection === 'sqlite' && config('database.connections.sqlite.database') !== ':memory:') {
            throw new \RuntimeException('Las pruebas SQLite solo pueden usar :memory:. Revisa la configuración en caché antes de ejecutar pruebas.');
        }
        if ($connection === 'mysql' && config('database.connections.mysql.database') !== 'mmmgaleana_test') {
            throw new \RuntimeException('Las pruebas MySQL solo pueden usar la base desechable mmmgaleana_test.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    protected function account(Role $role = Role::User, bool $verified = true): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true, 'email_verified_at' => $verified ? now() : null]);
    }

    protected function postData(array $overrides = []): array
    {
        return array_replace(['title' => 'Una fe que nos une', 'slug' => 'una-fe-que-nos-une', 'excerpt' => 'Una reflexión para nuestra comunidad.', 'body' => '## Bienvenidos\n\nCaminemos juntos en la fe.'], $overrides);
    }

    protected function article(User $author, array $overrides = []): BlogPost
    {
        $post = new BlogPost($this->postData());
        $post->forceFill(['author_id' => $author->id, 'last_editor_id' => $author->id] + $overrides)->save();

        return $post->refresh();
    }
}
