<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commande_produit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained()->cascadeOnDelete();
            $table->integer('quantite');
            $table->decimal('prix', 10, 2);
            $table->decimal('total_ligne', 10, 2)->default(0);
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index(['commande_id', 'produit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commande_produit');
    }
};
