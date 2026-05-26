<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'note',
        'session',
        'semestre',
        'etudiant_id',
        'niveau_id',
        'module_id',
        'element_id',
        'filiere_id',

    ];
    public function module()
    {
        return  $this->belongsTo(Module::class,'module_id');
    }
    public function elementModule()
    {
        return  $this->belongsTo(ElementModule::class,'element_id');
    }
    public function niveau()
    {
        return  $this->belongsTo(Niveau::class,'niveau_id');
    }
    public function filiere()
    {
        return $this->belongsTo(Filiere::class,'filiere_id');
    }
    public function etudiant()
    {
        return $this->belongsTo(Etudiant::class,'etudiant_id');
    }
}
