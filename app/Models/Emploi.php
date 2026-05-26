<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emploi extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'path',
        'semestre',
        'niveau_id',
    ];
    public function niveau()
    {
        return $this->belongsTo(Niveau::class,'niveau_id');
    }
}
