<?php


namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <--- IMPORT IMPORTANT
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'utilisateurs'; // ta table

    protected $fillable = ['nom', 'prenom', 'email', 'mot_de_passe', 'is_admin'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    // Pour dire à Laravel que le mot de passe s'appelle mot_de_passe dans la table
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'destinataire_id');
    }
}

