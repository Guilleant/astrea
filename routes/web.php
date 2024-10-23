<?php

use App\Http\Controllers\GeneradorDeContratoController;
use App\Http\Controllers\pdfController;
use App\Livewire\BancosComponent;
use App\Livewire\CaracteristicasComponent;
use App\Livewire\PreferenciasComponent;
use App\Livewire\CategoriaComponent;
use App\Livewire\Componentes\Publica\CiudadesComponent;
use App\Livewire\InmueblesComponent;
use App\Livewire\ContratosComponent;
use App\Livewire\Componentes\Publica\CiudadComponent;
use App\Livewire\Componentes\Publica\ComunidadComponent;
use App\Livewire\Componentes\Publica\HabitacionComponent;
use App\Livewire\GrupoComponent;
use App\Livewire\ServiciosComponent;
use App\Livewire\TipovaloracionsComponent;
use Illuminate\Support\Facades\Route;
use App\Livewire\Componentes\Publica\IndexComponent;
use App\Livewire\Componentes\Publica\NosotrosComponent;
use App\Livewire\Componentes\Publica\PlanesComponent;
use App\Livewire\Componentes\Publica\ServicioComponent;
use App\Livewire\DashboardComponent;
use App\Livewire\PlansComponent;
use App\Livewire\RoleComponent;
use App\Livewire\TipomovilidadsComponent;
use App\Livewire\UsersComponent;
use App\Livewire\ValoracionsComponent;
use App\Livewire\HabitacionesComponent;
use App\Livewire\PautasComponent;
use App\Livewire\Componentes\Publica\InmuebleComponent;
use App\Livewire\Componentes\Publica\MisHabitacionesComponent;
use App\Livewire\CuentapropietariosComponent;
use App\Livewire\DocumentosComponent;
use App\Livewire\GeneradorContratohabitacion;
use App\Livewire\PropietarioarrendatariosComponent;
use App\Livewire\RegionDepartamentoMunicipiosComponent;
use App\Livewire\ResenasComponent;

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

Route::group(['middleware' => ['auth', 'role:Administrador']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar|Arrendatario']], function () {});

// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
