<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\AdminPanel;
// PUBLIC ESTUDIANTE - DOCENTE
use App\Livewire\Estudiante\Feed;
use App\Livewire\Estudiante\Amigos;
use App\Livewire\Estudiante\Consultas;
use App\Livewire\Estudiante\BuscarAmigos;
use App\Livewire\Estudiante\DocumentosFormales;
use App\Livewire\Estudiante\Perfil;
use App\Livewire\Estudiante\Biblioteca;
use App\Livewire\Estudiante\Herramienta;
use App\Livewire\Estudiante\Memoria;
use App\Livewire\Estudiante\Boletin;
use App\Livewire\Estudiante\Programa;
use App\Livewire\Estudiante\RevistaCientifica;
use App\Livewire\Estudiante\HashtagFeed;
use App\Livewire\Estudiante\Pasantia\Index as EstudiantePasantiaIndex;
use App\Livewire\Estudiante\BolsaTrabajo\Index as EstudianteBolsaTrabajoIndex;




// ADMIN - ADM ADMINISTRATIVOS
use App\Livewire\Adm\Consultas as AdmConsultas;
use App\Livewire\Adm\DocumentosFormales as AdmDocumentosFormales;
use App\Livewire\Adm\Estudiante as AdmEstudiante;
use App\Livewire\Adm\Roles;
use App\Livewire\Adm\Libro;
use App\Livewire\Adm\Usuario;
use App\Livewire\Adm\Permisos;
use App\Livewire\Adm\Reportes;
use App\Livewire\Adm\Memoria as AdmMemoria;
use App\Livewire\Adm\RevistaCientifica as AdmRevistaCientifica;
use App\Livewire\Adm\Boletin as AdmBoletin;
use App\Livewire\Adm\Docente as AdmDocente;
use App\Livewire\Adm\Materia as AdmMateria;
use App\Livewire\Adm\AsignacionAcademica as AdmAsignacionAcademica;
use App\Livewire\Adm\Gestion as AdmGestion;
use App\Livewire\Adm\Inscripcion as AdmInscripcion;
use App\Livewire\Adm\BackupManager;
use App\Livewire\Adm\Pasantia\Index as AdmPasantiaIndex;
use App\Livewire\Adm\BolsaTrabajo\Index as AdmBolsaTrabajoIndex;
use App\Livewire\Adm\BolsaTrabajo\Postulantes as AdmBolsaTrabajoPostulantes;


// use App\Livewire\Adm\Programa;
// use App\Livewire\Adm\Unidad;

// PUBLIC
use App\Livewire\Public\Inicio;
use App\Livewire\Public\Memoria as PublicMemoria;
use App\Livewire\Public\Boletin as PublicBoletin;
use App\Livewire\Public\RevistaCientifica as PublicRevistaCientifica;
use App\Livewire\Public\Pasantia\Show as PublicPasantiaShow;
use App\Livewire\Public\BolsaTrabajo\Show as PublicBolsaTrabajoShow;





// layouts
use App\Livewire\EstMenuLayoutMobile;


Route::get('/', Inicio::class)->name('inicio');
Route::get('/memorias', PublicMemoria::class)->name('memorias');
Route::get('/boletines', PublicBoletin::class)->name('boletines');
Route::get('/revistas-cientificas', PublicRevistaCientifica::class)->name('revistas-cientificas');
Route::get('/pasantias/{uuid}', PublicPasantiaShow::class)->name('pasantias.show');
Route::get('/bolsa-trabajo/{uuid}', PublicBolsaTrabajoShow::class)->name('bolsa.show');

