<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'intitule',
        'volumeHoraire',
        'description',
        'filiere_id',
        'niveau_id',
        'professeur_id',
    ];

    public function filiere()
    {
        return $this->belongsTo(Filiere::class, 'filiere_id');
    }

    public function professeur()
    {
        return  $this->belongsTo(Professeur::class,'professeur_id');
    }
    public function elementModules()
    {
        return  $this->hasMany(ElementModule::class,'module_id');
    }
    // public function niveau()
    // {
    //     return  $this->belongsTo(Niveau::class,'niveau_id');
    // }
    public function notes()
    {
        return  $this->hasMany(Note::class,'module_id');
    }
    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    
}
