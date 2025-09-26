<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoFormal extends Model
{
     protected $fillable = [
        'documentoDF',
        'caratulaDF',
        'tituloDF',
        'descripcionDF',
        'estadoDF',
        'user_id',
    ];



    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
