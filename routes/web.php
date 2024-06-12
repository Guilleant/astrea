<?php

use App\Http\Controllers\pdfController;
use App\Livewire\CaracteristicasComponent;
use App\Livewire\PreferenciasComponent;
use App\Livewire\CategoriaComponent;
<<<<<<< HEAD
use App\Livewire\InmueblesComponent;
use App\Livewire\ContratosComponent;
=======
use App\Livewire\Componentes\Publica\CiudadComponent;
use App\Livewire\Componentes\Publica\ComunidadComponent;
use App\Livewire\Componentes\Publica\HabitacionComponent;
>>>>>>> f6d2b0d073cd8dae63e545edc103c4f3bedd9c13
use App\Livewire\GrupoComponent;
use App\Livewire\Pdfcomponent;
use App\Livewire\ServiciosComponent;
use App\Livewire\TipoValoracionsComponent;
<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;
=======
use App\Livewire\Componentes\Publica\IndexComponent;
use App\Livewire\Componentes\Publica\NosotrosComponent;
use App\Livewire\Componentes\Publica\ServicioComponent;
use App\Livewire\DashboardComponent;
use Illuminate\Support\Facades\Route;
// use Livewire\Volt\Volt;
>>>>>>> f6d2b0d073cd8dae63e545edc103c4f3bedd9c13

// Users will be redirected to this route if not logged in
// Volt::route('/login', 'login')->name('login');

Route::get('login', function () {
    return view('auth.login');
})->name('login');

// Route::post('/login', [AuthenticatedSessionController::class, 'store']);
// Route::get('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Route::post('/custom-login', [LoginController::class, 'authenticated'])->middleware('auth');

<<<<<<< HEAD
Route::get('preferencias', PreferenciasComponent::class)->name('preferencias');
Route::get('tipovaloraciones', TipoValoracionsComponent::class)->name('tipovaloraciones');
Route::get('caracteristicas', CaracteristicasComponent::class)->name('caracteristicas');
Route::get('grupos', GrupoComponent::class)->name('grupos');
Route::get('categorias', CategoriaComponent::class)->name('categorias');
Route::get('contratos', ContratosComponent::class)->name('contratos');
Route::get('inmuebles', InmueblesComponent::class)->name('inmuebles');

/* Route::get('pdf/{data}', Pdfcomponent::class)->name('pdf'); */

/* Route::get('pdf/{id}', function(){
    $pdfController = new pdfController();
    $data = $pdfController->contrato(1);
    $pdf = Pdf::loadView('livewire.componentes.public.contrato', ['data' => $data]);
    return $pdf->stream('contrato.pdf');
})->name('pdf'); */

Route::get('pdf/{id}', [pdfController::class, 'contrato'])->name('pdf');
=======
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

// Volt::route('/', 'users.index');

Route::get('/', IndexComponent::class)->name('inicio');

Route::get('nosotros', NosotrosComponent::class)->name('nosotros');
Route::get('comunidad', ComunidadComponent::class)->name('comunidad');
Route::get('ciudad/{id}', CiudadComponent::class)->name('ciudad');
Route::get('servicio/{id}', ServicioComponent::class)->name('servicio');
Route::get('habitacion/{id}', HabitacionComponent::class)->name('habitacion');

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', DashboardComponent::class)->name('dashboard');

// Ruta para el dashboard
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');

Route::group(['middleware' => ['auth', 'role:administrador']], function () {
    Route::get('servicios', ServiciosComponent::class)->name('servicios');
    Route::get('preferencias', PreferenciasComponent::class)->name('preferencias');
    Route::get('tipovaloraciones', TipoValoracionsComponent::class)->name('tipovaloraciones');
    Route::get('caracteristicas', CaracteristicasComponent::class)->name('caracteristicas');
    Route::get('grupos', GrupoComponent::class)->name('grupos');
    Route::get('categorias', CategoriaComponent::class)->name('categorias');
});
// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
>>>>>>> f6d2b0d073cd8dae63e545edc103c4f3bedd9c13
