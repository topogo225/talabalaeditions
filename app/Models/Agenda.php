<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;
    protected $fileable =[
        'titre_event',
        'date_event',
        'lieu_event',
        'visuel_event',
        'rfk'
     ];
}
