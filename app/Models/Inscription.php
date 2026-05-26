<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;
    protected $fillable=[
        'id',
        'date',
        'etudiant_id',
        'niveau_id',
        'filiere_id',

    ];
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class, 'etudiant_id');
    }
    public function niveau()
    {
        return $this->belongsTo(Niveau::class, 'niveau_id');
    }
    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }
}
 