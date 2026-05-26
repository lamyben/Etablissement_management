<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Etablissement extends Model
{
    use HasFactory;
    protected $fillable = [

        'id',
        'nom',
        'description',
        'dateFondation',
        'adress',
        'e-mail',
        'logo_navbar',
        'logo_Dashboard',
        'image_Accueil',
        'doyen',
        'doyen_profile',
        'mot_doyen',
        'mission',
        'telephoneFixe1',
        'telephoneFixe2',
        'instagram_page',
        'X_page',
        'facebook_page',
        'site_web',
        'nbr_EtudiantsGradués',
    ];

    public function liens(){
        $this->hasMany(Lien::class,'etablissement_id');
    }
    public function annonces(){
        $this->hasMany(Annonce::class,'etablissement_id');
    }
    public function clubs(){
        $this->hasMany(Club::class,'etablissement_id');
    }
    public function partenairs(){
        $this->hasMany(Partenair::class,'etablissement_id');
    }
    public function users(){
        $this->hasMany(User::class);
    }
    public function values()
    {
        return $this->hasMany(Value::class,'etablissement_id');
    }
    public function services()
    {
        return $this->hasMany(Service::class,'etablissement_id');
    }
    public function departements()
    {
        return $this->hasMany(Departement::class);
    }



    
}