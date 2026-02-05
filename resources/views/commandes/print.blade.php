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
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        
        .header h1 {
            font-size: 24pt;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        
        .info-grid {
            display: flex;
            justify-content: space-between;
        }
        
        .info-box {
            width: 48%;
        }
        
        .info-box h4 {
            font-size: 11pt;
            color: #666;
            margin-bottom: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .totals {
            width: 300px;
            margin-left: auto;
            margin-top: 20px;
        }
        
        .totals table {
            margin-top: 0;
        }
        
        .totals td {
            padding: 8px;
        }
        
        .totals .grand-total {
            font-size: 14pt;
            font-weight: bold;
            background-color: #f5f5f5;
        }
        
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 15px;
            font-weight: bold;
            font-size: 10pt;
        }
        
        .status-brouillon { background: #6c757d; color: white; }
        .status-validee { background: #4e73df; color: white; }
        .status-livree { background: #1cc88a; color: white; }
        .status-annulee { background: #e74a3b; color: white; }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 10pt;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>BON DE COMMANDE</h1>
        <p>N° {{ str_pad($commande->id, 6, '0', STR_PAD_LEFT) }}</p>
        <span class="status status-{{ $commande->statut }}">{{ ucfirst($commande->statut) }}</span>
    </div>
    
    <div class="section">
        <div class="info-grid">
            <div class="info-box">
                <h4>CLIENT</h4>
                <p><strong>{{ $commande->client->nom_complet }}</strong></p>
                <p>{{ $commande->client->email }}</p>
                @if($commande->client->telephone)
                    <p>Tél: {{ $commande->client->telephone }}</p>
                @endif
                @if($commande->client->adresse)
                    <p>{{ $commande->client->adresse }}</p>
                @endif
            </div>
            <div class="info-box">
                <h4>COMMANDE</h4>
                <p><strong>Date:</strong> {{ $commande->date->format('d/m/Y') }}</p>
                <p><strong>Créée le:</strong> {{ $commande->created_at->format('d/m/Y à H:i') }}</p>
                @if($commande->adresse_livraison)
                    <p><strong>Adresse livraison:</strong><br>{{ $commande->adresse_livraison }}</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">PRODUITS COMMANDÉS</div>
        <table>
            <thead>
                <tr>
                    <th>Réf.</th>
                    <th>Désignation</th>
                    <th class="text-center">Qté</th>
                    <th class="text-right">Prix unit.</th>
                    <th class="text-right">Total</th>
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
                <td>Total HT:</td>
                <td class="text-right">{{ number_format($commande->total_ht, 2) }} MAD</td>
            </tr>
            <tr>
                <td>TVA (20%):</td>
                <td class="text-right">{{ number_format($commande->tva, 2) }} MAD</td>
            </tr>
            <tr class="grand-total">
                <td>TOTAL TTC:</td>
                <td class="text-right">{{ number_format($commande->total_ttc, 2) }} MAD</td>
            </tr>
        </table>
    </div>
    
    @if($commande->notes)
        <div class="section">
            <div class="section-title">NOTES</div>
            <p>{{ $commande->notes }}</p>
        </div>
    @endif
    
    <div class="footer">
        <p>Merci pour votre confiance !</p>
        <p><small>Document généré le {{ now()->format('d/m/Y à H:i') }}</small></p>
    </div>
    
    <div class="no-print" style="margin-top: 30px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 30px; font-size: 12pt; cursor: pointer;">
            Imprimer
        </button>
    </div>
</body>
</html>
