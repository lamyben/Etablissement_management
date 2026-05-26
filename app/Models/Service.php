<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'icone',
        'etablissement_id',
    ];

    public function etablissement()
    {
        return $this->belongsTo(Etablissement::class);
    }
}
