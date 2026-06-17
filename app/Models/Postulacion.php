<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Postulacion extends Model
{
    protected $table = 'postulaciones';

    protected $fillable = [
        'uuid',
        'trabajo_id',
        'estudiante_id',
        'curriculum',
        'cartaPresentacion',
        'estadoPostulacion',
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

    public function trabajo()
    {
        return $this->belongsTo(BolsaTrabajo::class, 'trabajo_id');
    }

    public function estudiante()
    {
        return $this->belongsTo(User::class, 'estudiante_id');
    }
}
