<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AdminPanel;
// estudiante
use App\Livewire\Estudiante\Feed;
use App\Livewire\Estudiante\Amigos;
use App\Livewire\Estudiante\Consultas;
use App\Livewire\Estudiante\BuscarAmigos;
use App\Livewire\Estudiante\DocumentoFormal as EstDocumentoFormal;
use App\Livewire\Estudiante\Perfil;
use App\Livewire\Estudiante\Biblioteca;
// layouts
use App\Livewire\EstMenuLayoutMobile;

//RUTAS ADMIN
use App\Livewire\Adm\ConsultasComponent as AdmConsultasComponent;
use App\Livewire\Adm\DocumentosFormalesComponent;
use App\Livewire\Adm\Libro;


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
    Route::get('/feed', Feed::class)->name('feed');
    Route::get('/amigos', Amigos::class)->name('amigos');
    Route::get('/consultas', Consultas::class)->name('consultas');
    Route::get('/buscar-amigos', BuscarAmigos::class)->name('buscar');
    Route::get('/documentos-formales', EstDocumentoFormal::class)->name('documentos.formales');
    Route::get('/perfil', Perfil::class)->name('perfil');
    Route::get('/menu', EstMenuLayoutMobile::class)->name('menu');
    Route::get('/biblioteca', Biblioteca::class)->name('biblioteca');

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
    Route::get('/libros', Libro::class)->name('libros');

});
// PWA offline

Route::get('/offline', function () {
    return view('offline');
});
