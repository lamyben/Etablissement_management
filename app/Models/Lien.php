<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lien extends Model
{
    use HasFactory;
    protected $fillable=[
        'id',
        'type',
        'path',
        'etablissement_id',
    ];
 
    public function etablissement(){
       return  $this->belongsTo(Etablissement::class,'etablissement_id');
    }

}
