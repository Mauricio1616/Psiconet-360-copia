<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoFormal extends Model
{
    protected $fillable = [
        'documentoDF',
        'caratulaDF',
        'tituloDF',
        'descripcionDF',
        'estadoDF',
        'user_id',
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
