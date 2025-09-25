<?php

use App\Http\Livewire\GenerarCertificadoDompdfComponent as LivewireGenerarCertificadoDompdfComponent;
use App\Livewire\GenerarCertificadoDompdfComponent;
use App\Livewire\ActividadpotsComponent;
use App\Livewire\AreasComponent;
use App\Livewire\CertsuelofirmasComponent;
use Illuminate\Support\Facades\Route;
use App\Livewire\Componentes\Publica\IndexComponent;
use App\Livewire\ConsultarsolicitudComponent;
use App\Livewire\CuadrousosComponent;
use App\Livewire\DashboardComponent;
use App\Livewire\DestinosComponent;
use App\Livewire\DocumentosComponent;
use App\Livewire\DocumentotiposolicitudsComponent;
use App\Livewire\EstablecimientoeventosComponent;
use App\Livewire\FichasComponent;
use App\Livewire\FirmaautorizadasComponent;
use App\Livewire\PrediosComponent;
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
use App\Livewire\TratamientosComponent;
use App\Livewire\UsersComponent;
use App\Livewire\VerificaCertificadosusosuelosComponent;
use App\Livewire\VigenciasComponent;
use App\Models\Documentotiposolicitud;
use App\Models\Respuestasolicitudrecibo;
use App\Models\Ticket;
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

Route::group(['middleware' => ['auth', 'role:Super']], function () {
    // Route::get('/empresas', EmpresasComponent::class)->name('empresas');
    // Route::get('/categorias', CategoriasComponent::class)->name('categorias');
    // Route::get('/agentes', AgentesComponent::class)->name('agentes');
    // Route::get('/categoriaagentes', CategoriaAgentesComponent::class)->name('categoriaagentes');
    // Route::get('/escalamientos', EscalamientosComponent::class)->name('escalamientos');
});

Route::group(['middleware' => ['auth', 'role:Administrador|Super']], function () {
    Route::get('/roles', RoleComponent::class)->name('roles');
    Route::get('/users', UsersComponent::class)->name('users');
    Route::get('/actividadpots', ActividadpotsComponent::class)->name('actividadpots');
    Route::get('/tipoidentificacions', TipoidentificacionsComponent::class)->name('tipoidentificacions');
    Route::get('/firmaautorizadas', FirmaautorizadasComponent::class)->name('firmaautorizadas');
    Route::get('/certsfirmas', CertsuelofirmasComponent::class)->name('certsfirmas');
    Route::get('/vigencias', VigenciasComponent::class)->name('vigencias');
    Route::get('/fichas', FichasComponent::class)->name('fichas');
    Route::get('/tratamientos', TratamientosComponent::class)->name('tratamientos');
    Route::get('/areas', AreasComponent::class)->name('areas');
    Route::get('/cuadrousos', CuadrousosComponent::class)->name('cuadrousos');
    Route::get('/destinos', DestinosComponent::class)->name('destinos');
    Route::get('/predios', PrediosComponent::class)->name('predios');
    Route::get('/documentos', DocumentosComponent::class)->name('documentos');
    Route::get('/documentostiposol', DocumentotiposolicitudsComponent::class)->name('documentostiposol');
    Route::get('/tiposolicituds', TiposolicitudsComponent::class)->name('tiposolicituds');
    Route::get('/establecimientos', EstablecimientoeventosComponent::class)->name('establecimientos');
    Route::get('/solicitantes', SolicitantesComponent::class)->name('solicitantes');
    Route::get('/sectors', SectorsComponent::class)->name('sectors');
    Route::get('/generarcertusosuelos', GenerarCertificadoDompdfComponent::class)->name('generarcertusosuelo');
});

Route::group(
    ['middleware' => ['auth', 'role:ProyectaSuelo|RevisaSuelo|ApruebaSuelo']],
    function () {
        Route::get('/recibos', SolicitudrecibosComponent::class)->name('recibos');
        Route::get('/suelos', SuelosComponent::class)->name('suelos');
        Route::get('/respondersuelos/{idsuelo}', RespondersolicitudsComponent::class)->name('respondersuelos');
        Route::get('/respondersolicitudrecibos/{idrecibo}', RespuestasolicitudrecibosComponent::class)->name('respondersolicitudrecibos');
    }
);

Route::get('/suelospub', SuelosPublicaComponent::class)->name('suelospub');
Route::get('/verificar-certificado/{idcert}', VerificaCertificadosusosuelosComponent::class)->name('verificar-certificado');
Route::get('/consultarsolicitudsuelos', ConsultarsolicitudComponent::class)->name('consultarsolicitudsuelos');

Route::get('/solicitudrecibos', SolicitudrecibosPublicaComponent::class)->name('solicitudrecibos');

Route::group(
    ['middleware' => ['auth', 'role:Administrador|Super|Usuario']],
    function () {
        // Route::get('/tickets', TicketsComponent::class)->name('tickets');
    }
);

Route::group(['middleware' => ['auth', 'role:Administrador|Super|Agentes']], function () {
    // Route::get('/trazabilidad', TrazabilidadsComponent::class)->name('trazabilidad');
});

Route::group(['middleware' => ['auth', 'role:Super|Agentes']], function () {
    // Route::get('/viaticos', ViaticosComponent::class)->name('viaticos');
});

// Asegúrate de que esta línea esté al final para evitar conflictos
// require __DIR__ . '/auth.php';
