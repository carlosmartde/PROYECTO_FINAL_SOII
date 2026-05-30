<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginAttempt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    const MAX_LOGIN_ATTEMPTS = 5;
    const LOCKOUT_TIME = 900; // 15 minutos

    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|max:255',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser válido.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
        ]);

        $email = $request->email;
        $ipAddress = $request->ip();

        // Verificar si el usuario está bloqueado
        $isLocked = $this->isAccountLocked($email);
        if ($isLocked) {
            return back()->withErrors([
                'email' => 'Cuenta bloqueada temporalmente. Intente más tarde.',
            ])->withInput($request->only('email'));
        }

        $user = User::where('email', $email)->first();

        // Verificar si el usuario existe y la contraseña es correcta
        if (!$user || !Hash::check($request->password, $user->password)) {
            // Registrar intento fallido
            LoginAttempt::create([
                'user_id' => $user?->id,
                'email' => $email,
                'ip_address' => $ipAddress,
                'status' => 'failed',
                'attempted_at' => now(),
            ]);

            return back()->withErrors([
                'email' => 'Las credenciales proporcionadas son incorrectas.',
            ])->withInput($request->only('email'));
        }

        // Verificar si el usuario está activo
        if ($user->status !== 'activo') {
            return back()->withErrors([
                'email' => 'Su cuenta ha sido desactivada.',
            ])->withInput($request->only('email'));
        }

        // Registrar intento exitoso
        LoginAttempt::create([
            'user_id' => $user->id,
            'email' => $email,
            'ip_address' => $ipAddress,
            'status' => 'success',
            'attempted_at' => now(),
        ]);

        // Actualizar último login
        $user->update(['last_login' => now()]);

        // Limpiar intentos fallidos
        LoginAttempt::where('email', $email)->where('status', 'failed')->delete();

        // Autenticar usuario
        Auth::login($user, $request->filled('remember'));

        // Crear configuraciones de usuario si no existen
        if (!$user->setting) {
            $user->setting()->create([
                'theme' => 'light',
                'items_per_page' => 15,
                'language' => 'es',
                'notifications_enabled' => true,
            ]);
        }

        return redirect()->route('dashboard')->with('success', '¡Bienvenido ' . $user->name . '!');
    }

    private function isAccountLocked($email)
    {
        $failedAttempts = LoginAttempt::where('email', $email)
            ->where('status', 'failed')
            ->where('attempted_at', '>', now()->subSeconds(self::LOCKOUT_TIME))
            ->count();

        return $failedAttempts >= self::MAX_LOGIN_ATTEMPTS;
    }
}
