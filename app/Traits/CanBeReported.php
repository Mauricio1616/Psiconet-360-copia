<?php

namespace App\Traits;

use App\Models\Reporte;

trait CanBeReported
{
    public function reports()
    {
        return $this->morphMany(Reporte::class, 'reportable');
    }

    public function report($user, $motivo = null)
    {
        if ($this->reports()->where('user_id', $user->id)->exists()) {
            return false;
        }

        $this->reports()->create([
            'user_id' => $user->id,
            'motivo' => $motivo
        ]);

        $this->increment('reports_count');

        return true;
    }

    public function isReportedBy($user)
    {
        return $this->reports()->where('user_id', $user->id)->exists();
    }
}
