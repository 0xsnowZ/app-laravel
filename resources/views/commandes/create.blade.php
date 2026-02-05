@extends('layouts.app')

@section('title', 'Nouvelle Commande')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('commandes.index') }}">Commandes</a></li>
                <li class="breadcrumb-item active">Nouvelle Commande</li>
            </ol>
        </nav>
        <h2 class="mb-0">
            <i class="bi bi-plus-circle text-primary me-2"></i>Nouvelle Commande
        </h2>
        <p class="text-muted">Créez une nouvelle commande avec ses produits associés</p>
    </div>
</div>

<form action="{{ route('commandes.store') }}" method="POST" id="commandeForm">
    @csrf
    
    <div class="row">
        {{-- Informations générales --}}
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-info-circle me-2"></i>Informations générales
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                        <select name="client_id" id="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                            <option value="">Sélectionner un client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->nom_complet }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="mt-2">
                            <a href="{{ route('clients.create') }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-plus-lg me-1"></i>Nouveau client
                            </a>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="date" class="form-label">Date de commande <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" 
                               value="{{ old('date', date('Y-m-d')) }}" required>
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="adresse_livraison" class="form-label">Adresse de livraison</label>
                        <textarea name="adresse_livraison" id="adresse_livraison" class="form-control @error('adresse_livraison') is-invalid @enderror" 
                                  rows="3">{{ old('adresse_livraison') }}</textarea>
                        @error('adresse_livraison')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="2">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            {{-- Récapitulatif --}}
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-calculator me-2"></i>Récapitulatif
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td>Total HT:</td>
                            <td class="text-end"><span id="totalHT">0.00</span> MAD</td>
                        </tr>
                        <tr>
                            <td>TVA (20%):</td>
                            <td class="text-end"><span id="totalTVA">0.00</span> MAD</td>
                        </tr>
                        <tr class="border-top">
                            <td><strong>Total TTC:</strong></td>
                            <td class="text-end"><h4 class="mb-0 text-primary"><span id="totalTTC">0.00</span> MAD</h4></td>
                        </tr>
                    </table>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-lg me-1"></i>Créer la commande
                    </button>
                </div>
            </div>
        </div>
        
        {{-- Produits --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-box me-2"></i>Produits</span>
                    <button type="button" class="btn btn-sm btn-primary" onclick="ajouterLigneProduit()">
                        <i class="bi bi-plus-lg me-1"></i>Ajouter un produit
                    </button>
                </div>
                <div class="card-body">
                    <div id="produitsContainer">
                        {{-- Les lignes de produits seront ajoutées ici --}}
                    </div>
                    
                    @error('produits')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    
                    <div id="noProduitsMessage" class="text-center py-4">
                        <i class="bi bi-box-seam fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Aucun produit ajouté</p>
                        <button type="button" class="btn btn-primary" onclick="ajouterLigneProduit()">
                            <i class="bi bi-plus-lg me-1"></i>Ajouter un produit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

{{-- Template pour une ligne de produit --}}
<template id="produitLigneTemplate">
    <div class="produit-ligne border rounded p-3 mb-3">
        <div class="row align-items-end">
            <div class="col-md-4">
                <label class="form-label">Produit <span class="text-danger">*</span></label>
                <select name="produits[INDEX][id]" class="form-select produit-select" required onchange="updatePrix(this)">
                    <option value="">Choisir un produit</option>
                    @foreach($produits as $produit)
                        <option value="{{ $produit->id }}" data-prix="{{ $produit->prix }}">
                            {{ $produit->designation }} ({{ number_format($produit->prix, 2) }} MAD)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Quantité <span class="text-danger">*</span></label>
                <input type="number" name="produits[INDEX][quantite]" class="form-control quantite-input" 
                       min="1" value="1" required onchange="calculerTotal()">
            </div>
            <div class="col-md-3">
                <label class="form-label">Prix unitaire (MAD) <span class="text-danger">*</span></label>
                <input type="number" name="produits[INDEX][prix]" class="form-control prix-input" 
                       step="0.01" min="0" required onchange="calculerTotal()">
            </div>
            <div class="col-md-2">
                <label class="form-label">Total</label>
                <div class="form-control bg-light total-ligne">0.00 MAD</div>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger w-100" onclick="supprimerLigneProduit(this)">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
    let produitIndex = 0;
    
    function ajouterLigneProduit() {
        const container = document.getElementById('produitsContainer');
        const template = document.getElementById('produitLigneTemplate');
        const noProduitsMessage = document.getElementById('noProduitsMessage');
        
        // Masquer le message "Aucun produit"
        if (noProduitsMessage) {
            noProduitsMessage.style.display = 'none';
        }
        
        // Cloner le template
        const clone = template.content.cloneNode(true);
        const ligne = clone.querySelector('.produit-ligne');
        
        // Remplacer INDEX par l'index actuel
        ligne.innerHTML = ligne.innerHTML.replace(/INDEX/g, produitIndex);
        
        // Ajouter au container
        container.appendChild(ligne);
        
        produitIndex++;
    }
    
    function supprimerLigneProduit(button) {
        const ligne = button.closest('.produit-ligne');
        ligne.remove();
        calculerTotal();
        
        // Afficher le message si plus de produits
        const container = document.getElementById('produitsContainer');
        if (container.children.length === 0) {
            document.getElementById('noProduitsMessage').style.display = 'block';
        }
    }
    
    function updatePrix(select) {
        const option = select.selectedOptions[0];
        const prix = option.getAttribute('data-prix');
        const ligne = select.closest('.produit-ligne');
        const prixInput = ligne.querySelector('.prix-input');
        
        if (prix) {
            prixInput.value = prix;
        }
        
        calculerTotal();
    }
    
    function calculerTotal() {
        let totalHT = 0;
        
        document.querySelectorAll('.produit-ligne').forEach(ligne => {
            const quantite = parseFloat(ligne.querySelector('.quantite-input').value) || 0;
            const prix = parseFloat(ligne.querySelector('.prix-input').value) || 0;
            const totalLigne = quantite * prix;
            
            ligne.querySelector('.total-ligne').textContent = totalLigne.toFixed(2) + ' MAD';
            totalHT += totalLigne;
        });
        
        const tva = totalHT * 0.20;
        const totalTTC = totalHT + tva;
        
        document.getElementById('totalHT').textContent = totalHT.toFixed(2);
        document.getElementById('totalTVA').textContent = tva.toFixed(2);
        document.getElementById('totalTTC').textContent = totalTTC.toFixed(2);
    }
    
    // Ajouter une première ligne au chargement
    document.addEventListener('DOMContentLoaded', function() {
        ajouterLigneProduit();
    });
</script>
@endsection
