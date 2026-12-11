<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $equipments = [
            
            [
                'nom' => 'Écran de projection',
                'description' => 'Écran rétractable pour projecteur',
                'quantité' => 8
            ],
            
            [
                'nom' => 'Microphone sans fil',
                'description' => 'Microphone sans fil pour présentations',
                'quantité' => 6
            ],
            [
                'nom' => 'Haut-parleurs',
                'description' => 'Système de son pour audio/vidéo',
                'quantité' => 4
            ],
            [
                'nom' => 'Ordinateur portable',
                'description' => 'Ordinateur portable pour présentations',
                'quantité' => 3
            ],
            [
                'nom' => 'Caméra web',
                'description' => 'Caméra pour visioconférences',
                'quantité' => 7
            ],
            [
                'nom' => 'Flipchart',
                'description' => 'Support de papier pour présentations',
                'quantité' => 10
            ],
            [
                'nom' => 'Câbles HDMI',
                'description' => 'Câbles de connexion vidéo',
                'quantité' => 15
            ],
            [
                'nom' => 'Adaptateurs VGA',
                'description' => 'Adaptateurs pour connexions vidéo',
                'quantité' => 8
            ],
            [
                'nom' => 'Climatiseur',
                'description' => 'Système de climatisation',
                'quantité' => 6
            ],
            [
                'nom' => 'Éclairage LED',
                'description' => 'Éclairage LED ajustable',
                'quantité' => 9
            ],
            [
                'nom' => 'Chaises confortables',
                'description' => 'Chaises ergonomiques pour réunions',
                'quantité' => 50
            ],
            [
                'nom' => 'Tables de réunion',
                'description' => 'Tables modulables pour réunions',
                'quantité' => 20
            ],
            [
                'nom' => 'Distributeur d\'eau',
                'description' => 'Distributeur d\'eau chaude/froide',
                'quantité' => 4
            ],
            [
                'nom' => 'Machine à café',
                'description' => 'Machine à café automatique',
                'quantité' => 3
            ],
            [
                'nom' => 'WiFi haut débit',
                'description' => 'Connexion internet haute vitesse',
                'quantité' => 1
            ],
            [
                'nom' => 'Système de vidéoconférence',
                'description' => 'Système complet pour réunions à distance',
                'quantité' => 2
            ],
            [
                'nom' => 'Tableau interactif',
                'description' => 'Écran tactile interactif',
                'quantité' => 1
            ],
            [
                'nom' => 'Système de son surround',
                'description' => 'Système audio multicanal',
                'quantité' => 2
            ]
        ];

        foreach ($equipments as $equipment) {
            Equipment::create($equipment);
        }

        $this->command->info('Équipements ajoutés avec succès !');
    }
}
