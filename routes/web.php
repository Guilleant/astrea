<?php

use App\Livewire\AgentesComponent;
use App\Livewire\CategoriaAgentesComponent;
use App\Livewire\CategoriasComponent;
use Illuminate\Support\Facades\Route;
use App\Livewire\Componentes\Publica\IndexComponent;
use App\Livewire\DashboardComponent;
use App\Livewire\EmpresasComponent;
use App\Livewire\EscalamientosComponent;
use App\Livewire\TrazabilidadsComponent;
use App\Livewire\UserEmpresasComponent;
use App\Livewire\ViaticosComponent;
use App\Models\UserEmpresa;
use App\Livewire\TicketsComponent;
use App\Livewire\UsersComponent;
use App\Models\Ticket;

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

// Route::middleware(['auth:web', 'verified'])->get('/dashboard', DashboardComponent::class)->name('dashboard');
Route::middleware(['auth:web', 'verified'])->get('/dashboard', DashboardComponent::class)->name('dashboard');

Route::group(['middleware' => ['auth', 'role:Super']], function () {
    Route::get('/empresas', EmpresasComponent::class)->name('empresas');
    Route::get('/categorias', CategoriasComponent::class)->name('categorias');
    Route::get('/agentes', AgentesComponent::class)->name('agentes');
    Route::get('/categoriaagentes', CategoriaAgentesComponent::class)->name('categoriaagentes');
    Route::get('/escalamientos', EscalamientosComponent::class)->name('escalamientos');
});

Route::group(['middleware' => ['auth', 'role:Administrador|Super']], function () {
    Route::get('/users', UsersComponent::class)->name('users');
    Route::get('/userempresas', UserEmpresasComponent::class)->name('userempresas');
});

Route::group(
    ['middleware' => ['auth', 'role:Administrador|Super|Usuario']],
    function () {
        Route::get('/tickets', TicketsComponent::class)->name('tickets');
    }
);

Route::group(['middleware' => ['auth', 'role:Administrador|Super|Agentes']], function () {
    Route::get('/trazabilidad', TrazabilidadsComponent::class)->name('trazabilidad');
});

Route::group(['middleware' => ['auth', 'role:Super|Agentes']], function () {
    Route::get('/viaticos', ViaticosComponent::class)->name('viaticos');
});

// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
