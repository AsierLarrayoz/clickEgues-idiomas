<?php

namespace App\Modulos\Usuarios\Controllers;

use App\Http\Controllers\Controller;
use App\Modulos\Usuarios\Actions\{LoginUserAction, RegisterUserAction};
use App\Http\Requests\Auth\{RegisterRequest, LoginRequest};
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Registro de Ciudadano
     */
    public function register(RegisterRequest $request, RegisterUserAction $action): RedirectResponse
    {
        // Ejecutamos la acción con los datos ya validados
        $user = $action->execute($request->validated());

        Auth::login($user);

        $mensaje = $user->is_verified
            ? __('¡Bienvenido! Tu identidad ha sido verificada automáticamente.')
            : __('Registro completado. Deberás acudir al Ayuntamiento para verificar tu cuenta.');

        return redirect()->route('dashboard')->with('status', $mensaje);
    }

    /**
     * Login de Usuario
     */
    public function login(LoginRequest $request, LoginUserAction $action): RedirectResponse
    {
        try {
            $action->execute($request->validated(), $request->filled('remember'));

            return redirect()->intended('dashboard');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Cierre de sesión
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
