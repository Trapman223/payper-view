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
        Schema::create('historique_achats', function (Blueprint $table) {
            $table->id();
            $table->decimal('montant', 8, 2);
            $table->foreignId('utilisateurID')->constrained('utilisateur')->onDelete('cascade');
            $table->foreignId('videoID')->constrained('video')->onDelete('cascade');
            $table->enum('statut', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique_achats');
    }
};
