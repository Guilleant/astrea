<?php

use App\Livewire\CaracteristicasComponent;
use App\Livewire\DocumentoComponent;
use App\Livewire\PreferenciasComponent;
use App\Livewire\ServiciosComponent;
use App\Livewire\TypoValoracionsComponent;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use Livewire\Volt\Volt;

Volt::route('/', 'users.index');

Route::get('servicios', ServiciosComponent::class)->name('servicios');


Route::get('preferencias', PreferenciasComponent::class)->name('preferencias');
Route::get('typovaloraciones', TypoValoracionsComponent::class)->name('typovaloraciones');
Route::get('caracteristicas', CaracteristicasComponent::class)->name('caracteristicas');
