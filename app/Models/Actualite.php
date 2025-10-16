<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Actualite extends Model
{
    use HasFactory;
    protected $fileable =[
        'titre_actualite',
        'image_actualite',
        'actualite',
        'rfk'
     ];
}
