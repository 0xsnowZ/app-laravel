<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Database\Seeder;

class CommandeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clients = Client::all();
        $produits = Produit::all();
        
        // Commande 1 - Brouillon
        $commande1 = Commande::create([
            'client_id' => $clients[0]->id,
            'date' => now(),
            'statut' => 'brouillon',
            'adresse_livraison' => $clients[0]->adresse,
            'notes' => 'Commande en cours de préparation',
        ]);
        
        $commande1->ajouterProduit($produits[0]->id, 1, $produits[0]->prix);
        $commande1->ajouterProduit($produits[1]->id, 2, $produits[1]->prix);
        
        // Décrémenter le stock
        $produits[0]->decrementerStock(1);
        $produits[1]->decrementerStock(2);
        
        // Commande 2 - Validée
        $commande2 = Commande::create([
            'client_id' => $clients[1]->id,
            'date' => now()->subDays(2),
            'statut' => 'validée',
            'adresse_livraison' => $clients[1]->adresse,
            'validated_at' => now()->subDays(1),
        ]);
        
        $commande2->ajouterProduit($produits[2]->id, 1, $produits[2]->prix);
        $commande2->ajouterProduit($produits[3]->id, 1, $produits[3]->prix);
        $commande2->ajouterProduit($produits[4]->id, 2, $produits[4]->prix);
        
        $produits[2]->decrementerStock(1);
        $produits[3]->decrementerStock(1);
        $produits[4]->decrementerStock(2);
        
        // Commande 3 - Livrée
        $commande3 = Commande::create([
            'client_id' => $clients[2]->id,
            'date' => now()->subDays(5),
            'statut' => 'livrée',
            'adresse_livraison' => $clients[2]->adresse,
            'validated_at' => now()->subDays(4),
            'delivered_at' => now()->subDays(2),
        ]);
        
        $commande3->ajouterProduit($produits[5]->id, 1, $produits[5]->prix);
        $commande3->ajouterProduit($produits[6]->id, 1, $produits[6]->prix);
        
        $produits[5]->decrementerStock(1);
        $produits[6]->decrementerStock(1);
        
        // Commande 4 - Annulée
        $commande4 = Commande::create([
            'client_id' => $clients[3]->id,
            'date' => now()->subDays(3),
            'statut' => 'annulée',
            'adresse_livraison' => $clients[3]->adresse,
            'cancelled_at' => now()->subDays(2),
        ]);
        
        $commande4->ajouterProduit($produits[7]->id, 1, $produits[7]->prix);
        
        // Remettre en stock car annulée
        // $produits[7]->incrementerStock(1);
        
        // Commande 5 - Brouillon avec plusieurs produits
        $commande5 = Commande::create([
            'client_id' => $clients[4]->id,
            'date' => now(),
            'statut' => 'brouillon',
            'notes' => 'Commande importante - vérifier le stock',
        ]);
        
        $commande5->ajouterProduit($produits[0]->id, 2, $produits[0]->prix);
        $commande5->ajouterProduit($produits[2]->id, 3, $produits[2]->prix);
        $commande5->ajouterProduit($produits[8]->id, 5, $produits[8]->prix);
        $commande5->ajouterProduit($produits[9]->id, 2, $produits[9]->prix);
        
        $produits[0]->decrementerStock(2);
        $produits[2]->decrementerStock(3);
        $produits[8]->decrementerStock(5);
        $produits[9]->decrementerStock(2);
    }
}
