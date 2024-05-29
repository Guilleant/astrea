<?php

use App\Livewire\Auth\LoginComponent;
use App\Livewire\CaracteristicasComponent;
use App\Livewire\PreferenciasComponent;
use App\Livewire\CategoriaComponent;
use App\Livewire\Componentes\Publica\CarruselComponent;
use App\Livewire\Componentes\Publica\CiudadComponent;
use App\Livewire\Componentes\Publica\ComunidadComponent;
use App\Livewire\Componentes\Publica\HabitacionComponent;
use App\Livewire\GrupoComponent;
use App\Livewire\ServiciosComponent;
use App\Livewire\TipoValoracionsComponent;
use App\Livewire\Componentes\Publica\IndexComponent;
use App\Livewire\Componentes\Publica\NosotrosComponent;
use App\Livewire\Componentes\Publica\ServicioComponent;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use Livewire\Volt\Volt;

// Users will be redirected to this route if not logged in
// Volt::route('/login', 'login')->name('login');

Route::get('login', function () {
    return view('auth.login');
})->name('login');

Route::get('register', function () {
    return view('auth.register');
})->name('register');

// Define the logout
Route::get('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
});

Volt::route('/', 'users.index');

Route::get('inicio', IndexComponent::class)->name('inicio');
Route::get('nosotros', NosotrosComponent::class)->name('nosotros');
Route::get('comunidad', ComunidadComponent::class)->name('comunidad');
Route::get('ciudad/{id}', CiudadComponent::class)->name('ciudad');
Route::get('servicio/{id}', ServicioComponent::class)->name('servicio');
Route::get('habitacion/{id}', HabitacionComponent::class)->name('habitacion');

Route::get('servicios', ServiciosComponent::class)->name('servicios');


Route::get('preferencias', PreferenciasComponent::class)->name('preferencias');
Route::get('tipovaloraciones', TipoValoracionsComponent::class)->name('tipovaloraciones');
Route::get('caracteristicas', CaracteristicasComponent::class)->name('caracteristicas');
Route::get('grupos', GrupoComponent::class)->name('grupos');
Route::get('categorias', CategoriaComponent::class)->name('categorias');
