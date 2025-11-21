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
    protected $fillable = ['user_id', 'contenidoPost', 'imagenPost', 'estadoPost', 'reportadoPost', 'descripcionReportePost', 'slug'];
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
    public function reporte()
    {
        return $this->morphMany(Reporte::class, 'reportable');
    }
}
