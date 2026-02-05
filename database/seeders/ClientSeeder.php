<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = [
            [
                'nom' => 'Alami',
                'prenom' => 'Mohamed',
                'email' => 'mohamed.alami@email.com',
                'telephone' => '0612345678',
                'adresse' => '123 Rue Mohammed V, Casablanca',
            ],
            [
                'nom' => 'Bennani',
                'prenom' => 'Fatima',
                'email' => 'fatima.bennani@email.com',
                'telephone' => '0623456789',
                'adresse' => '45 Avenue Hassan II, Rabat',
            ],
            [
                'nom' => 'Chraibi',
                'prenom' => 'Ahmed',
                'email' => 'ahmed.chraibi@email.com',
                'telephone' => '0634567890',
                'adresse' => '78 Boulevard Zerktouni, Marrakech',
            ],
            [
                'nom' => 'Daoudi',
                'prenom' => 'Sara',
                'email' => 'sara.daoudi@email.com',
                'telephone' => '0645678901',
                'adresse' => '12 Rue Ibn Sina, Fès',
            ],
            [
                'nom' => 'El Amrani',
                'prenom' => 'Karim',
                'email' => 'karim.elamrani@email.com',
                'telephone' => '0656789012',
                'adresse' => '34 Avenue des FAR, Tanger',
            ],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}
