<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    use SoftDeletes;
       protected $fillable = [
        'userId',
        'semestreActual',
        'categoriaConsulta',
        'detalleMotivo',
        'confirmarConsulta',
        'estadoConsulta',
        'respuestaConsulta',
        'adminResponder',
        'documento_slug',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }
}
