<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SallesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('salles')->insert([
            ['nom' => 'M1', 'capacite' => 20, 'localisation' => '1er étage', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'M2', 'capacite' => 22, 'localisation' => '1er étage', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'M3', 'capacite' => 20, 'localisation' => '1er étage', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'M4', 'capacite' => 16, 'localisation' => '1er étage', 'disponible' => 1, 'statut' => 'reserve'],
            ['nom' => 'M5', 'capacite' => 16, 'localisation' => '1er étage', 'disponible' => 1, 'statut' => 'reserve'],
            ['nom' => 'Salle de réunion', 'capacite' => 50, 'localisation' => '1er étage', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'M9', 'capacite' => 30, 'localisation' => 'RDC', 'disponible' => 1, 'statut' => 'en_maintenance'],
            ['nom' => 'Y23(Salle bureatique)', 'capacite' => 11, 'localisation' => 'RDC', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'S1', 'capacite' => 20, 'localisation' => 'RDC', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'S2', 'capacite' => 20, 'localisation' => 'RDC', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'S3', 'capacite' => 20, 'localisation' => 'RDC', 'disponible' => 1, 'statut' => 'disponible'],
            ['nom' => 'Salle de mouvement', 'capacite' => 20, 'localisation' => 'RDC', 'disponible' => 1, 'statut' => 'disponible'],
        ]);
    }
}
