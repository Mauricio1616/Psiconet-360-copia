<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Encuesta extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titulo',
        'descripcion',
        'estado',
        'fecha_inicio',
        'fecha_fin',
        'permite_multiple_voto',
        'es_anonima',
        'total_votos'
    ];

    protected $casts = [
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'permite_multiple_voto' => 'boolean',
        'es_anonima' => 'boolean',
    ];

    // Relación con el usuario que creó la encuesta
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con las opciones de la encuesta
    public function opciones()
    {
        return $this->hasMany(OpcionEncuesta::class)->orderBy('orden');
    }

    // Relación con los votos
    public function votos()
    {
        return $this->hasMany(VotoEncuesta::class);
    }

    // Verificar si un usuario ya votó en esta encuesta
    public function usuarioYaVoto($userId)
    {
        return $this->votos()->where('user_id', $userId)->exists();
    }

    // Obtener el porcentaje de votos de cada opción
    public function calcularPorcentajes()
    {
        $totalVotos = $this->total_votos;

        if ($totalVotos === 0) {
            return [];
        }

        return $this->opciones->map(function ($opcion) use ($totalVotos) {
            $porcentaje = ($opcion->votos / $totalVotos) * 100;
            return [
                'opcion' => $opcion,
                'porcentaje' => round($porcentaje, 1)
            ];
        });
    }

    // Verificar si la encuesta está activa
    public function estaActiva()
    {
        if ($this->estado !== 'activa') {
            return false;
        }

        $ahora = now();

        if ($this->fecha_inicio && $ahora < $this->fecha_inicio) {
            return false;
        }

        if ($this->fecha_fin && $ahora > $this->fecha_fin) {
            return false;
        }

        return true;
    }
}
