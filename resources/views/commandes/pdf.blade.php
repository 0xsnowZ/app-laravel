<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Commande #{{ $commande->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #333;
        }
        
        .container {
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #4e73df;
        }
        
        .header-left h1 {
            font-size: 28pt;
            color: #4e73df;
            margin-bottom: 5px;
        }
        
        .header-left p {
            color: #666;
            font-size: 12pt;
        }
        
        .header-right {
            text-align: right;
        }
        
        .status {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 11pt;
            color: white;
        }
        
        .status-brouillon { background: #6c757d; }
        .status-validee { background: #4e73df; }
        .status-livree { background: #1cc88a; }
        .status-annulee { background: #e74a3b; }
        
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        
        .info-box {
            width: 45%;
        }
        
        .info-box h3 {
            font-size: 12pt;
            color: #4e73df;
            text-transform: uppercase;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        
        .info-box p {
            margin-bottom: 5px;
        }
        
        .info-box strong {
            color: #555;
        }
        
        .products-section {
            margin-bottom: 30px;
        }
        
        .products-section h3 {
            font-size: 12pt;
            color: #4e73df;
            text-transform: uppercase;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background-color: #4e73df;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fc;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .totals {
            width: 350px;
            margin-left: auto;
            margin-top: 30px;
            background: #f8f9fc;
            padding: 20px;
            border-radius: 8px;
        }
        
        .totals table {
            margin: 0;
        }
        
        .totals td {
            border: none;
            padding: 8px 12px;
        }
        
        .totals tr:last-child {
            font-size: 14pt;
            font-weight: bold;
            color: #4e73df;
        }
        
        .totals tr:last-child td {
            border-top: 2px solid #4e73df;
            padding-top: 12px;
        }
        
        .notes {
            margin-top: 30px;
            padding: 15px;
            background: #f8f9fc;
            border-radius: 8px;
        }
        
        .notes h3 {
            font-size: 11pt;
            color: #666;
            margin-bottom: 10px;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 9pt;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <h1>FACTURE</h1>
                <p>N° {{ str_pad($commande->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="header-right">
                <span class="status status-{{ $commande->statut }}">{{ ucfirst($commande->statut) }}</span>
                <p style="margin-top: 10px;"><strong>Date:</strong> {{ $commande->date->format('d/m/Y') }}</p>
            </div>
        </div>
        
        <div class="info-section">
            <div class="info-box">
                <h3>Facturer à</h3>
                <p><strong>{{ $commande->client->nom_complet }}</strong></p>
                <p>{{ $commande->client->email }}</p>
                @if($commande->client->telephone)
                    <p>Tél: {{ $commande->client->telephone }}</p>
                @endif
                @if($commande->client->adresse)
                    <p style="margin-top: 10px;">{{ nl2br(e($commande->client->adresse)) }}</p>
                @endif
            </div>
            <div class="info-box">
                <h3>Informations de livraison</h3>
                @if($commande->adresse_livraison)
                    <p>{{ nl2br(e($commande->adresse_livraison)) }}</p>
                @else
                    <p><em>Identique à l'adresse de facturation</em></p>
                @endif
            </div>
        </div>
        
        <div class="products-section">
            <h3>Détails de la commande</h3>
            <table>
                <thead>
                    <tr>
                        <th style="width: 10%;">Réf.</th>
                        <th style="width: 40%;">Désignation</th>
                        <th class="text-center" style="width: 15%;">Quantité</th>
                        <th class="text-right" style="width: 17.5%;">Prix unit.</th>
                        <th class="text-right" style="width: 17.5%;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($commande->produits as $produit)
                        <tr>
                            <td>#{{ $produit->id }}</td>
                            <td>{{ $produit->designation }}</td>
                            <td class="text-center">{{ $produit->pivot->quantite }}</td>
                            <td class="text-right">{{ number_format($produit->pivot->prix, 2) }} MAD</td>
                            <td class="text-right">{{ number_format($produit->pivot->total_ligne, 2) }} MAD</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="totals">
            <table>
                <tr>
                    <td>Sous-total HT:</td>
                    <td class="text-right">{{ number_format($commande->total_ht, 2) }} MAD</td>
                </tr>
                <tr>
                    <td>TVA (20%):</td>
                    <td class="text-right">{{ number_format($commande->tva, 2) }} MAD</td>
                </tr>
                <tr>
                    <td>TOTAL TTC:</td>
                    <td class="text-right">{{ number_format($commande->total_ttc, 2) }} MAD</td>
                </tr>
            </table>
        </div>
        
        @if($commande->notes)
            <div class="notes">
                <h3>Notes</h3>
                <p>{{ $commande->notes }}</p>
            </div>
        @endif
        
        <div class="footer">
            <p><strong>Merci pour votre confiance !</strong></p>
            <p style="margin-top: 10px;">Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
        </div>
    </div>
</body>
</html>
