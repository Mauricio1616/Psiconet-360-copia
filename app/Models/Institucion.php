<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Institucion extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'email',
        'telefono',
        'profile_photo_path',
        'portada_photo_path',
        'user_id',
    ];

    // Creador/Dueño de la institución
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Seguidores de la institución
    public function seguidores()
    {
        return $this->belongsToMany(User::class, 'institucion_user');
    }

    // Publicaciones de la institución
    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class);
    }
}
