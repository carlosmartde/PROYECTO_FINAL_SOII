<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser válido.',
            'email.exists' => 'No existe usuario con este correo electrónico.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Usuario no encontrado.']);
        }

        // Almacenar email en sesión
        $request->session()->put('reset_email', $request->email);
        $request->session()->put('reset_user_id', $user->id);

        return redirect()->route('verify-security-question');
    }

    public function showSecurityQuestionForm()
    {
        $email = session('reset_email');
        if (!$email) {
            return redirect()->route('forgot-password');
        }

        $user = User::find(session('reset_user_id'));
        
        if (!$user || !$user->securityQuestion) {
            return back()->withErrors(['error' => 'No se encontró pregunta de seguridad.']);
        }

        return view('auth.verify-security-question', [
            'question' => $user->securityQuestion->question,
        ]);
    }

    public function verifySecurityAnswer(Request $request)
    {
        $request->validate([
            'answer' => 'required|string|min:3',
        ], [
            'answer.required' => 'La respuesta es obligatoria.',
        ]);

        $user = User::find(session('reset_user_id'));

        if (!$user || !Hash::check($request->answer, $user->security_answer_hash)) {
            return back()->withErrors(['answer' => 'La respuesta de seguridad es incorrecta.']);
        }

        session()->put('verified_for_reset', true);

        return redirect()->route('reset-password-form');
    }

    public function showResetPasswordForm()
    {
        if (!session('verified_for_reset')) {
            return redirect()->route('forgot-password');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        if (!session('verified_for_reset')) {
            return redirect()->route('forgot-password');
        }

        $request->validate([
            'password' => 'required|string|min:8|max:255|confirmed',
            'password_confirmation' => 'required',
        ], [
            'password.required' => 'La nueva contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user = User::find(session('reset_user_id'));
        $user->update(['password' => Hash::make($request->password)]);

        session()->forget(['reset_email', 'reset_user_id', 'verified_for_reset']);

        return redirect()->route('login')->with('success', 'Contraseña cambiada exitosamente. Inicie sesión con su nueva contraseña.');
    }
}
