<?php

namespace App\Modulos\Usuarios\Actions;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginUserAction
{
    /**
     * @throws ValidationException
     */
    public function execute(array $credentials, bool $remember = false): bool
    {
        if (!Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // Regenerar sesión para prevenir ataques de "Session Fixation"
        request()->session()->regenerate();

        return true;
    }
}
