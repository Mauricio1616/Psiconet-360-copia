<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Herramienta extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nombreHerramienta',
        'descripcion',
        'enlace',
        'estado',
        'slug',
        'portada',
        'autor',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($herramienta) {
            if (empty($herramienta->slug)) {
                $herramienta->slug = Str::slug($herramienta->nombreHerramienta) . '-' . Str::random(5);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
