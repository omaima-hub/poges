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
    Schema::create('ventes', function (Blueprint $table) {
        $table->id();
        $table->string('numero');
        $table->date('date_vente');
        $table->string('client');
        $table->string('produit');
        $table->integer('quantite');
        $table->decimal('prix_vente', 10, 2);
        $table->decimal('montant_total', 10, 2);
        $table->string('mode_paiement')->nullable();
        $table->string('statut');
        $table->text('observation')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};
