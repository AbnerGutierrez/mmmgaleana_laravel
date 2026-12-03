<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateSuperAdmin extends Command
{
    protected $signature = 'church:superadmin';

    protected $description = 'Crear una cuenta verificada de superadministrador de forma interactiva';

    public function handle(): int
    {
        $name = $this->ask('Nombre');
        $email = mb_strtolower(trim($this->ask('Correo electrónico') ?? ''));
        $password = $this->secret('Contraseña (mínimo 12 caracteres, letras y números)');
        $password_confirmation = $this->secret('Confirmar contraseña');
        $validator = Validator::make(compact('name', 'email', 'password', 'password_confirmation'), [
            'name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()],
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

return self::FAILURE;
        }
        $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        $user->forceFill(['role' => Role::SuperAdmin, 'is_active' => true, 'email_verified_at' => now()])->save();
        $this->info('Superadministrador creado. Ya puedes iniciar sesión.');

        return self::SUCCESS;
    }
}
