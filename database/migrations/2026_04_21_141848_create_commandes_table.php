<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('commandes', function (Blueprint $table) {
        $table->id();
        $table->string('numero');
        $table->date('date_commande');
        $table->string('fournisseur');
        $table->string('produit');
        $table->integer('quantite');
        $table->decimal('prix_unitaire', 10, 2);
        $table->decimal('montant_total', 10, 2);
        $table->date('date_livraison');
        $table->string('statut');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
