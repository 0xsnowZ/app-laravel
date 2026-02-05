<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation',
        'description',
        'prix',
        'stock'
    ];

    /**
     * Relation Many-to-Many : Un produit peut appartenir à plusieurs commandes
     * avec pivot table contenant quantite et prix
     */
    public function commandes()
    {
        return $this->belongsToMany(Commande::class)
            ->withPivot('quantite', 'prix', 'total_ligne')
            ->withTimestamps();
    }

    /**
     * Vérifie si le produit est en stock
     */
    public function enStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Met à jour le stock après une commande
     */
    public function decrementerStock(int $quantite): void
    {
        $this->decrement('stock', $quantite);
    }

    /**
     * Réapprovisionne le stock
     */
    public function incrementerStock(int $quantite): void
    {
        $this->increment('stock', $quantite);
    }
}
