<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use     Illuminate\Database\Eloquent\SoftDeletes;

class MateriaDocente extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'materia_id',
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
