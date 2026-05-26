<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etudiant extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'cni',
        'codeMassar',
        'dateNaissance',
        'niveau_id',
        'filiere_id',
        'user_id',
        'nomArab',
        'prenomArab',
        'villeNaissanceArb',
        'villeNaissanceFR',
        'adress',
        'telephone',
        'paysFr',
        'paysArab',
        'handicap',
        'sexe',
        'bac',
        'bac_2',
        'bac_3',
        'image_profile',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function groupes()
    {
        return $this->belongsToMany(Groupe::class,'GroupeEtudiant','etudiant_id','groupe_id');
    }
    public function niveau()
    {
        return $this->belongsTo(Niveau::class,'niveau_id');
    }
    public function filiere()
    {
        return $this->belongsTo(Filiere::class,'filiere_id');
    }
    public function notes()
    {
        return  $this->hasMany(Note::class,'etudiant_id');
    }
}