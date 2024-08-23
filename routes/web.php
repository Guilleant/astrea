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

Route::get('contratos', ContratosComponent::class)->name('contratos');

Route::get('pdf/{id}', [pdfController::class, 'contrato'])->name('pdf');
Route::get('contrato-habitacion/{id}', [GeneradorDeContratoController::class, 'vistaContrato'])->name('contrato-habitacion');
Route::get('generarContrato/{id}', [GeneradorContratohabitacion::class, 'ContratoHabitacion'])->name('generarContrato');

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

Route::get('nosotros', NosotrosComponent::class)->name('nosotros');
Route::get('comunidad', ComunidadComponent::class)->name('comunidad');
Route::get('ciudad/{id}', CiudadComponent::class)->name('ciudad');
Route::get('servicios-arrendatario', ServicioComponent::class)->name('servicio');
Route::get('habitacion/{id}', HabitacionComponent::class)->name('habitacion');
Route::get('inmueble/{id}', InmuebleComponent::class)->name('inmueble');
Route::get('ciudades', CiudadesComponent::class)->name('ciudades');
Route::get('ciudades/{ciudad}', CiudadesComponent::class)->name('habitaciones-por-ciudad');
Route::get('showplanes', PlanesComponent::class)->name('showplanes');
Route::get('ciudades/{ciudad}', CiudadesComponent::class)->name('habitaciones-por-ciudad');

Route::middleware(['auth:web', 'verified'])->get('/dashboard', DashboardComponent::class)->name('dashboard');

Route::group(['middleware' => ['auth', 'role:Administrador']], function () {
    Route::get('roles', RoleComponent::class)->name('roles');
    Route::get('users', UsersComponent::class)->name('users');
    Route::get('caracteristicas', CaracteristicasComponent::class)->name('caracteristicas');
    Route::get('servicios', ServiciosComponent::class)->name('servicios');
    Route::get('grupos', GrupoComponent::class)->name('grupos');
    Route::get('categorias', CategoriaComponent::class)->name('categorias');
    Route::get('tipovaloraciones', TipovaloracionsComponent::class)->name('tipovaloraciones');
    Route::get('tipomovilidad', TipomovilidadsComponent::class)->name('tipomovilidad');
    Route::get('planes', PlansComponent::class)->name('planes');
    Route::get('valoraciones', ValoracionsComponent::class)->name('valoraciones');
    Route::get('preferencias', PreferenciasComponent::class)->name('preferencias');
    Route::get('bancos', BancosComponent::class)->name('bancos');
    Route::get('ciudadesimagen', RegionDepartamentoMunicipiosComponent::class)->name('ciudadesimagen');
});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar']], function () {
    Route::get('inmuebles', InmueblesComponent::class)->name('inmuebles');
    Route::get('habitaciones', HabitacionesComponent::class)->name('habitaciones');
    Route::get('pautas', PautasComponent::class)->name('mispautas');
    Route::get('pautas/{planId}', PautasComponent::class)->name('pautas');
    Route::get('cuentaspropietarios', CuentapropietariosComponent::class)->name('cuentaspropietarios');
});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Pautar|Arrendatario']], function () {
    Route::get('propietario-arrendatario', PropietarioarrendatariosComponent::class)->name('propietario-arrendatario');
    Route::get('reseñas', ResenasComponent::class)->name('resenas');
    Route::get('documentos', DocumentosComponent::class)->name('documentos');
    Route::get('mis-habitaciones', MisHabitacionesComponent::class)->name('mis-habitaciones');
});

// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
