<?php

use App\Livewire\ServiciosComponent;

use Illuminate\Support\Facades\Route;

use Livewire\Volt\Volt;

Volt::route('/', 'users.index');

Route::get('servicios', ServiciosComponent::class)->name('servicios');
