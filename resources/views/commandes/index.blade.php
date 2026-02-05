@extends('layouts.app')

@section('title', 'Liste des Commandes')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-0">
            <i class="bi bi-cart3 text-primary me-2"></i>Liste des Commandes
        </h2>
        <p class="text-muted">Gérez vos commandes et leurs produits associés</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('commandes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Nouvelle Commande
        </a>
        <a href="{{ route('commandes.export-excel') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Export
        </a>
    </div>
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-funnel me-2"></i>Filtres de recherche
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('commandes.search') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Client</label>
                <select name="client_id" class="form-select">
                    <option value="">Tous les clients</option>
                    @foreach(App\Models\Client::all() as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->nom_complet }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option value="">Tous</option>
                    <option value="brouillon" {{ request('statut') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                    <option value="validée" {{ request('statut') == 'validée' ? 'selected' : '' }}>Validée</option>
                    <option value="livrée" {{ request('statut') == 'livrée' ? 'selected' : '' }}>Livrée</option>
                    <option value="annulée" {{ request('statut') == 'annulée' ? 'selected' : '' }}>Annulée</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date début</label>
                <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Date fin</label>
                <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">Montant min</label>
                <input type="number" name="montant_min" class="form-control" placeholder="0.00" value="{{ request('montant_min') }}">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Statistiques rapides --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Total Commandes</h6>
                        <h3 class="mb-0">{{ $commandes->total() }}</h3>
                    </div>
                    <div class="text-primary">
                        <i class="bi bi-cart3 fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Validées</h6>
                        <h3 class="mb-0">{{ App\Models\Commande::parStatut('validée')->count() }}</h3>
                    </div>
                    <div class="text-success">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Livrées</h6>
                        <h3 class="mb-0">{{ App\Models\Commande::parStatut('livrée')->count() }}</h3>
                    </div>
                    <div class="text-info">
                        <i class="bi bi-truck fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Chiffre d'affaires</h6>
                        <h3 class="mb-0">{{ number_format(App\Models\Commande::sum('total_ttc'), 2) }} MAD</h3>
                    </div>
                    <div class="text-warning">
                        <i class="bi bi-currency-exchange fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Table des commandes --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list me-2"></i>Commandes</span>
        <span class="badge bg-primary">{{ $commandes->count() }} sur {{ $commandes->total() }}</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Produits</th>
                        <th>Total TTC</th>
                        <th>Statut</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($commandes as $commande)
                        <tr>
                            <td><strong>#{{ $commande->id }}</strong></td>
                            <td>
                                <a href="{{ route('clients.show', $commande->client) }}" class="text-decoration-none">
                                    {{ $commande->client->nom_complet }}
                                </a>
                            </td>
                            <td>{{ $commande->date->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-secondary">
                                    {{ $commande->produits->count() }} produit(s)
                                </span>
                            </td>
                            <td><strong>{{ number_format($commande->total_ttc, 2) }} MAD</strong></td>
                            <td>
                                @php
                                    $badgeClass = match($commande->statut) {
                                        'brouillon' => 'bg-brouillon',
                                        'validée' => 'bg-validee',
                                        'livrée' => 'bg-livree',
                                        'annulée' => 'bg-annulee',
                                        'close' => 'bg-close',
                                        default => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($commande->statut) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($commande->peutEtreModifiee())
                                        <a href="{{ route('commandes.edit', $commande) }}" class="btn btn-sm btn-warning" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('commandes.print', $commande) }}" class="btn btn-sm btn-secondary" title="Imprimer" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('commandes.history', $commande) }}">
                                                <i class="bi bi-clock-history me-2"></i>Historique
                                            </a>
                                        </li>
                                        @if($commande->peutEtreValidee())
                                            <li>
                                                <form action="{{ route('commandes.validate', $commande) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-success">
                                                        <i class="bi bi-check-lg me-2"></i>Valider
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                        @if($commande->statut == 'validée')
                                            <li>
                                                <form action="{{ route('commandes.deliver', $commande) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-info">
                                                        <i class="bi bi-truck me-2"></i>Marquer livrée
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                        @if($commande->statut != 'annulée' && $commande->statut != 'livrée' && $commande->statut != 'close')
                                            <li>
                                                <form action="{{ route('commandes.cancel', $commande) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?');">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <i class="bi bi-x-lg me-2"></i>Annuler
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('commandes.destroy', $commande) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i>Supprimer
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted mt-2">Aucune commande trouvée</p>
                                <a href="{{ route('commandes.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i>Créer une commande
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($commandes->hasPages())
        <div class="card-footer">
            {{ $commandes->links() }}
        </div>
    @endif
</div>
@endsection
