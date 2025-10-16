<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Edite extends Model
{
    use HasFactory;
    protected $fileable = [
        'name_editeur',
        'prenoms_editeur',
        'pseudonyme',
        'email',
        'phone',
        'titre_ouvrage',
        'nature',
        'manuscrit',
        'resume',
        'presentation',
    ];
}
