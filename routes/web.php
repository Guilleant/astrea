<?php

use App\Http\Livewire\GenerarCertificadoDompdfComponent as LivewireGenerarCertificadoDompdfComponent;
use App\Livewire\AbogadosComponent;
use App\Livewire\GenerarCertificadoDompdfComponent;
use App\Livewire\ActividadpotsComponent;
use App\Livewire\AreasComponent;
use App\Livewire\CertsuelofirmasComponent;
use Illuminate\Support\Facades\Route;
use App\Livewire\Componentes\Publica\IndexComponent;
use App\Livewire\ConsultarsolicitudComponent;
use App\Livewire\CuadrousosComponent;
use App\Livewire\DashboardComponent;
use App\Livewire\DemandantesComponent;
use App\Livewire\DependenciasComponent;
use App\Livewire\DestinosComponent;
use App\Livewire\DocumentosComponent;
use App\Livewire\DocumentotiposolicitudsComponent;
use App\Livewire\EntidadsComponent;
use App\Livewire\EstablecimientoeventosComponent;
use App\Livewire\EstadosComponent;
use App\Livewire\FichasComponent;
use App\Livewire\FirmaautorizadasComponent;
use App\Livewire\PrediosComponent;
use App\Livewire\ProcesosComponent;
use App\Livewire\ProcesosCreateComponent;
use App\Livewire\ProcesosCreateEditComponent;
use App\Livewire\ProcesosEditComponent;
use App\Livewire\RespondersolicitudreciboComponent;
use App\Livewire\RespondersolicitudsComponent;
use App\Livewire\RespuestasolicitudrecibosComponent;
use App\Livewire\RoleComponent;
use App\Livewire\SectorsComponent;
use App\Livewire\SolicitantesComponent;
use App\Livewire\SolicitudrecibosComponent;
use App\Livewire\SolicitudrecibosPublicaComponent;
use App\Livewire\SuelosComponent;
use App\Livewire\SuelosPublicaComponent;
use App\Livewire\TrazabilidadsComponent;
use App\Livewire\UserEmpresasComponent;
use App\Livewire\ViaticosComponent;
use App\Models\UserEmpresa;
use App\Livewire\TicketsComponent;
use App\Livewire\TipoidentificacionsComponent;
use App\Livewire\TiposolicitudsComponent;
use App\Livewire\TipovalorsComponent;
use App\Livewire\TratamientosComponent;
use App\Livewire\UsersComponent;
use App\Livewire\ValorsComponent;
use App\Livewire\VerificaCertificadosusosuelosComponent;
use App\Livewire\VigenciasComponent;
use App\Models\Documentotiposolicitud;
use App\Models\Respuestasolicitudrecibo;
use App\Models\Ticket;
use App\Models\Tipovalor;
use App\Services\RespuestasolicitudreciboServices;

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

Route::group(['middleware' => ['auth', 'role:Super']], function () {});

Route::group(['middleware' => ['auth', 'role:Administrador|Super']], function () {
    Route::get('/roles', RoleComponent::class)->name('roles');
    Route::get('/users', UsersComponent::class)->name('users');
    Route::get('/tipovalores', TipovalorsComponent::class)->name('tipovalores');
    Route::get('/valores', ValorsComponent::class)->name('valores');
    Route::get('/estados', EstadosComponent::class)->name('estados');
    Route::get('/entidades', EntidadsComponent::class)->name('entidades');
    Route::get('/dependencias', DependenciasComponent::class)->name('dependencias');
});

Route::group(
    ['middleware' => ['auth', 'role:Administrador|Super|Juridica|Dependencia']],
    function () {
        Route::get('/abogados', AbogadosComponent::class)->name('abogados');
        Route::get('/demandantes', DemandantesComponent::class)->name('demandantes');
        Route::get('/procesos', ProcesosComponent::class)->name('procesos');
        Route::get('/procesosc', ProcesosCreateComponent::class)->name('procesosc');
    }
);

Route::group(
    ['middleware' => ['auth', 'role:Administrador|Super|Juridica|Dependencia|Abogado']],
    function () {
        Route::get('/procesosc', ProcesosCreateComponent::class)->name('procesosc');
    }
);

// Route::get('/procesose', ProcesosEditComponent::class)->name('procesose');

// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
