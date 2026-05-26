<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    use HasFactory;
    protected $fillable=[
        'id',
        'nom',
        'filiere_id',
    ];
    public function filiere()
    {
        return  $this->belongsTo(Filiere::class,'filiere_id');
    }
    public function modules()
    {
        return  $this->hasMany(Module::class,'niveau_id');
    }
    public function etudiants()
    {
        return  $this->hasMany(Etudiant::class,'niveau_id');
    }
    public function emploi()
    {
        return $this->hasOne(Emploi::class,'niveau_id');
    }
    public function examens()
    {
        return  $this->hasMany(Examen::class,'niveau_id');
    }
       public function notifications()
    {
        return  $this->hasMany(Notification::class,'niveau_id');
    }
}
