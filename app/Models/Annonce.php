<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'titre',
        'description',
        'imageAnnonce',
        'published',
        'finished',
        'etablissement_id',
    ];
    public function etablissement(){
        return  $this->belongsTo(Etablissement::class,'etablissement_id');
     }
}
