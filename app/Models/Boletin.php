<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\SoftDeletes;

class Boletin extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'tituloBoletin',
        'descripcionBoletin',
        'autorBoletin',
        'imgBoletin',
        'enlaceBoletin',
        'pdfBoletin',
        'estadoBoletin',
        'slug',
        'staff',
    ];
}
