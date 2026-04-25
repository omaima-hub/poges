<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fournisseur;

class FournisseurController extends Controller
{
    public function index(Request $request)
    {
        $query = Fournisseur::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nom', 'like', '%' . $request->search . '%')
                  ->orWhere('contact', 'like', '%' . $request->search . '%')
                  ->orWhere('telephone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->ville) {
            $query->where('ville', 'like', '%' . $request->ville . '%');
        }

        if ($request->statut) {
            $query->where('statut', $request->statut);
        }

        $fournisseurs = $query->get();

        return view('achats', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'required|string|max:255',
            'type_produit' => 'nullable|string|max:255',
            'ice' => 'nullable|string|max:255',
            'rc' => 'nullable|string|max:255',
            'statut' => 'required|in:Actif,Inactif',
        ]);

        Fournisseur::create([
            'nom' => $request->nom,
            'contact' => $request->contact,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'type_produit' => $request->type_produit,
            'ice' => $request->ice,
            'rc' => $request->rc,
            'statut' => $request->statut,
        ]);

        return redirect('/achats')->with('success', 'Fournisseur ajouté avec succès');
    }

    public function edit($id)
    {
        $fournisseur = Fournisseur::findOrFail($id);
        return view('modifier-fournisseur', compact('fournisseur'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'adresse' => 'nullable|string|max:255',
            'ville' => 'required|string|max:255',
            'type_produit' => 'nullable|string|max:255',
            'ice' => 'nullable|string|max:255',
            'rc' => 'nullable|string|max:255',
            'statut' => 'required|in:Actif,Inactif',
        ]);

        $fournisseur = Fournisseur::findOrFail($id);

        $fournisseur->update([
            'nom' => $request->nom,
            'contact' => $request->contact,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'type_produit' => $request->type_produit,
            'ice' => $request->ice,
            'rc' => $request->rc,
            'statut' => $request->statut,
        ]);

        return redirect('/achats')->with('success', 'Fournisseur modifié avec succès');
    }

    public function delete($id)
    {
        Fournisseur::findOrFail($id)->delete();

        return redirect('/achats')->with('success', 'Fournisseur supprimé avec succès');
    }
}