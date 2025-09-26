<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AdminPanel;
// estudiante
use App\Livewire\Estudiante\FeedComponent;
use App\Livewire\Estudiante\AmigosComponent;
use App\Livewire\Estudiante\ConsultasComponent;
use App\Livewire\Estudiante\BuscarAmigosComponent;
use App\Livewire\Estudiante\DocumentoFormalComponent as EstudianteDocumentoFormalComponent;

//RUTAS ADMIN
// ConsultasComponent
use App\Livewire\Adm\ConsultasComponent as AdmConsultasComponent;
use App\Livewire\Adm\DocumentosFormalesComponent;


//admin
use App\Livewire\Adm\EstudianteComponent;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])-> prefix('estudiante')->name('estudiante.')->group(function () {
    Route::get('/feed', FeedComponent::class)->name('feed');
    Route::get('/amigos', AmigosComponent::class)->name('amigos');
    Route::get('/consultas', ConsultasComponent::class)->name('consultas');
    Route::get('/buscar-amigos', BuscarAmigosComponent::class)->name('buscar');
    Route::get('/documentos-formales', EstudianteDocumentoFormalComponent::class)->name('documentos.formales');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'role:administrador'
])->group(function () {
    Route::get('/admin', AdminPanel::class)->name('admin.panel');
});

// admin estudiantes
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'role:administrador'
])-> prefix('admin')->name('admin.')->group(function () {
    Route::get('/estudiantes', EstudianteComponent::class)->name('estudiantes');
    Route::get('/consultas', AdmConsultasComponent::class)->name('consultas');
    Route::get('/documentos-formales', DocumentosFormalesComponent::class)->name('documentos.formales');
});
