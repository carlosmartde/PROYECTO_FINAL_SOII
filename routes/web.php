<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirigir raíz a login o dashboard
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('home');

// Rutas de Autenticación
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    // Registro
    Route::get('/registro', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/registro', [RegisterController::class, 'register'])->name('register.submit');

    // Recuperación de contraseña
    Route::get('/olvide-contraseña', [PasswordResetController::class, 'showForgotPasswordForm'])->name('forgot-password');
    Route::post('/olvide-contraseña', [PasswordResetController::class, 'verifyEmail'])->name('verify-email');
    Route::get('/verificar-pregunta', [PasswordResetController::class, 'showSecurityQuestionForm'])->name('verify-security-question');
    Route::post('/verificar-pregunta', [PasswordResetController::class, 'verifySecurityAnswer'])->name('verify-security-answer');
    Route::get('/restablecer-contraseña', [PasswordResetController::class, 'showResetPasswordForm'])->name('reset-password-form');
    Route::post('/restablecer-contraseña', [PasswordResetController::class, 'resetPassword'])->name('reset-password');
});

// Rutas protegidas
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Contactos
    Route::get('/contactos/exportar', [ContactController::class, 'export'])->name('contactos.export');
    Route::get('/contactos/exportar-pdf', [ContactController::class, 'exportPdf'])->name('contactos.export-pdf');
    Route::get('/contactos/papelera', [ContactController::class, 'trash'])->name('contactos.trash');
    Route::resource('contactos', ContactController::class);
    Route::post('/contactos/{id}/restaurar', [ContactController::class, 'restore'])->name('contactos.restore');
    Route::delete('/contactos/{id}/eliminar-permanente', [ContactController::class, 'forceDelete'])->name('contactos.force-delete');
    Route::get('/contactos/{contacto}/descargar', [ContactController::class, 'download'])->name('contactos.download');
    Route::post('/contactos/importar', [ContactController::class, 'import'])->name('contactos.import');
    Route::get('/contactos/buscar/avanzado', [ContactController::class, 'advancedSearch'])->name('contactos.search');

    // Categorías
    Route::resource('categorias', CategoryController::class);

    // Usuarios
    Route::resource('usuarios', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    Route::get('/usuarios/perfil/configurar', [UserController::class, 'settings'])->name('usuarios.settings');
    Route::put('/usuarios/perfil/configurar', [UserController::class, 'updateSettings'])->name('usuarios.update-settings');
    Route::put('/usuarios/{usuario}/cambiar-contraseña', [UserController::class, 'changePassword'])->name('usuarios.change-password');

    // Favoritos
    Route::post('/contactos/{contacto}/favorito', [FavoriteController::class, 'toggle'])->name('favoritos.toggle');
});

