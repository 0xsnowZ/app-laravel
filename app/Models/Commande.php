<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Commande extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'date',
        'statut',
        'total_ht',
        'tva',
        'total_ttc',
        'adresse_livraison',
        'notes',
        'validated_at',
        'delivered_at',
        'cancelled_at',
        'closed_at'
    ];

    protected $casts = [
        'date' => 'date',
        'validated_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    /**
     * Relation : Une commande appartient à un client
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Relation Many-to-Many : Une commande contient plusieurs produits
     * avec pivot table contenant quantite, prix et total_ligne
     */
    public function produits()
    {
        return $this->belongsToMany(Produit::class)
            ->withPivot('quantite', 'prix', 'total_ligne')
            ->withTimestamps();
    }

    /**
     * Ajouter un produit à la commande (utilise attach)
     */
    public function ajouterProduit(int $produitId, int $quantite, float $prix): void
    {
        $totalLigne = $quantite * $prix;
        
        $this->produits()->attach($produitId, [
            'quantite' => $quantite,
            'prix' => $prix,
            'total_ligne' => $totalLigne
        ]);
        
        $this->recalculerTotaux();
    }

    /**
     * Modifier la quantité d'un produit dans la commande
     */
    public function modifierProduit(int $produitId, int $quantite, ?float $prix = null): void
    {
        $pivotData = ['quantite' => $quantite];
        
        if ($prix !== null) {
            $pivotData['prix'] = $prix;
            $pivotData['total_ligne'] = $quantite * $prix;
        } else {
            $produit = $this->produits()->find($produitId);
            if ($produit) {
                $pivotData['total_ligne'] = $quantite * $produit->pivot->prix;
            }
        }
        
        $this->produits()->updateExistingPivot($produitId, $pivotData);
        $this->recalculerTotaux();
    }

    /**
     * Supprimer un produit de la commande (utilise detach)
     */
    public function supprimerProduit(int $produitId): void
    {
        $this->produits()->detach($produitId);
        $this->recalculerTotaux();
    }

    /**
     * Synchroniser tous les produits (utilise sync)
     */
    public function synchroniserProduits(array $produits): void
    {
        $syncData = [];
        
        foreach ($produits as $produit) {
            $syncData[$produit['id']] = [
                'quantite' => $produit['quantite'],
                'prix' => $produit['prix'],
                'total_ligne' => $produit['quantite'] * $produit['prix']
            ];
        }
        
        $this->produits()->sync($syncData);
        $this->recalculerTotaux();
    }

    /**
     * Calculer le total de la commande
     */
    public function calculerTotal(): float
    {
        return $this->produits->sum(function ($produit) {
            return $produit->pivot->quantite * $produit->pivot->prix;
        });
    }

    /**
     * Recalculer tous les totaux (HT, TVA, TTC)
     */
    public function recalculerTotaux(): void
    {
        $totalHT = $this->calculerTotal();
        $tva = $totalHT * 0.20; // TVA 20%
        $totalTTC = $totalHT + $tva;
        
        $this->update([
            'total_ht' => $totalHT,
            'tva' => $tva,
            'total_ttc' => $totalTTC
        ]);
    }

    /**
     * Valider la commande
     */
    public function valider(): bool
    {
        if ($this->statut !== 'brouillon') {
            return false;
        }
        
        $this->update([
            'statut' => 'validée',
            'validated_at' => now()
        ]);
        
        return true;
    }

    /**
     * Marquer comme livrée
     */
    public function livrer(): bool
    {
        if ($this->statut !== 'validée') {
            return false;
        }
        
        $this->update([
            'statut' => 'livrée',
            'delivered_at' => now()
        ]);
        
        return true;
    }

    /**
     * Annuler la commande
     */
    public function annuler(): bool
    {
        if (in_array($this->statut, ['livrée', 'annulée', 'close'])) {
            return false;
        }
        
        $this->update([
            'statut' => 'annulée',
            'cancelled_at' => now()
        ]);
        
        // Remettre les produits en stock
        foreach ($this->produits as $produit) {
            $produit->incrementerStock($produit->pivot->quantite);
        }
        
        return true;
    }

    /**
     * Clôturer la commande
     */
    public function clore(): bool
    {
        if ($this->statut !== 'livrée') {
            return false;
        }
        
        $this->update([
            'statut' => 'close',
            'closed_at' => now()
        ]);
        
        return true;
    }

    /**
     * Scope pour filtrer par statut
     */
    public function scopeParStatut($query, $statut)
    {
        return $query->where('statut', $statut);
    }

    /**
     * Scope pour filtrer par client
     */
    public function scopeParClient($query, $clientId)
    {
        return $query->where('client_id', $clientId);
    }

    /**
     * Scope pour filtrer par date
     */
    public function scopeParDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope pour recherche avancée
     */
    public function scopeRecherche($query, array $criteres)
    {
        if (isset($criteres['client_id'])) {
            $query->parClient($criteres['client_id']);
        }
        
        if (isset($criteres['statut'])) {
            $query->parStatut($criteres['statut']);
        }
        
        if (isset($criteres['date_debut'])) {
            $query->whereDate('date', '>=', $criteres['date_debut']);
        }
        
        if (isset($criteres['date_fin'])) {
            $query->whereDate('date', '<=', $criteres['date_fin']);
        }
        
        if (isset($criteres['montant_min'])) {
            $query->where('total_ttc', '>=', $criteres['montant_min']);
        }
        
        if (isset($criteres['montant_max'])) {
            $query->where('total_ttc', '<=', $criteres['montant_max']);
        }
        
        return $query;
    }

    /**
     * Vérifier si la commande peut être modifiée
     */
    public function peutEtreModifiee(): bool
    {
        return $this->statut === 'brouillon';
    }

    /**
     * Vérifier si la commande peut être validée
     */
    public function peutEtreValidee(): bool
    {
        return $this->statut === 'brouillon' && $this->produits->count() > 0;
    }
}
