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
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('email');
            $table->string('telephone')->nullable();
            $table->date('date_inscription');
            $table->enum('statut', ['en-attente', 'validee', 'dossier-incomplet', 'annulee'])
                  ->default('en-attente');
            $table->boolean('est_prioritaire')->default(false);
            $table->timestamps();
            
            // Index pour améliorer les performances de recherche
            $table->index(['nom', 'email']);
            $table->index('statut');
            $table->index('est_prioritaire');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
