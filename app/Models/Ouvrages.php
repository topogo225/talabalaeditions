<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ouvrages extends Model
{
    use HasFactory;
    protected $fileable = [
        'name_auteur',
        'ftechnique',
        'prixbase',
        'prixbas',
        'categorie',
        'titre',
        'resume',
        'bioauteur',
        'oeuvre_pdf',
        'couverture1',
        'couverture2',
        'an',
        'edit',
        'rfk'
    ];
}
