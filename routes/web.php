<?php

use App\Http\Controllers\pdfController;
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
use App\Livewire\TipoValoracionsComponent;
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

// Users will be redirected to this route if not logged in
// Volt::route('/login', 'login')->name('login');

Route::get('login', function () {
    return view('auth.login');
})->name('login');

// Route::post('/login', [AuthenticatedSessionController::class, 'store']);
// Route::get('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Route::post('/custom-login', [LoginController::class, 'authenticated'])->middleware('auth');

Route::get('contratos', ContratosComponent::class)->name('contratos');

Route::get('pdf/{id}', [pdfController::class, 'contrato'])->name('pdf');

Route::get('register/{space?}/{type?}', function (?string $space = 'interno', ?string $type = 'interno') {
    return view('auth.register', compact('space', 'type'));
})->name('register');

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

Route::get('nosotros', NosotrosComponent::class)->name('nosotros');
Route::get('comunidad', ComunidadComponent::class)->name('comunidad');
Route::get('ciudad/{id}', CiudadComponent::class)->name('ciudad');
Route::get('servicios-arrendatario', ServicioComponent::class)->name('servicio');
Route::get('habitacion/{id}', HabitacionComponent::class)->name('habitacion');
Route::get('inmueble/{id}', InmuebleComponent::class)->name('inmueble');
Route::get('ciudades', CiudadesComponent::class)->name('ciudades');
Route::get('ciudades/{ciudad}', CiudadesComponent::class)->name('habitaciones-por-ciudad');
Route::get('showplanes', PlanesComponent::class)->name('showplanes');
Route::get('ciudades', CiudadesComponent::class)->name('ciudades');
Route::get('ciudades/{ciudad}', CiudadesComponent::class)->name('habitaciones-por-ciudad');
Route::get('habitaciones', HabitacionesComponent::class)->name('habitaciones');

Route::middleware(['auth:web', 'verified'])->get('/dashboard', DashboardComponent::class)->name('dashboard');

// Ruta para el dashboard
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');

Route::group(['middleware' => ['auth', 'role:Administrador']], function () {
    Route::get('roles', RoleComponent::class)->name('roles');
    Route::get('users', UsersComponent::class)->name('users');
    Route::get('caracteristicas', CaracteristicasComponent::class)->name('caracteristicas');
    Route::get('servicios', ServiciosComponent::class)->name('servicios');
    Route::get('grupos', GrupoComponent::class)->name('grupos');
    Route::get('categorias', CategoriaComponent::class)->name('categorias');
    Route::get('tipovaloraciones', TipoValoracionsComponent::class)->name('tipovaloraciones');
    Route::get('tipomovilidad', TipomovilidadsComponent::class)->name('tipomovilidad');
    Route::get('planes', PlansComponent::class)->name('planes');
    Route::get('valoraciones', ValoracionsComponent::class)->name('valoraciones');
    Route::get('preferencias', PreferenciasComponent::class)->name('preferencias');
});

Route::group(['middleware' => ['auth', 'role:Administrador|Arrendatario']], function () {
    Route::get('pautas/{planId}', PautasComponent::class)->name('pautas');
});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar']], function () {
    Route::get('inmuebles', InmueblesComponent::class)->name('inmuebles');
});

// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
