<?php

use App\Livewire\DocumentoComponent;
use App\Livewire\ServiciosComponent;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

use Livewire\Volt\Volt;

Volt::route('/', 'users.index');

Route::get('servicios', ServiciosComponent::class)->name('servicios');

Route::get('documentos', DocumentoComponent::class)->name('documentos');
