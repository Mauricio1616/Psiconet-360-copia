<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoAcademico extends Model
{
    protected $fillable = [
        'user_id',
        'materia_id',
        'gestion_id',
        'respuestas',
        'tiene_alerta'
    ];

    protected $casts = [
        'respuestas' => 'array',
        'tiene_alerta' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }

    public function gestion()
    {
        return $this->belongsTo(Gestion::class);
    }
}
