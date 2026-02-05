@extends('layouts.app')

@section('title', $client->nom_complet)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('clients.index') }}">Clients</a></li>
                <li class="breadcrumb-item active">{{ $client->nom_complet }}</li>
            </ol>
        </nav>
        <h2 class="mb-0">
            <i class="bi bi-person text-primary me-2"></i>{{ $client->nom_complet }}
        </h2>
        <p class="text-muted">Client #{{ $client->id }}</p>
    </div>
    <div class="col-md-4 text-md-end">
        <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i>Modifier
        </a>
        <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">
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
                        <td class="text-muted"><i class="bi bi-envelope me-2"></i>Email:</td>
                    </tr>
                    <tr>
                        <td>{{ $client->email }}</td>
                    </tr>
                    @if($client->telephone)
                        <tr>
                            <td class="text-muted"><i class="bi bi-telephone me-2"></i>Téléphone:</td>
                        </tr>
                        <tr>
                            <td>{{ $client->telephone }}</td>
                        </tr>
                    @endif
                    @if($client->adresse)
                        <tr>
                            <td class="text-muted"><i class="bi bi-geo-alt me-2"></i>Adresse:</td>
                        </tr>
                        <tr>
                            <td>{{ $client->adresse }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="text-muted"><i class="bi bi-calendar me-2"></i>Client depuis:</td>
                    </tr>
                    <tr>
                        <td>{{ $client->created_at->format('d/m/Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-calculator me-2"></i>Statistiques
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td>Nombre de commandes:</td>
                        <td class="text-end"><span class="badge bg-info">{{ $client->commandes->count() }}</span></td>
                    </tr>
                    <tr>
                        <td>Total dépensé:</td>
                        <td class="text-end"><strong>{{ number_format($client->commandes->sum('total_ttc'), 2) }} MAD</strong></td>
                    </tr>
                    <tr>
                        <td>Panier moyen:</td>
                        <td class="text-end">
                            @if($client->commandes->count() > 0)
                                <strong>{{ number_format($client->commandes->sum('total_ttc') / $client->commandes->count(), 2) }} MAD</strong>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart3 me-2"></i>Commandes du client</span>
                <a href="{{ route('commandes.create') }}?client_id={{ $client->id }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>Nouvelle commande
                </a>
            </div>
            <div class="card-body p-0">
                @if($client->commandes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                    <th class="text-center">Produits</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($client->commandes as $commande)
                                    <tr>
                                        <td><strong>#{{ $commande->id }}</strong></td>
                                        <td>{{ $commande->date->format('d/m/Y') }}</td>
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
                                            <span class="badge {{ $badgeClass }}">{{ ucfirst($commande->statut) }}</span>
                                        </td>
                                        <td class="text-center">{{ $commande->produits->count() }}</td>
                                        <td class="text-end">{{ number_format($commande->total_ttc, 2) }} MAD</td>
                                        <td class="text-center">
                                            <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-cart-x fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Ce client n'a pas encore passé de commande</p>
                        <a href="{{ route('commandes.create') }}?client_id={{ $client->id }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-1"></i>Créer une commande
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
