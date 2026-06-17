<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Pasantia extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'imagenPasantia',
        'empresaPasantia',
        'cargoPasantia',
        'horarioPasantia',
        'descripcionPasantia',
        'ubicacionPasantia',
        'numeroWhatsappPasantia',
        'correoElectronicoPasantia',
        'requisitosPasantia',
        'estadoPasantia',
        'fechaPublicacion',
        'fechaExpiracion',
    ];

    protected $casts = [
        'fechaPublicacion' => 'datetime',
        'fechaExpiracion' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
