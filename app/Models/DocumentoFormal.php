<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentoFormal extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'documentoDF',
        'caratulaDF',
        'tituloDF',
        'descripcionDF',
        'estadoDF',
        'user_id',
        'is_pinned',
        'slug',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($doc) {
            if (empty($doc->slug)) {
                $doc->slug = \Illuminate\Support\Str::slug($doc->tituloDF) . '-' . \Illuminate\Support\Str::random(5);
            }
        });
    }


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
