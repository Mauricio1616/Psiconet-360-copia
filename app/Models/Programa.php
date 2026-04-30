<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Programa extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'materia_id',
        'facultad',
        'carrera',
        'semestre',
        'prerrequisitos',
        'justificacion',
        'competenciaGeneral',
        'saber',
        'hacer',
        'ser',
        'compartir',
        'evaluacion',
        'archivo_pdf',
        'bibliografia',
        'estado',
    ];

    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }

    public function unidades()
    {
        return $this->hasMany(Unidad::class);
    }
}
