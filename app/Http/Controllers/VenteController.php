<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vente;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class VenteController extends Controller
{
    public function index(Request $request)
    {
        $query = Vente::query();

        if ($request->client) {
            $query->where('client', 'like', '%' . $request->client . '%');
        }

        if ($request->statut) {
            $query->where('statut', $request->statut);
        }

        $ventes = $query->get();

        $totalJour = Vente::whereDate('date_vente', Carbon::today())->sum('montant_total');

        $totalMois = Vente::whereMonth('date_vente', Carbon::now()->month)
            ->whereYear('date_vente', Carbon::now()->year)
            ->sum('montant_total');

        return view('ventes', compact('ventes', 'totalJour', 'totalMois'));
    }

    private function getUniteByProduit($produit)
    {
        if ($produit === 'Rouleaux plastique' || $produit === 'Film plastique') {
            return 'kg';
        }

        if ($produit === 'Cartons') {
            return 'carton';
        }

        if ($produit === 'Ruban adhésif') {
            return 'rouleau';
        }

        if ($produit === 'Sac plastiques') {
            return 'unité';
        }

        return null;
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|string|max:255',
            'date_vente' => 'required|date',
            'client' => 'required|string|max:255',
            'produit' => 'required|string|max:255',
            'quantite' => 'required|numeric|min:1',
            'prix_vente' => 'required|numeric|min:0',
            'mode_reglement' => 'required|in:Espèces,Chèque,Virement',
            'delai_paiement' => 'nullable|in:Comptant,30 jours,60 jours,90 jours,120 jours',
            'statut' => 'required|in:En cours,Validée,Livrée,Payée,Annulée',
            'observation' => 'nullable|string',
        ]);

        $delaiPaiement = $request->mode_reglement === 'Espèces'
            ? 'Comptant'
            : $request->delai_paiement;

        if ($request->mode_reglement !== 'Espèces' && !$delaiPaiement) {
            return back()
                ->withErrors(['delai_paiement' => 'Le délai de paiement est obligatoire pour Chèque ou Virement.'])
                ->withInput();
        }

        Vente::create([
            'numero' => $request->numero,
            'date_vente' => $request->date_vente,
            'client' => $request->client,
            'produit' => $request->produit,
            'quantite' => $request->quantite,
            'unite' => $this->getUniteByProduit($request->produit),
            'prix_vente' => $request->prix_vente,
            'montant_total' => $request->quantite * $request->prix_vente,
            'mode_reglement' => $request->mode_reglement,
            'delai_paiement' => $delaiPaiement,
            'statut' => $request->statut,
            'observation' => $request->observation,
        ]);

        return redirect('/ventes')->with('success', 'Vente ajoutée avec succès');
    }

    public function edit($id)
    {
        $vente = Vente::findOrFail($id);
        return view('modifier-vente', compact('vente'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'numero' => 'required|string|max:255',
            'date_vente' => 'required|date',
            'client' => 'required|string|max:255',
            'produit' => 'required|string|max:255',
            'quantite' => 'required|numeric|min:1',
            'prix_vente' => 'required|numeric|min:0',
            'mode_reglement' => 'required|in:Espèces,Chèque,Virement',
            'delai_paiement' => 'nullable|in:Comptant,30 jours,60 jours,90 jours,120 jours',
            'statut' => 'required|in:En cours,Validée,Livrée,Payée,Annulée',
            'observation' => 'nullable|string',
        ]);

        $vente = Vente::findOrFail($id);

        $delaiPaiement = $request->mode_reglement === 'Espèces'
            ? 'Comptant'
            : $request->delai_paiement;

        if ($request->mode_reglement !== 'Espèces' && !$delaiPaiement) {
            return back()
                ->withErrors(['delai_paiement' => 'Le délai de paiement est obligatoire pour Chèque ou Virement.'])
                ->withInput();
        }

        $vente->update([
            'numero' => $request->numero,
            'date_vente' => $request->date_vente,
            'client' => $request->client,
            'produit' => $request->produit,
            'quantite' => $request->quantite,
            'unite' => $this->getUniteByProduit($request->produit),
            'prix_vente' => $request->prix_vente,
            'montant_total' => $request->quantite * $request->prix_vente,
            'mode_reglement' => $request->mode_reglement,
            'delai_paiement' => $delaiPaiement,
            'statut' => $request->statut,
            'observation' => $request->observation,
        ]);

        return redirect('/ventes')->with('success', 'Vente modifiée avec succès');
    }

    public function delete($id)
    {
        Vente::findOrFail($id)->delete();
        return redirect('/ventes')->with('success', 'Vente supprimée avec succès');
    }

    public function details($id)
    {
        $vente = Vente::findOrFail($id);
        return view('details-vente', compact('vente'));
    }

    public function facture($id)
    {
        $vente = Vente::findOrFail($id);
        return view('facture-vente', compact('vente'));
    }

    public function facturePdf($id)
    {
        $vente = Vente::findOrFail($id);
        $pdf = Pdf::loadView('facture-vente', compact('vente'));

        return $pdf->download('facture-' . $vente->numero . '.pdf');
    }
}