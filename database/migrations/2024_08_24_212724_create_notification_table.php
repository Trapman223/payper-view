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
        Schema::create('notification', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // ID de l'utilisateur qui reçoit la notification
            $table->string('type'); // Type de notification (par exemple, 'message', 'alert')
            $table->text('data'); // Données associées à la notification
            $table->timestamp('read_at')->nullable(); // Timestamp pour marquer la notification comme lue
            $table->timestamps();

            // Clé étrangère
            $table->foreign('user_id')->references('id')->on('utilisateur')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notification');
    }
};
