<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Memoria extends Model
{
    use SoftDeletes;
    protected $table = 'memorias';
    protected $fillable = [
        'tituloMemoria',
        'descripcionMemoria',
        'autorMemoria',
        'imgMemoria',
        'enlaceMemoria',
        'pdfMemoria',
        'estadoMemoria',
        'slug',
        'staff',
    ];
}
