<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Responsable extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'DateFct',
        'user_id',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function departement()
    {
        return $this->belongsTo(Departement::class,'responsable_id');
    }
    
    public function filiere()
    {
        return $this->hasOne(Filiere::class, 'responsable_id');
    }

}
