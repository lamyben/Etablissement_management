<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filiere extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nom',
        'type',
        'description',
        'departement_id',
        'responsable_id',
        
    ];
    // public function responsable()
    // {
    //     return $this->hasOne(Responsable::class,'responsable_id');
    // }

    
    public function responsable()
    {
        return $this->belongsTo(Responsable::class, 'responsable_id');
    }

    public function groupes()
    {
        return $this->hasMany(Groupe::class,'filiere_id');
    }
    public function niveaux()
    {
        return $this->hasMany(Niveau::class,'filiere_id');
    }
    public function departement()
    {
        return $this->belongsTo(Departement::class,'departement_id');
    }
    public function etudiants()
    {
        return $this->hasMany(Etudiant::class,'filiere_id');
    }
    public function notes()
    {
        return $this->hasMany(Note::class,'filiere_id');
    }

    public function modules()
    {
        return $this->hasMany(Module::class, 'filiere_id');
    }

}
