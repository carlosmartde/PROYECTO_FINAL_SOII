<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register', [
            'questions' => \App\Models\SecurityQuestion::where('is_active', true)->get(),
        ]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:255|confirmed',
            'password_confirmation' => 'required',
            'security_question_id' => 'required|exists:security_questions,id',
            'security_answer' => 'required|string|min:3|max:255',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El correo electrónico debe ser válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'security_question_id.required' => 'Debe seleccionar una pregunta de seguridad.',
            'security_answer.required' => 'La respuesta de seguridad es obligatoria.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => 2, // Usuario estándar
            'security_question_id' => $request->security_question_id,
            'security_answer_hash' => Hash::make($request->security_answer),
            'status' => 'activo',
        ]);

        // Crear configuraciones por defecto
        $user->setting()->create([
            'theme' => 'light',
            'items_per_page' => 15,
            'language' => 'es',
            'notifications_enabled' => true,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', '¡Registrado exitosamente!');
    }
}
