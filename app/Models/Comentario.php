<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    use SoftDeletes;
    protected $fillable = ['contenido', 'user_id', 'commentable_id', 'commentable_type'];

    // Polimórfica: comentario puede pertenecer a varios modelos
    public function commentable()
    {
        return $this->morphTo();
    }

    // Relación con el usuario que comenta
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
