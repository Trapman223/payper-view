<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evenement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('videoID')->constrained('video')->onDelete('cascade');
            $table->longText("pathImage");
            $table->date("date");
            $table->time("heureDebut");
            $table->time("heureFin");
            $table->enum('categorie', ['public', 'privee'])->default('privee');
            $table->enum('statut', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evenement');
    }
};
