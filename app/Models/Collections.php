<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collections extends Model
{
    use HasFactory;

    protected $fileable = [
        'name_auteur',
        'ftechnique',
        'prixbase',
        'prixbas',
        'category_id',
        'titre',
        'resume',
        'bioauteur',
        'oeuvre_pdf',
        'couverture1',
        'couverture2',
        'statuts',
        'an',
        'rfk'
    ];
}
