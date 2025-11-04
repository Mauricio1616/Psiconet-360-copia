<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class VotoEncuesta extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'encuesta_id',
        'opcion_id',
        'user_id'
    ];

    // Relación con la encuesta
    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    // Relación con la opción votada
    public function opcion()
    {
        return $this->belongsTo(OpcionEncuesta::class);
    }

    // Relación con el usuario que votó
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
