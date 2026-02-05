@extends('layouts.app')

@section('title', 'Liste des Produits')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-0">
            <i class="bi bi-box text-primary me-2"></i>Liste des Produits
        </h2>
        <p class="text-muted">Gérez votre catalogue de produits</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('produits.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nouveau Produit
        </a>
    </div>
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('produits.index') }}" class="row g-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Rechercher un produit..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-check mt-2">
                    <input type="checkbox" name="stock_faible" class="form-check-input" id="stockFaible" {{ request('stock_faible') ? 'checked' : '' }}>
                    <label class="form-check-label" for="stockFaible">Stock faible uniquement</label>
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Filtrer</button>
            </div>
        </form>
    </div>
</div>

{{-- Table des produits --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list me-2"></i>Produits</span>
        <span class="badge bg-primary">{{ $produits->total() }} produits</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Désignation</th>
                        <th>Description</th>
                        <th class="text-end">Prix</th>
                        <th class="text-center">Stock</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produits as $produit)
                        <tr>
                            <td><strong>#{{ $produit->id }}</strong></td>
                            <td>{{ $produit->designation }}</td>
                            <td>{{ Str::limit($produit->description, 50) }}</td>
                            <td class="text-end">{{ number_format($produit->prix, 2) }} MAD</td>
                            <td class="text-center">
                                @if($produit->stock <= 0)
                                    <span class="badge bg-danger">Épuisé</span>
                                @elseif($produit->stock < 10)
                                    <span class="badge bg-warning">{{ $produit->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $produit->stock }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('produits.show', $produit) }}" class="btn btn-sm btn-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('produits.edit', $produit) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('produits.destroy', $produit) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Aucun produit trouvé</p>
                                <a href="{{ route('produits.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Créer un produit
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($produits->hasPages())
        <div class="card-footer">
            {{ $produits->links() }}
        </div>
    @endif
</div>
@endsection
