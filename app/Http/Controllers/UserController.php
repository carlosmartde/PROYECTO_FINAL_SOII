<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        abort_if(auth()->user()->role_id !== 1, 403);

        $users = User::with('role')->paginate(15);
        return view('usuarios.index', compact('users'));
    }

    public function edit(User $usuario)
    {
        abort_if(auth()->user()->role_id !== 1 && auth()->id() !== $usuario->id, 403);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        abort_if(auth()->user()->role_id !== 1 && auth()->id() !== $usuario->id, 403);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $usuario->id,
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:activo,inactivo',
        ];

        if (auth()->user()->role_id !== 1) {
            unset($rules['role_id']);
            unset($rules['status']);
        }

        $validated = $request->validate($rules);

        $usuario->update($validated);

        return back()->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario)
    {
        abort_if(auth()->user()->role_id !== 1, 403);
        abort_if(auth()->id() === $usuario->id, 403);

        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }

    public function settings()
    {
        $user = auth()->user();
        $roles = Role::all();
        return view('usuarios.settings', compact('user', 'roles'));
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'theme' => 'required|in:light,dark',
            'items_per_page' => 'required|integer|min:5|max:100',
            'language' => 'required|string|max:5',
            'notifications_enabled' => 'boolean',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $user->setting()->updateOrCreate([], [
            'theme' => $validated['theme'],
            'items_per_page' => $validated['items_per_page'],
            'language' => $validated['language'],
            'notifications_enabled' => $validated['notifications_enabled'] ?? false,
        ]);

        return back()->with('success', 'Configuración actualizada correctamente.');
    }

    public function changePassword(Request $request, User $usuario)
    {
        abort_if(auth()->user()->role_id !== 1 && auth()->id() !== $usuario->id, 403);

        $validated = $request->validate([
            'current_password' => auth()->user()->role_id !== 1 ? 'required' : 'nullable',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (auth()->user()->role_id !== 1) {
            abort_if(!Hash::check($validated['current_password'], $usuario->password), 403);
        }

        $usuario->update(['password' => Hash::make($validated['password'])]);

        return back()->with('success', 'Contraseña actualizada correctamente.');
    }
}
