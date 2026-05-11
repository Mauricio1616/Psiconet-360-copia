<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
// soft delete
use Illuminate\Database\Eloquent\SoftDeletes;

class Inscripcion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'materia_id',
        'estado',
        'estado_solicitud',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function materia()
    {
        return $this->belongsTo(Materia::class);
    }
}
