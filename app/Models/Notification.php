<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'title',
        'description',
        'date_debut',
        'date_fin',
        'niveau_id',
    ];

    /**
     * Relation : Une notification appartient à un niveau.
     */
    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }
}

