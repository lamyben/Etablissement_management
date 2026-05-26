<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Groupe extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nom',
        'groupe_id',

    ];
    public function filiere()
    {
        return  $this->belongsTo(Filiere::class,'filiere_id');
    }
    public function etudiants()
    {
        return $this->belongsToMany(Etudiant::class,'GroupeEtudiant','groupe_id','etudiant_id');
    }
}
