<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $table = 'equipments';  // Le nom exact de la table

    // Le nom exact de la colonne dans la base de données
    protected $fillable = ['nom', 'description', 'quantité'];

    // Relation many-to-many avec Salle
    public function salles()
    {
        return $this->belongsToMany(
            Salle::class,       // Modèle lié
            'equipment_salle',  // Table pivot
            'equipment_id',     // Clé étrangère dans la table pivot pour ce modèle
            'salle_id'          // Clé étrangère dans la table pivot pour le modèle lié
        )->withPivot('quantité')->withTimestamps();
    }

    // Relation many-to-many avec Reservation
    public function reservations()
    {
        return $this->belongsToMany(
            Reservation::class,
            'equipment_reservation',
            'equipment_id',
            'reservation_id'
        )->withPivot('quantité')->withTimestamps();
    }
}
