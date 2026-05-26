<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupeEtudiant extends Model
{
    use HasFactory;
    protected $fillable = [
        'etudiant_id',
        'groupe_id',
    ];
}
