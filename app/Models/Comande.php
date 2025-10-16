<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comande extends Model
{
    use HasFactory;
    protected $fileable = [
        'product_id',
        'couverture1',
        'titre',
        'prix',
        'user_email',
        'statut_commande',
        'total',
        'quantity',
        'rfk',
    ];
}
