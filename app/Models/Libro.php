<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;


class Libro extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'user_id',
        'tituloLibro',
        'autorLibro',
        'categoriaLibro',
        'descripcionLibro',
        'portadaLibro',
        'archivoLibro',
        'estadoLibro',
        'areaLibro',
        'asignaturaLibro',
        'slug',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($libro) {
            if (empty($libro->slug)) {
                $libro->slug = \Illuminate\Support\Str::slug($libro->tituloLibro) . '-' . \Illuminate\Support\Str::random(5);
            }
        });
    }

    // relacion con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
