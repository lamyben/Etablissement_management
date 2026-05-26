<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examen extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'path',
        'semestre',
        'session',
        'date_debut',
        'date_fin',
        'etat',
        'niveau_id',


    ];

    public function niveau()
{
    return $this->belongsTo(Niveau::class);
}
}
  