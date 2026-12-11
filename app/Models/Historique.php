<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    protected $table = 'historiques'; // Spécifie le nom de la table
    
    protected $fillable = [
        'description',
        'icon',
    ];

    // Relation avec utilisateur (si nécessaire)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}