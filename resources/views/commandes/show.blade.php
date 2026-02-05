@extends('layouts.app')

@section('title', 'Commande #' . $commande->id)

@section('content')
{{-- Header avec actions --}}
<div class="row mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('commandes.index') }}">Commandes</a></li>
                <li class="breadcrumb-item active">Commande #{{ $commande->id }}</li>
            </ol>
        </nav>
        <h2 class="mb-0">
            Commande #{{ $commande->id }}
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
            <span class="badge {{ $badgeClass }} ms-2">{{ ucfirst($commande->statut) }}</span>
        </h2>
        <p class="text-muted">
            Créée le {{ $commande->created_at->format('d/m/Y à H:i') }}
        </p>
    </div>
    <div class="col-md-4 text-md-end">
        <div class="btn-group mb-2">
            <a href="{{ route('commandes.print', $commande) }}" class="btn btn-secondary" target="_blank">
                <i class="bi bi-printer me-1"></i>Imprimer
            </a>
            <a href="{{ route('commandes.export-pdf', $commande) }}" class="btn btn-danger" target="_blank">
                <i class="bi bi-file-earmark-pdf me-1"></i>PDF
            </a>
            <a href="{{ route('commandes.history', $commande) }}" class="btn btn-info">
                <i class="bi bi-clock-history me-1"></i>Historique
            </a>
        </div>
        <br>
        @if($commande->peutEtreModifiee())
            <a href="{{ route('commandes.edit', $commande) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i>Modifier
            </a>
        @endif
        @if($commande->peutEtreValidee())
            <form action="{{ route('commandes.validate', $commande) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg me-1"></i>Valider
                </button>
            </form>
        @endif
        @if($commande->statut == 'validée')
            <form action="{{ route('commandes.deliver', $commande) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-info">
                    <i class="bi bi-truck me-1"></i>Livrer
                </button>
            </form>
        @endif
        @if($commande->statut == 'livrée')
            <form action="{{ route('commandes.close', $commande) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-lock me-1"></i>Clôturer
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    {{-- Informations client --}}
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-person me-2"></i>Informations Client
            </div>
            <div class="card-body">
                <h5 class="card-title">{{ $commande->client->nom_complet }}</h5>
                <p class="card-text">
                    <i class="bi bi-envelope me-2 text-muted"></i>{{ $commande->client->email }}<br>
                    @if($commande->client->telephone)
                        <i class="bi bi-telephone me-2 text-muted"></i>{{ $commande->client->telephone }}<br>
                    @endif
                    @if($commande->client->adresse)
                        <i class="bi bi-geo-alt me-2 text-muted"></i>{{ $commande->client->adresse }}
                    @endif
                </p>
                <a href="{{ route('clients.show', $commande->client) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Voir le profil
                </a>
            </div>
        </div>

        {{-- Détails commande --}}
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-info-circle me-2"></i>Détails Commande
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td class="text-muted">Date:</td>
                        <td class="text-end">{{ $commande->date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Statut:</td>
                        <td class="text-end">
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($commande->statut) }}</span>
                        </td>
                    </tr>
                    @if($commande->validated_at)
                        <tr>
                            <td class="text-muted">Validée le:</td>
                            <td class="text-end">{{ $commande->validated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endif
                    @if($commande->delivered_at)
                        <tr>
                            <td class="text-muted">Livrée le:</td>
                            <td class="text-end">{{ $commande->delivered_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @endif
                    @if($commande->notes)
                        <tr>
                            <td class="text-muted" colspan="2">
                                <strong>Notes:</strong><br>
                                {{ $commande->notes }}
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        {{-- Récapitulatif financier --}}
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-calculator me-2"></i>Récapitulatif
            </div>
            <div class="card-body">
                <table class="table table-borderless">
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
                        <td class="text-end"><h4 class="mb-0 text-primary">{{ number_format($commande->total_ttc, 2) }} MAD</h4></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Produits de la commande --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box me-2"></i>Produits commandés</span>
                @if($commande->peutEtreModifiee())
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addProduitModal">
                        <i class="bi bi-plus-lg me-1"></i>Ajouter un produit
                    </button>
                @endif
            </div>
            <div class="card-body p-0">
                @if($commande->produits->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th class="text-center">Prix unitaire</th>
                                    <th class="text-center">Quantité</th>
                                    <th class="text-end">Total ligne</th>
                                    @if($commande->peutEtreModifiee())
                                        <th class="text-center">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commande->produits as $produit)
                                    <tr>
                                        <td>
                                            <strong>{{ $produit->designation }}</strong>
                                            @if($produit->description)
                                                <br><small class="text-muted">{{ Str::limit($produit->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ number_format($produit->pivot->prix, 2) }} MAD</td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">{{ $produit->pivot->quantite }}</span>
                                        </td>
                                        <td class="text-end">
                                            <strong>{{ number_format($produit->pivot->total_ligne, 2) }} MAD</strong>
                                        </td>
                                        @if($commande->peutEtreModifiee())
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-warning" 
                                                        onclick="editProduit({{ $produit->id }}, '{{ $produit->designation }}', {{ $produit->pivot->quantite }}, {{ $produit->pivot->prix }})"
                                                        data-bs-toggle="modal" data-bs-target="#editProduitModal">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ route('commandes.remove-produit', [$commande->id, $produit->id]) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Supprimer ce produit ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-group-divider">
                                <tr class="bg-light">
                                    <td colspan="3" class="text-end"><strong>Total HT:</strong></td>
                                    <td class="text-end"><strong>{{ number_format($commande->total_ht, 2) }} MAD</strong></td>
                                    @if($commande->peutEtreModifiee())
                                        <td></td>
                                    @endif
                                </tr>
                                <tr class="bg-light">
                                    <td colspan="3" class="text-end"><strong>TVA (20%):</strong></td>
                                    <td class="text-end"><strong>{{ number_format($commande->tva, 2) }} MAD</strong></td>
                                    @if($commande->peutEtreModifiee())
                                        <td></td>
                                    @endif
                                </tr>
                                <tr class="bg-primary text-white">
                                    <td colspan="3" class="text-end"><h5 class="mb-0">Total TTC:</h5></td>
                                    <td class="text-end"><h5 class="mb-0">{{ number_format($commande->total_ttc, 2) }} MAD</h5></td>
                                    @if($commande->peutEtreModifiee())
                                        <td></td>
                                    @endif
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-box-seam fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Aucun produit dans cette commande</p>
                        @if($commande->peutEtreModifiee())
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProduitModal">
                                <i class="bi bi-plus-lg me-1"></i>Ajouter un produit
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Ajouter Produit --}}
@if($commande->peutEtreModifiee())
<div class="modal fade" id="addProduitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus-lg me-2"></i>Ajouter un produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('commandes.add-produit', $commande) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Produit</label>
                        <select name="produit_id" class="form-select" required>
                            <option value="">Choisir un produit</option>
                            @foreach(App\Models\Produit::where('stock', '>', 0)->get() as $produit)
                                <option value="{{ $produit->id }}" data-prix="{{ $produit->prix }}">
                                    {{ $produit->designation }} (Stock: {{ $produit->stock }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <input type="number" name="quantite" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix unitaire (MAD)</label>
                        <input type="number" name="prix" class="form-control" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Modifier Produit --}}
<div class="modal fade" id="editProduitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier le produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editProduitForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <p class="text-muted">Produit: <strong id="editProduitName"></strong></p>
                    <div class="mb-3">
                        <label class="form-label">Quantité</label>
                        <input type="number" name="quantite" id="editQuantite" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix unitaire (MAD)</label>
                        <input type="number" name="prix" id="editPrix" class="form-control" step="0.01" min="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning">Modifier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Auto-remplir le prix quand on sélectionne un produit
    document.querySelector('select[name="produit_id"]').addEventListener('change', function() {
        const option = this.selectedOptions[0];
        const prix = option.getAttribute('data-prix');
        if (prix) {
            document.querySelector('input[name="prix"]').value = prix;
        }
    });

    // Fonction pour éditer un produit
    function editProduit(id, name, quantite, prix) {
        document.getElementById('editProduitName').textContent = name;
        document.getElementById('editQuantite').value = quantite;
        document.getElementById('editPrix').value = prix;
        document.getElementById('editProduitForm').action = `/commandes/{{ $commande->id }}/produits/${id}`;
    }
</script>
@endif
@endsection
