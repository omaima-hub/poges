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
    Schema::create('fournisseurs', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->string('contact');
        $table->string('telephone');
        $table->string('email')->nullable();
        $table->string('adresse')->nullable();
        $table->string('ville');
        $table->string('type_produit')->nullable();
        $table->string('ice')->nullable(); // ICE / RC / IF
        $table->string('statut')->default('Actif');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
