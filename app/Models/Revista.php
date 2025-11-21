<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Revista extends Model
{
    use SoftDeletes;
    use HasFactory;

    protected $fillable = ['tituloRevista', 'urlRevista', 'descripcionRevista', 'categoriaRevista', 'estadoRevista', 'portadaRevista'];
}
