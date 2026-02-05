@extends('layouts.app')

@section('title', 'Historique Commande #' . $commande->id)

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('commandes.index') }}">Commandes</a></li>
                <li class="breadcrumb-item"><a href="{{ route('commandes.show', $commande) }}">Commande #{{ $commande->id }}</a></li>
                <li class="breadcrumb-item active">Historique</li>
            </ol>
        </nav>
        <h2 class="mb-0">
            <i class="bi bi-clock-history text-info me-2"></i>Historique de la Commande #{{ $commande->id }}
        </h2>
        <p class="text-muted">Suivi des événements et changements de statut</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-list-ul me-2"></i>Chronologie des événements
            </div>
            <div class="card-body">
                <div class="timeline">
                    @forelse($historique as $event)
                        @php
                            $itemClass = match($event['statut']) {
                                'brouillon' => '',
                                'validée' => 'success',
                                'livrée' => 'success',
                                'annulée' => 'danger',
                                'close' => 'warning',
                                default => ''
                            };
                        @endphp
                        <div class="timeline-item {{ $itemClass }}">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1">{{ $event['action'] }}</h6>
                                <small class="text-muted">{{ $event['date']->format('d/m/Y à H:i') }}</small>
                            </div>
                            <p class="mb-0">
                                <span class="badge bg-secondary">{{ ucfirst($event['statut']) }}</span>
                            </p>
                        </div>
                    @empty
                        <p class="text-muted">Aucun événement enregistré</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Résumé
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td class="text-muted">Commande:</td>
                        <td class="text-end">#{{ $commande->id }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Client:</td>
                        <td class="text-end">{{ $commande->client->nom_complet }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Date:</td>
                        <td class="text-end">{{ $commande->date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Statut actuel:</td>
                        <td class="text-end">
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
                    </tr>
                    <tr>
                        <td class="text-muted">Total:</td>
                        <td class="text-end"><strong>{{ number_format($commande->total_ttc, 2) }} MAD</strong></td>
                    </tr>
                </table>
                <a href="{{ route('commandes.show', $commande) }}" class="btn btn-primary w-100">
                    <i class="bi bi-eye me-1"></i>Voir la commande
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
