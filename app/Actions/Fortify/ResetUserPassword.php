<?php

namespace App\Actions\Fortify;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    public function reset($user, array $input): void
    {
        $data = Validator::make($input, ['password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()]])->validate();
        $user->forceFill(['password' => $data['password']])->save();
    }
}
