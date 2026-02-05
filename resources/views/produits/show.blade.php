@extends('layouts.app')

@section('title', $produit->designation)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('produits.index') }}">Produits</a></li>
                <li class="breadcrumb-item active">{{ $produit->designation }}</li>
            </ol>
        </nav>
        <h2 class="mb-0">
            {{ $produit->designation }}
        </h2>
        <p class="text-muted">Référence #{{ $produit->id }}</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('produits.edit', $produit) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i>Supprimer
            </button>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Informations
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td class="text-muted">Prix:</td>
                        <td class="text-end"><h4 class="mb-0 text-primary">{{ number_format($produit->prix, 2) }} MAD</h4></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Stock:</td>
                        <td class="text-end">
                            @if($produit->stock <= 0)
                                <span class="badge bg-danger">Épuisé</span>
                            @elseif($produit->stock < 10)
                                <span class="badge bg-warning">{{ $produit->stock }} (Stock faible)</span>
                            @else
                                <span class="badge bg-success">{{ $produit->stock }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Créé le:</td>
                        <td class="text-end">{{ $produit->created_at->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        @if($produit->description)
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-file-text me-2"></i>Description
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $produit->description }}</p>
                </div>
            </div>
        @endif
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cart3 me-2"></i>Commandes contenant ce produit
            </div>
            <div class="card-body p-0">
                @if($produit->commandes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Commande</th>
                                    <th>Client</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-end">Prix vente</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produit->commandes as $commande)
                                    <tr>
                                        <td>
                                            <a href="{{ route('commandes.show', $commande) }}">
                                                #{{ $commande->id }}
                                            </a>
                                        </td>
                                        <td>{{ $commande->client->nom_complet }}</td>
                                        <td class="text-center">{{ $commande->pivot->quantite }}</td>
                                        <td class="text-end">{{ number_format($commande->pivot->prix, 2) }} MAD</td>
                                        <td class="text-end">{{ number_format($commande->pivot->total_ligne, 2) }} MAD</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Ce produit n'a pas encore été commandé</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