// PUBLIC ESTUDIANTE - DOCENTE
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('estudiante')->name('estudiante.')->group(function () {
    Route::get('/feed', Feed::class)->name('feed');
    Route::get('/amigos', Amigos::class)->name('amigos');
    Route::get('/consultas', Consultas::class)->name('consultas');
    Route::get('/buscar-amigos', BuscarAmigos::class)->name('buscar');
    Route::get('/documentos-formales', DocumentosFormales::class)->name('documentos.formales');
    Route::get('/perfil', Perfil::class)->name('perfil');
    Route::get('/menu', EstMenuLayoutMobile::class)->name('menu');
    Route::get('/biblioteca', Biblioteca::class)->name('biblioteca');
    Route::get('/encuestas', \App\Livewire\Estudiante\Encuestas::class)->name('encuestas');
    Route::get('/herramienta', Herramienta::class)->name('herramienta');
    Route::get('/memorias', Memoria::class)->name('memorias');
    Route::get('/boletines', Boletin::class)->name('boletines');
    Route::get('/programa', Programa::class)->name('programa');
    Route::get('/programa/{materia}/seguimiento', \App\Livewire\Estudiante\FormularioSeguimiento::class)->name('programa.seguimiento');
    Route::get('/revista', RevistaCientifica::class)->name('revista');

    // Instituciones
    Route::get('/instituciones', \App\Livewire\Institucion\Index::class)->name('instituciones.index');
    Route::get('/instituciones/crear', \App\Livewire\Institucion\Create::class)->name('instituciones.create');
    Route::get('/instituciones/{slug}/editar', \App\Livewire\Institucion\Edit::class)->name('instituciones.edit');
    Route::get('/instituciones/{slug}', \App\Livewire\Institucion\Show::class)->name('instituciones.show');

    // Hashtags
    Route::get('/hashtags/{slug}', HashtagFeed::class)->name('hashtags.show');

    // Pasantias
    Route::get('/pasantias', EstudiantePasantiaIndex::class)->name('pasantias.index');
    
    // Bolsa de Trabajo
    Route::get('/bolsa-trabajo', EstudianteBolsaTrabajoIndex::class)->name('bolsa.index');
});

// ADMIN - USUARIOS ADMINISTRADOR
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'role:administrador,administrativo,editor,documentalista',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/panel', AdminPanel::class)->name('panel');
        Route::get('/estudiantes', AdmEstudiante::class)->name('estudiantes');
        Route::get('/consultas', AdmConsultas::class)->name('consultas');
        Route::get('/documentos-formales', AdmDocumentosFormales::class)->name('documentos.formales');
        Route::get('/roles', Roles::class)->name('roles');
        Route::get('/libros', Libro::class)->name('libros');
        Route::get('/usuarios', Usuario::class)->name('usuarios');
        Route::get('/encuestas', \App\Livewire\Adm\Encuestas::class)->name('encuestas');
        Route::get('/permisos', Permisos::class)->name('permisos');
        Route::get('/reportes', Reportes::class)->name('reportes');
        Route::get('/revistas-cientificas', AdmRevistaCientifica::class)->name('revistas-cientificas');
        Route::get('/memorias', AdmMemoria::class)->name('memorias');
        Route::get('/boletines', AdmBoletin::class)->name('boletines');
        Route::get('/docentes', AdmDocente::class)->name('docentes');
        Route::get('/materias', AdmMateria::class)->name('materias');
        Route::get('/asignaciones', AdmAsignacionAcademica::class)->name('asignaciones');
        Route::get('/gestiones', AdmGestion::class)->name('gestiones');
        Route::get('/inscripcion', AdmInscripcion::class)->name('inscripcion');
        Route::get('/respaldos', BackupManager::class)->name('respaldos');
        Route::get('/pasantias', AdmPasantiaIndex::class)->name('pasantias');
        Route::get('/bolsa-trabajo', AdmBolsaTrabajoIndex::class)->name('bolsa-trabajo');
        Route::get('/bolsa-trabajo/{ofertaId}/postulantes', AdmBolsaTrabajoPostulantes::class)->name('bolsa-trabajo.postulantes');

    });


// PWA offline
Route::get('/offline', function () {
    return view('offline');
});

Route::get('/phpinfo', function () {
    return response()->json([
        'php_ini_path' => php_ini_loaded_file(),
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size')
    ]);
});


Route::get('/posts/{post}', [Feed::class, 'show'])->name('posts.show');