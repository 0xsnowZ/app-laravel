@extends('layouts.app')

@section('title', 'Modifier Commande #' . $commande->id)

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('commandes.index') }}">Commandes</a></li>
                <li class="breadcrumb-item"><a href="{{ route('commandes.show', $commande) }}">Commande #{{ $commande->id }}</a></li>
                <li class="breadcrumb-item active">Modifier</li>
            </ol>
        </nav>
        <h2 class="mb-0">
            <i class="bi bi-pencil text-warning me-2"></i>Modifier la Commande #{{ $commande->id }}
        </h2>
        <p class="text-muted">Modifiez les informations générales de la commande</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informations de la commande
            </div>
            <div class="card-body">
                <form action="{{ route('commandes.update', $commande) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                                <select name="client_id" id="client_id" class="form-select @error('client_id') is-invalid @enderror" required>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id', $commande->client_id) == $client->id ? 'selected' : '' }}>
                                            {{ $client->nom_complet }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date" class="form-label">Date de commande <span class="text-danger">*</span></label>
                                <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" 
                                       value="{{ old('date', $commande->date->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="adresse_livraison" class="form-label">Adresse de livraison</label>
                        <textarea name="adresse_livraison" id="adresse_livraison" class="form-control @error('adresse_livraison') is-invalid @enderror" 
                                  rows="2">{{ old('adresse_livraison', $commande->adresse_livraison) }}</textarea>
                        @error('adresse_livraison')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="2">{{ old('notes', $commande->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('commandes.show', $commande) }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Retour
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-lg me-1"></i>Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-box me-2"></i>Produits actuels
            </div>
            <div class="card-body">
                @if($commande->produits->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($commande->produits as $produit)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $produit->designation }}
                                <span class="badge bg-primary rounded-pill">
                                    {{ $produit->pivot->quantite }} x {{ number_format($produit->pivot->prix, 2) }} MAD
                                </span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-3 text-center">
                        <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i>Gérer les produits
                        </a>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Aucun produit</p>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-calculator me-2"></i>Totaux
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td>Total HT:</td>
                        <td class="text-end">{{ number_format($commande->total_ht, 2) }} MAD</td>
                    </tr>
                    <tr>
                        <td>TVA (20%):</td>
                        <td class="text-end">{{ number_format($commande->tva, 2) }} MAD</td>
                    </tr>
                    <tr class="border-top">
                        <td><strong>Total TTC:</strong></td>
                        <td class="text-end"><strong>{{ number_format($commande->total_ttc, 2) }} MAD</strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
