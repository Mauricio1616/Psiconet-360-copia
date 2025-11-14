<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Publicacion extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'user_id',
        'contenidoPost',
        'imagenPost',
        'estadoPost',
        'reportadoPost',
        'descripcionReportePost',
        'slug',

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

    // // slug
    // protected static function booted()
    // {
    //     static::creating(function ($publicacion) {
    //         $publicacion->slug = static::generateUniqueSlug($publicacion->contenidoPost);
    //     });

    //     static::updating(function ($publicacion) {
    //         if ($publicacion->isDirty('contenidoPost')) {
    //             $publicacion->slug = static::generateUniqueSlug($publicacion->contenidoPost);
    //         }
    //     });
    // }

    // protected static function generateUniqueSlug($texto)
    // {
    //     $base = Str::slug(Str::limit($texto, 50, '')); // Limita largo del slug
    //     $slug = $base;
    //     $i = 1;

    //     while (static::where('slug', $slug)->exists()) {
    //         $slug = $base . '-' . $i++;
    //     }

    //     return $slug;
    // }

    // // 👇 Esto hace que Laravel use el slug en lugar del id en las rutas
    // public function getRouteKeyName()
    // {
    //     return 'slug';
    // }
}
