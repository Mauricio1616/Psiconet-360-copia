<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class BolsaTrabajo extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'imagenOferta',
        'empresaTrabajo',
        'cargoTrabajo',
        'tipoContrato',
        'salarioTrabajo',
        'horarioTrabajo',
        'descripcionTrabajo',
        'funcionesTrabajo',
        'requisitosTrabajo',
        'ubicacionTrabajo',
        'numeroWhatsappTrabajo',
        'correoElectronicoTrabajo',
        'fechaLimitePostulacion',
        'estadoTrabajo',
    ];

    protected $casts = [
        'fechaLimitePostulacion' => 'date',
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

    public function postulaciones()
    {
        return $this->hasMany(Postulacion::class, 'trabajo_id');
    }
}
