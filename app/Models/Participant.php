<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = ['service', 'utilisateur_id'];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class);
    }

    public function evenements()
    {
        return $this->belongsToMany(Evenement::class, 'evenement_participants')->withPivot('date_inscription');
    }
}

