<?php

use App\Livewire\CaracteristicasComponent;
use App\Livewire\PreferenciasComponent;
use App\Livewire\CategoriaComponent;
use App\Livewire\InmueblesComponent;
use App\Livewire\ContratosComponent;
use App\Livewire\GrupoComponent;
use App\Livewire\ServiciosComponent;
use App\Livewire\TipoValoracionsComponent;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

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