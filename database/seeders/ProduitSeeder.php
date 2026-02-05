<?php

namespace Database\Seeders;

use App\Models\Produit;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $produits = [
            [
                'designation' => 'Ordinateur Portable Dell',
                'description' => 'Ordinateur portable Dell Latitude avec processeur Intel i5, 8GB RAM, 256GB SSD',
                'prix' => 6500.00,
                'stock' => 15,
            ],
            [
                'designation' => 'Souris sans fil Logitech',
                'description' => 'Souris ergonomique sans fil avec capteur optique haute précision',
                'prix' => 250.00,
                'stock' => 50,
            ],
            [
                'designation' => 'Clavier mécanique RGB',
                'description' => 'Clavier gaming mécanique avec rétroéclairage RGB et switches Blue',
                'prix' => 450.00,
                'stock' => 25,
            ],
            [
                'designation' => 'Écran 24" Full HD',
                'description' => 'Moniteur 24 pouces Full HD IPS avec bords ultra-fins',
                'prix' => 1200.00,
                'stock' => 10,
            ],
            [
                'designation' => 'Disque dur externe 1To',
                'description' => 'Disque dur externe portable 1To USB 3.0',
                'prix' => 550.00,
                'stock' => 30,
            ],
            [
                'designation' => 'Casque Bluetooth JBL',
                'description' => 'Casque sans fil JBL avec réduction de bruit active',
                'prix' => 800.00,
                'stock' => 20,
            ],
            [
                'designation' => 'Webcam HD 1080p',
                'description' => 'Webcam Full HD 1080p avec micro intégré pour visioconférence',
                'prix' => 350.00,
                'stock' => 40,
            ],
            [
                'designation' => 'Imprimante multifonction',
                'description' => 'Imprimante jet d\'encre multifonction avec WiFi',
                'prix' => 900.00,
                'stock' => 8,
            ],
            [
                'designation' => 'Câble HDMI 2m',
                'description' => 'Câble HDMI haute qualité 2 mètres, support 4K',
                'prix' => 75.00,
                'stock' => 100,
            ],
            [
                'designation' => 'Support écran réglable',
                'description' => 'Support d\'écran réglable en hauteur avec rotation',
                'prix' => 320.00,
                'stock' => 15,
            ],
        ];

        foreach ($produits as $produit) {
            Produit::create($produit);
        }
    }
}
