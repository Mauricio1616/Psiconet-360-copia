<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unidad extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'programa_id',
        'nombre',
        'horas',
        'contenido',
        'estado',
    ];

    public function programa()
    {
        return $this->belongsTo(Programa::class);
    }
}
