<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    protected $fillable = ['type', 'theme', 'date_debut', 'date_fin', 'heure_debut', 'heure_fin', 'statut', 'formateur_id', 'salle_id'];

    public function formateur()
    {
        return $this->belongsTo(Formateur::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }

    public function participants()
    {
        return $this->belongsToMany(Participant::class, 'evenement_participants')->withPivot('date_inscription');
    }
}

