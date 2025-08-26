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
        Schema::create('service_streaming', function (Blueprint $table) {
            $table->id();
            $table->binary("video_data");
            $table->integer("episode");
            $table->foreignId('videoID')->constrained('video')->onDelete('cascade');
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
        Schema::dropIfExists('service_streaming');
    }
};
