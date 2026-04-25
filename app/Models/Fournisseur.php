<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    protected $fillable = [
        'nom',
        'contact',
        'telephone',
        'email',
        'adresse',
        'ville',
        'type_produit',
        'ice',
        'rc',
        'statut',
        
    ];
}