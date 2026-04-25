<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;

class CommandeController extends Controller
{
    public function index(Request $request)
    {
        $query = Commande::query();

        if ($request->date_commande) {
            $query->whereDate('date_commande', $request->date_commande);
        }

        if ($request->statut && $request->statut != 'Tous les statuts') {
            $query->where('statut', $request->statut);
        }

        if ($request->fournisseur && $request->fournisseur != 'Tous les fournisseurs') {
            $query->where('fournisseur', $request->fournisseur);
        }

        $commandes = $query->get();

        return view('commandes', compact('commandes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|string|max:255',
            'date_commande' => 'required|date',
            'fournisseur' => 'required|string|max:255',
            'produit' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'quantite' => 'required|numeric|min:1',
            'unite' => 'required|string|max:50',
            'prix_unitaire' => 'required|numeric|min:0',
            'date_livraison' => 'required|date',
            'statut' => 'required|in:En attente,Confirmée,En préparation,En stock,Sortie pour livraison,Livrée,Annulée',
        ]);

        Commande::create([
            'numero' => $request->numero,
            'date_commande' => $request->date_commande,
            'fournisseur' => $request->fournisseur,
            'produit' => $request->produit,
            'designation' => $request->designation,
            'quantite' => $request->quantite,
            'unite' => $request->unite,
            'prix_unitaire' => $request->prix_unitaire,
            'montant_total' => $request->quantite * $request->prix_unitaire,
            'date_livraison' => $request->date_livraison,
            'statut' => $request->statut,
        ]);

        return redirect('/commandes')->with('success', 'Commande ajoutée avec succès');
    }

    public function edit($id)
    {
        $commande = Commande::findOrFail($id);
        return view('modifier-commande', compact('commande'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'numero' => 'required|string|max:255',
            'date_commande' => 'required|date',
            'fournisseur' => 'required|string|max:255',
            'produit' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'quantite' => 'required|numeric|min:1',
            'unite' => 'required|string|max:50',
            'prix_unitaire' => 'required|numeric|min:0',
            'date_livraison' => 'required|date',
            'statut' => 'required|in:En attente,Confirmée,En préparation,En stock,Sortie pour livraison,Livrée,Annulée',
        ]);

        $commande = Commande::findOrFail($id);

        $commande->update([
            'numero' => $request->numero,
            'date_commande' => $request->date_commande,
            'fournisseur' => $request->fournisseur,
            'produit' => $request->produit,
            'designation' => $request->designation,
            'quantite' => $request->quantite,
            'unite' => $request->unite,
            'prix_unitaire' => $request->prix_unitaire,
            'montant_total' => $request->quantite * $request->prix_unitaire,
            'date_livraison' => $request->date_livraison,
            'statut' => $request->statut,
        ]);

        return redirect('/commandes')->with('success', 'Commande modifiée avec succès');
    }

    public function destroy($id)
    {
        $commande = Commande::findOrFail($id);
        $commande->delete();

        return redirect('/commandes')->with('success', 'Commande supprimée avec succès');
    }

    public function details($id)
    {
        $commande = Commande::findOrFail($id);
        return view('details-commande', compact('commande'));
    }
}