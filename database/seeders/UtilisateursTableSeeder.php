<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UtilisateursTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('utilisateurs')->insert([
            [
            'nom' => 'Admin',
            'prenom' => 'Super',
            'email' => 'admin@ocpgroup.ma',
            'mot_de_passe' => bcrypt('adminpassword'),
            'seConnecter' => 0
            ],
            [
                'nom' => 'El Amrani',
                'prenom' => 'Youssef',
                'email' => 'youssef.elamrani@ocpgroup.ma',
                'mot_de_passe' => bcrypt('password123'),
                'seConnecter' => 0,
            ],
            [
                'nom' => 'Bouhaddi',
                'prenom' => 'Fatima',
                'email' => 'fatima.bouhaddi@ocpgroup.ma',
                'mot_de_passe' => bcrypt('password123'),
                'seConnecter' => 0,
            ],
            [
                'nom' => 'Ziani',
                'prenom' => 'Mohamed',
                'email' => 'mohamed.ziani@ocpgroup.ma',
                'mot_de_passe' => bcrypt('password123'),
                'seConnecter' => 0,
            ],
            [
                'nom' => 'Khalfi',
                'prenom' => 'Salma',
                'email' => 'salma.khalfi@ocpgroup.ma',
                'mot_de_passe' => bcrypt('password123'),
                'seConnecter' => 0,
            ],
            [
                'nom' => 'Mouline',
                'prenom' => 'Rachid',
                'email' => 'rachid.mouline@ocpgroup.ma',
                'mot_de_passe' => bcrypt('password123'),
                'seConnecter' => 0,
            ],
        ]);
    }
}
