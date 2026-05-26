<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departement extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'nom',
        'description',
        'responsable_id',
        'etablissement_id',

    ];
    public function responsable()
    {
        return  $this->belongsTo(Responsable::class,'responsable_id');
    }
    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }

}
