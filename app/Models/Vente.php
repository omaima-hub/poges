<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    protected $fillable = [
        'numero',
        'date_vente',
        'client',
        'produit',
        'quantite',
        'unite',
        'prix_vente',
        'montant_total',
        'mode_reglement',
        'delai_paiement',
        'statut',
        'observation',
    ];
}