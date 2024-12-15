<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Componentes\Publica\IndexComponent;
use App\Livewire\DashboardComponent;
use App\Livewire\EmpresasComponent;
use App\Livewire\UsersComponent;

Route::get('login', function () {
    return view('auth.login');
})->name('login');

Route::get('registrar/{space?}/{type?}', function (?string $space = 'Interno', ?string $type = 'Ninguno') {
    return view('auth.register', compact('space', 'type'));
})->name('registrar');

// Define the logout
Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
});

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');
// Volt::route('/', 'users.index');

Route::get('/', IndexComponent::class)->name('inicio');

Route::middleware(['auth:web', 'verified'])->get('/dashboard', DashboardComponent::class)->name('dashboard');

Route::group(['middleware' => ['auth', 'role:Super']], function () {
    Route::get('/users', UsersComponent::class)->name('users');
    Route::get('/empresas', EmpresasComponent::class)->name('empresas');
});

Route::group(['middleware' => ['auth', 'role:Administrador']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar|Arrendatario']], function () {});


// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
