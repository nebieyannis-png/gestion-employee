<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employée extends Model
{
    use HasFactory;

    protected $table = 'employées';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'poste',
        'salaire'
    ];
}
