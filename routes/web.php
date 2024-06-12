<?php

use App\Http\Controllers\pdfController;
use App\Livewire\CaracteristicasComponent;
use App\Livewire\PreferenciasComponent;
use App\Livewire\CategoriaComponent;
use App\Livewire\InmueblesComponent;
use App\Livewire\ContratosComponent;
use App\Livewire\GrupoComponent;
use App\Livewire\Pdfcomponent;
use App\Livewire\ServiciosComponent;
use App\Livewire\TipoValoracionsComponent;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade\Pdf;

use Livewire\Volt\Volt;

Volt::route('/', 'users.index');

Route::get('servicios', ServiciosComponent::class)->name('servicios');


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
