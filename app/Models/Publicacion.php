<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Traits\CanBeReported;

class Publicacion extends Model
{
    use CanBeReported;
    use SoftDeletes;
    use HasFactory;
    protected $table = 'publicacions';
    protected $fillable = ['user_id', 'institucion_id', 'contenidoPost', 'imagenes', 'estadoPost', 'reportadoPost', 'descripcionReportePost', 'slug', 'is_pinned'];

    protected $casts = [
        'imagenes' => 'array',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($publicacion) {
            if (empty($publicacion->slug)) {
                $publicacion->slug = Str::slug(Str::limit($publicacion->contenidoPost, 50)) . '-' . Str::random(5);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // RELACION CON INSTITUCION
    public function institucion()
    {
        return $this->belongsTo(Institucion::class);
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
    public function reporte()
    {
        return $this->morphMany(Reporte::class, 'reportable');
    }

    public function hashtags()
    {
        return $this->belongsToMany(Hashtag::class, 'hashtag_publicacion');
    }
}
