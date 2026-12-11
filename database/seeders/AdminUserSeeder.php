<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Créer un utilisateur admin s'il n'existe pas
        if (!Utilisateur::where('email', 'admin@phosroom.com')->exists()) {
            Utilisateur::create([
                'nom' => 'Admin',
                'prenom' => 'PhosRoom',
                'email' => 'admin@phosroom.com',
                'mot_de_passe' => Hash::make('admin123'),
                'is_admin' => 1,
                'seConnecter' => 0,
            ]);
        }

        // Mettre à jour un utilisateur existant en admin si nécessaire
        $existingUser = Utilisateur::where('email', 'widadlaassibi19@gmail.com')->first();
        if ($existingUser && !$existingUser->is_admin) {
            $existingUser->update(['is_admin' => 1]);
        }
    }
} 