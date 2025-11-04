<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reaccion extends Model
{
    use SoftDeletes;
    protected $fillable = ['tipo', 'user_id'];

    // Polimórfica: reacción puede pertenecer a varios modelos
    public function reaccionable()
    {
        return $this->morphTo();
    }

    // Relación con el usuario que reacciona
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
