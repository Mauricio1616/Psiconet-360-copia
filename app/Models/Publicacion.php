<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publicacion extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'user_id',
        'contenidoPost',
        'imagenPost',

    ];
    //RELACION CON USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Comentarios polimórficos
    public function comentarios()
    {
        return $this->morphMany(Comentario::class, 'commentable');
    }

    // Reacciones polimórficas
    public function reacciones()
    {
        return $this->morphMany(Reaccion::class, 'reaccionable');
    }
}
