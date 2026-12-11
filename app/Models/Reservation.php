<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservation';
    protected $fillable = [
        'utilisateur_id', 'nom', 'salle_id', 'date_demande', 'motif',
        'duree_type', 'duree', 'pause_dejeuner', 'pause_the', 'statut', 'equipements', 'demi_journee_choix', 'nbr_participants',
    ];
    
    public function utilisateur()
    {
        return $this->belongsTo(\App\Models\Utilisateur::class, 'utilisateur_id');
    }

    public function salle()
    {
        return $this->belongsTo(\App\Models\Salle::class, 'salle_id');
    }

    // Relation many-to-many avec Equipment
    public function equipments()
    {
        return $this->belongsToMany(
            Equipment::class,
            'equipment_reservation',
            'reservation_id',
            'equipment_id'
        )->withPivot('quantité')->withTimestamps();
    }
}
