<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transations extends Model
{
    use HasFactory;
    protected $fileable =[
        'product_id',
        'author',
        'montant',
        'status_payment',
        'moyen_payment',
        'operateur_id',
        'transation_id',
        'payment_date',
        'rfk',
     ];
}
