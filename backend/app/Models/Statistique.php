<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Statistique extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'date',
        'valeur',
    ];

    protected $casts = [
        'valeur' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    
}
