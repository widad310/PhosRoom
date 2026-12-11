<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\Translator;

class Salle extends Model
{
    protected $table = 'salles';
    protected $fillable = ['nom', 'capacite', 'description','localisation', 'disponible', 'statut','image'];

    protected $appends = ['description_localized'];

    public function getDescriptionLocalizedAttribute(): string
    {
        $locale = app()->getLocale();
        if ($locale === 'fr' || empty($this->description)) {
            return (string) $this->description;
        }
        // Translate from original (assumed FR) to target
        return Translator::translate((string) $this->description, $locale);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }

    // Relation many-to-many avec Equipment
    public function equipments()
    {
        return $this->belongsToMany(
            Equipment::class,    // Modèle lié
            'equipment_salle',   // Table pivot
            'salle_id',         // Clé étrangère dans la table pivot pour ce modèle
            'equipment_id'       // Clé étrangère dans la table pivot pour le modèle lié
        )->withPivot('quantité')->withTimestamps();
    }
   
}

