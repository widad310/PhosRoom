<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
    protected $table = 'utilisateurs';

    protected $fillable = ['nom', 'prenom', 'email', 'mot_de_passe', 'seConnecter', 'is_admin'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    public function administrateur()
    {
        return $this->hasOne(Administrateur::class);
    }

    public function formateur()
    {
        return $this->hasOne(Formateur::class);
    }

    public function participant()
    {
        return $this->hasOne(Participant::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'destinataire_id');
    }
}


