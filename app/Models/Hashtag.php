<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Hashtag extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'slug', 'contador_uso'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($hashtag) {
            $hashtag->slug = Str::slug($hashtag->nombre);
        });
    }

    public function publicacions()
    {
        return $this->belongsToMany(Publicacion::class, 'hashtag_publicacion');
    }
}
