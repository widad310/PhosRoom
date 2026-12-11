<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rapport extends Model
{
    use HasFactory;

    protected $table = 'reports'; // préciser si nécessaire

    protected $fillable = [
        'type',
        'date_generation',
        'date_debut_periode',
        'date_fin_periode',
        'nb_reservations',
        'nb_heures',
        'contenu',
        'fichier_path'
    ];
  protected static function booted()
    {
        static::creating(function ($report) {
            $report->titre = $report->type . ' du ' .
                             $report->date_debut_periode->format('Y-m-d') . ' au ' .
                             $report->date_fin_periode->format('Y-m-d');
        });
    }
    protected $casts = [
        'date_debut_periode' => 'datetime',
        'date_fin_periode' => 'datetime',
        'date_generation' => 'datetime',
    ];
    
    // Relation vers l'administrateur
    public function utilisateur()
{
    return $this->belongsTo(User::class, 'utilisateurs_id');
}

    
}
