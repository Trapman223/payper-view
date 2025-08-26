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
        Schema::create('serie', function (Blueprint $table) {
            $table->id();
            $table->foreignId('videoID')->constrained('video')->onDelete('cascade');
            $table->string("titre");
            $table->longText("pathImage");
            $table->string("courteDescription")->nullable();
            $table->string("description")->nullable();
            $table->integer("saison")->nullable();
            $table->integer("episode")->nullable();
            $table->time("dure")->nullable();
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
        Schema::dropIfExists('serie');
    }
};
