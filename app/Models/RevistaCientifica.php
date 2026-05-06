<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RevistaCientifica extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'tituloRevista',
        'descripcionRevista',
        'autorRevista',
        'imgRevista',
        'enlaceRevista',
        'pdfRevista',
        'estadoRevista',
        'staff',
    ];
}
