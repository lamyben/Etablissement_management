<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'DateFct',
        'Specialite',
        'date_quit',
        'retraite',
        'user_id',
    ];
    public function user()
    {
        return  $this->belongsTo(User::class, 'user_id');
    }
    public function modules()
    {
        return  $this->hasMany(Module::class,'professeur_id');
    }
}
