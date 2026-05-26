<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElementModule extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nom',
        'description',
        'pourcentage',
        'volume_horaire',
        'module_id',
        'niveau_id',
        'professeur_id'
    ];
    public function niveau()
    {
        return  $this->belongsTo(Niveau::class,'niveau_id');
    }
    public function module()
    {
        return  $this->belongsTo(Module::class,'module_id');
    }
    public function professeur()
    {
        return  $this->belongsTo(Professeur::class,'professeur_id');
    }
    public function notes()
    {
        return  $this->hasMany(Note::class,'element_id');
    }
}
