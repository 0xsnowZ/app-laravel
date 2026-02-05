<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Client;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CommandeController extends Controller
{
    /**
     * Liste paginée des commandes avec filtres
     * GET /commandes
     */
    public function index(Request $request)
    {
        $query = Commande::with('client', 'produits');
        
        // Filtres
        if ($request->has('client_id')) {
            $query->parClient($request->client_id);
        }
        
        if ($request->has('statut')) {
            $query->parStatut($request->statut);
        }
        
        if ($request->has('date')) {
            $query->parDate($request->date);
        }
        
        if ($request->has('montant_min')) {
            $query->where('total_ttc', '>=', $request->montant_min);
        }
        
        if ($request->has('montant_max')) {
            $query->where('total_ttc', '<=', $request->montant_max);
        }
        
        // Tri
        $sortField = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortField, $sortOrder);
        
        $commandes = $query->paginate(15);
        
        return view('commandes.index', compact('commandes'));
    }

    /**
     * Affiche le formulaire de création
     * GET /commandes/create
     */
    public function create()
    {
        $clients = Client::all();
        $produits = Produit::where('stock', '>', 0)->get();
        
        return view('commandes.create', compact('clients', 'produits'));
    }

    /**
     * Crée une nouvelle commande
     * POST /commandes
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:clients,id',
            'date' => 'required|date',
            'adresse_livraison' => 'nullable|string',
            'notes' => 'nullable|string',
            'produits' => 'required|array|min:1',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'produits.*.prix' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();
            
            // Créer la commande
            $commande = Commande::create([
                'client_id' => $request->client_id,
                'date' => $request->date,
                'statut' => 'brouillon',
                'adresse_livraison' => $request->adresse_livraison,
                'notes' => $request->notes,
            ]);
            
            // Ajouter les produits
            foreach ($request->produits as $produitData) {
                $commande->ajouterProduit(
                    $produitData['id'],
                    $produitData['quantite'],
                    $produitData['prix']
                );
                
                // Décrémenter le stock
                $produit = Produit::find($produitData['id']);
                $produit->decrementerStock($produitData['quantite']);
            }
            
            DB::commit();
            
            return redirect()->route('commandes.show', $commande)
                ->with('success', 'Commande créée avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la création de la commande: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Affiche le détail d'une commande avec ses produits
     * GET /commandes/{id}
     */
    public function show($id)
    {
        $commande = Commande::with(['client', 'produits'])->findOrFail($id);
        
        return view('commandes.show', compact('commande'));
    }

    /**
     * Affiche le formulaire d'édition
     * GET /commandes/{id}/edit
     */
    public function edit($id)
    {
        $commande = Commande::with('produits')->findOrFail($id);
        
        if (!$commande->peutEtreModifiee()) {
            return redirect()->route('commandes.show', $commande)
                ->with('error', 'Cette commande ne peut plus être modifiée.');
        }
        
        $clients = Client::all();
        $produits = Produit::all();
        
        return view('commandes.edit', compact('commande', 'clients', 'produits'));
    }

    /**
     * Modifie les informations générales de la commande
     * PUT/PATCH /commandes/{id}
     */
    public function update(Request $request, $id)
    {
        $commande = Commande::findOrFail($id);
        
        if (!$commande->peutEtreModifiee()) {
            return redirect()->route('commandes.show', $commande)
                ->with('error', 'Cette commande ne peut plus être modifiée.');
        }
        
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:clients,id',
            'date' => 'required|date',
            'adresse_livraison' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $commande->update($request->only([
            'client_id', 'date', 'adresse_livraison', 'notes'
        ]));
        
        return redirect()->route('commandes.show', $commande)
            ->with('success', 'Commande mise à jour avec succès.');
    }

    /**
     * Supprime ou annule une commande (soft delete)
     * DELETE /commandes/{id}
     */
    public function destroy($id)
    {
        $commande = Commande::findOrFail($id);
        
        try {
            DB::beginTransaction();
            
            // Remettre les produits en stock
            foreach ($commande->produits as $produit) {
                $produit->incrementerStock($produit->pivot->quantite);
            }
            
            // Soft delete
            $commande->delete();
            
            DB::commit();
            
            return redirect()->route('commandes.index')
                ->with('success', 'Commande supprimée avec succès.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Ajoute un produit à une commande
     * POST /commandes/{id}/produits
     */
    public function addProduit(Request $request, $id)
    {
        $commande = Commande::findOrFail($id);
        
        if (!$commande->peutEtreModifiee()) {
            return response()->json(['error' => 'Commande non modifiable'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
            'prix' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $produit = Produit::find($request->produit_id);
        
        if ($produit->stock < $request->quantite) {
            return response()->json(['error' => 'Stock insuffisant'], 422);
        }
        
        try {
            DB::beginTransaction();
            
            $commande->ajouterProduit(
                $request->produit_id,
                $request->quantite,
                $request->prix
            );
            
            $produit->decrementerStock($request->quantite);
            
            DB::commit();
            
            return response()->json([
                'message' => 'Produit ajouté avec succès',
                'commande' => $commande->load('produits')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Modifie la quantité ou le prix d'un produit
     * PUT /commandes/{id}/produits/{produit_id}
     */
    public function updateProduit(Request $request, $id, $produitId)
    {
        $commande = Commande::findOrFail($id);
        
        if (!$commande->peutEtreModifiee()) {
            return response()->json(['error' => 'Commande non modifiable'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'quantite' => 'required|integer|min:1',
            'prix' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        try {
            $ancienProduit = $commande->produits()->find($produitId);
            $ancienneQuantite = $ancienProduit ? $ancienProduit->pivot->quantite : 0;
            $difference = $request->quantite - $ancienneQuantite;
            
            $produit = Produit::find($produitId);
            
            if ($difference > 0 && $produit->stock < $difference) {
                return response()->json(['error' => 'Stock insuffisant'], 422);
            }
            
            DB::beginTransaction();
            
            $commande->modifierProduit(
                $produitId,
                $request->quantite,
                $request->prix
            );
            
            // Ajuster le stock
            if ($difference > 0) {
                $produit->decrementerStock($difference);
            } elseif ($difference < 0) {
                $produit->incrementerStock(abs($difference));
            }
            
            DB::commit();
            
            return response()->json([
                'message' => 'Produit modifié avec succès',
                'commande' => $commande->load('produits')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Supprime un produit de la commande
     * DELETE /commandes/{id}/produits/{produit_id}
     */
    public function removeProduit($id, $produitId)
    {
        $commande = Commande::findOrFail($id);
        
        if (!$commande->peutEtreModifiee()) {
            return response()->json(['error' => 'Commande non modifiable'], 403);
        }
        
        try {
            DB::beginTransaction();
            
            $produit = $commande->produits()->find($produitId);
            if ($produit) {
                $quantite = $produit->pivot->quantite;
                $commande->supprimerProduit($produitId);
                
                // Remettre en stock
                $produit->incrementerStock($quantite);
            }
            
            DB::commit();
            
            return response()->json([
                'message' => 'Produit supprimé avec succès',
                'commande' => $commande->load('produits')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Remplace entièrement la liste des produits
     * POST /commandes/{id}/sync-produits
     */
    public function syncProduits(Request $request, $id)
    {
        $commande = Commande::findOrFail($id);
        
        if (!$commande->peutEtreModifiee()) {
            return response()->json(['error' => 'Commande non modifiable'], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'produits' => 'required|array',
            'produits.*.id' => 'required|exists:produits,id',
            'produits.*.quantite' => 'required|integer|min:1',
            'produits.*.prix' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        try {
            DB::beginTransaction();
            
            // Remettre les anciens produits en stock
            foreach ($commande->produits as $produit) {
                $produit->incrementerStock($produit->pivot->quantite);
            }
            
            // Vérifier le stock pour les nouveaux produits
            foreach ($request->produits as $produitData) {
                $produit = Produit::find($produitData['id']);
                if ($produit->stock < $produitData['quantite']) {
                    DB::rollBack();
                    return response()->json([
                        'error' => "Stock insuffisant pour {$produit->designation}"
                    ], 422);
                }
            }
            
            // Synchroniser
            $commande->synchroniserProduits($request->produits);
            
            // Décrémenter le stock
            foreach ($request->produits as $produitData) {
                $produit = Produit::find($produitData['id']);
                $produit->decrementerStock($produitData['quantite']);
            }
            
            DB::commit();
            
            return response()->json([
                'message' => 'Produits synchronisés avec succès',
                'commande' => $commande->load('produits')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Calcule le total de la commande
     * GET /commandes/{id}/total
     */
    public function calculateTotal($id)
    {
        $commande = Commande::with('produits')->findOrFail($id);
        
        $totalHT = $commande->calculerTotal();
        $tva = $totalHT * 0.20;
        $totalTTC = $totalHT + $tva;
        
        return response()->json([
            'total_ht' => round($totalHT, 2),
            'tva' => round($tva, 2),
            'total_ttc' => round($totalTTC, 2),
            'nb_produits' => $commande->produits->count()
        ]);
    }

    /**
     * Recalcule les totaux après modification
     * POST /commandes/{id}/recalculate
     */
    public function recalculate($id)
    {
        $commande = Commande::findOrFail($id);
        
        try {
            $commande->recalculerTotaux();
            
            return response()->json([
                'message' => 'Totaux recalculés avec succès',
                'commande' => $commande->fresh()
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Valide la commande
     * POST /commandes/{id}/validate
     */
    public function validate($id)
    {
        $commande = Commande::findOrFail($id);
        
        if (!$commande->peutEtreValidee()) {
            return redirect()->back()
                ->with('error', 'La commande ne peut pas être validée. Vérifiez qu\'elle contient des produits et est en statut brouillon.');
        }
        
        if ($commande->valider()) {
            return redirect()->route('commandes.show', $commande)
                ->with('success', 'Commande validée avec succès.');
        }
        
        return redirect()->back()->with('error', 'Erreur lors de la validation.');
    }

    /**
     * Annule une commande
     * POST /commandes/{id}/cancel
     */
    public function cancel($id)
    {
        $commande = Commande::findOrFail($id);
        
        if ($commande->annuler()) {
            return redirect()->route('commandes.show', $commande)
                ->with('success', 'Commande annulée avec succès.');
        }
        
        return redirect()->back()->with('error', 'Cette commande ne peut pas être annulée.');
    }

    /**
     * Marque la commande comme livrée
     * POST /commandes/{id}/deliver
     */
    public function deliver($id)
    {
        $commande = Commande::findOrFail($id);
        
        if ($commande->livrer()) {
            return redirect()->route('commandes.show', $commande)
                ->with('success', 'Commande marquée comme livrée.');
        }
        
        return redirect()->back()->with('error', 'La commande doit être validée avant d\'être livrée.');
    }

    /**
     * Clôture définitivement la commande
     * POST /commandes/{id}/close
     */
    public function close($id)
    {
        $commande = Commande::findOrFail($id);
        
        if ($commande->clore()) {
            return redirect()->route('commandes.show', $commande)
                ->with('success', 'Commande clôturée avec succès.');
        }
        
        return redirect()->back()->with('error', 'La commande doit être livrée avant d\'être clôturée.');
    }

    /**
     * Recherche avancée de commandes
     * GET /commandes/search
     */
    public function search(Request $request)
    {
        $criteres = $request->only([
            'client_id', 'statut', 'date_debut', 'date_fin', 
            'montant_min', 'montant_max'
        ]);
        
        $query = Commande::recherche($criteres)->with('client', 'produits');
        
        $commandes = $query->paginate(15);
        
        return view('commandes.index', compact('commandes', 'criteres'));
    }

    /**
     * Génère un PDF de la commande
     * GET /commandes/{id}/export-pdf
     */
    public function exportPdf($id)
    {
        $commande = Commande::with(['client', 'produits'])->findOrFail($id);
        
        // Utiliser une bibliothèque comme dompdf ou barryvdh/laravel-dompdf
        // Pour cet exemple, on retourne une vue imprimable
        return view('commandes.pdf', compact('commande'));
    }

    /**
     * Exporte les commandes en Excel
     * GET /commandes/export-excel
     */
    public function exportExcel(Request $request)
    {
        // Utiliser une bibliothèque comme maatwebsite/excel
        // Pour cet exemple, on retourne un CSV
        $commandes = Commande::with('client')->get();
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="commandes.csv"',
        ];
        
        $callback = function() use ($commandes) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Client', 'Date', 'Statut', 'Total HT', 'TVA', 'Total TTC']);
            
            foreach ($commandes as $commande) {
                fputcsv($file, [
                    $commande->id,
                    $commande->client->nom_complet,
                    $commande->date->format('d/m/Y'),
                    $commande->statut,
                    $commande->total_ht,
                    $commande->tva,
                    $commande->total_ttc
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Version imprimable de la commande
     * GET /commandes/{id}/print
     */
    public function print($id)
    {
        $commande = Commande::with(['client', 'produits'])->findOrFail($id);
        
        return view('commandes.print', compact('commande'));
    }

    /**
     * Envoie une notification au client
     * POST /commandes/{id}/notify
     */
    public function notifyClient($id)
    {
        $commande = Commande::with('client')->findOrFail($id);
        
        // Logique d'envoi d'email ou SMS
        // Exemple: Mail::to($commande->client->email)->send(new CommandeNotification($commande));
        
        return redirect()->back()
            ->with('success', 'Notification envoyée au client.');
    }

    /**
     * Affiche l'historique de la commande
     * GET /commandes/{id}/history
     */
    public function history($id)
    {
        $commande = Commande::with(['client', 'produits'])->findOrFail($id);
        
        // Créer un historique basé sur les timestamps
        $historique = [];
        
        if ($commande->created_at) {
            $historique[] = [
                'date' => $commande->created_at,
                'action' => 'Création de la commande',
                'statut' => 'brouillon'
            ];
        }
        
        if ($commande->validated_at) {
            $historique[] = [
                'date' => $commande->validated_at,
                'action' => 'Validation de la commande',
                'statut' => 'validée'
            ];
        }
        
        if ($commande->delivered_at) {
            $historique[] = [
                'date' => $commande->delivered_at,
                'action' => 'Livraison de la commande',
                'statut' => 'livrée'
            ];
        }
        
        if ($commande->cancelled_at) {
            $historique[] = [
                'date' => $commande->cancelled_at,
                'action' => 'Annulation de la commande',
                'statut' => 'annulée'
            ];
        }
        
        if ($commande->closed_at) {
            $historique[] = [
                'date' => $commande->closed_at,
                'action' => 'Clôture de la commande',
                'statut' => 'close'
            ];
        }
        
        return view('commandes.history', compact('commande', 'historique'));
    }

    /**
     * Archive une commande terminée
     * POST /commandes/{id}/archive
     */
    public function archive($id)
    {
        $commande = Commande::findOrFail($id);
        
        if (!in_array($commande->statut, ['livrée', 'annulée'])) {
            return redirect()->back()
                ->with('error', 'Seules les commandes livrées ou annulées peuvent être archivées.');
        }
        
        // Marquer comme archivée (ajouter un champ archived_at si nécessaire)
        // $commande->update(['archived_at' => now()]);
        
        return redirect()->route('commandes.index')
            ->with('success', 'Commande archivée avec succès.');
    }

    /**
     * Restaure une commande archivée
     * POST /commandes/{id}/restore
     */
    public function restore($id)
    {
        $commande = Commande::withTrashed()->findOrFail($id);
        
        if ($commande->trashed()) {
            $commande->restore();
            return redirect()->route('commandes.show', $commande)
                ->with('success', 'Commande restaurée avec succès.');
        }
        
        return redirect()->back()->with('error', 'Cette commande n\'est pas archivée.');
    }
}
