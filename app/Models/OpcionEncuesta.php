<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpcionEncuesta extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'encuesta_id',
        'opcion',
        'votos',
        'orden'
    ];

    // Relación con la encuesta
    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    // Relación con los votos de esta opción
    public function votosDetalle()
    {
        return $this->hasMany(VotoEncuesta::class, 'opcion_id');
    }

    // Calcular porcentaje de votos
    public function calcularPorcentaje($totalVotos)
    {
        if ($totalVotos === 0) {
            return 0;
        }

        return round(($this->votos / $totalVotos) * 100, 1);
    }
}
