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
        Schema::create('video', function (Blueprint $table) {
            $table->id();
            $table->string("titre");
            $table->text("description")->nullable();
            $table->text("courtDescription")->nullable();
            $table->enum('categorie', ['film', 'serie','evenement'])->default('film');
            $table->float("prix");
            $table->string("saison")->nullable();
            $table->string("pathImage");
            $table->string("type");
            $table->string("annee");
            $table->string("auteur");
            $table->enum('statut', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video');
    }
};
