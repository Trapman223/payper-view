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
        Schema::create('transaction', function (Blueprint $table) {
            $table->id(); // Creates a bigint unsigned primary key
            $table->decimal('montant', 8, 2);
            $table->foreignId('utilisateur_id')->constrained('utilisateur')->onDelete('cascade');
            $table->foreignId('video_id')->constrained('video')->onDelete('cascade');
            $table->enum('statut', ['Active', 'Inactive'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction');
    }
};
