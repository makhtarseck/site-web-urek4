<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('demandes_logements', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone');
            $table->string('email')->unique();
            $table->string('commune');
            $table->enum('niveau', ['L1', 'L2', 'L3', 'M1', 'M2', 'DR']);
            $table->string('faculte');
            $table->string('departement');
            $table->boolean('famille_dakar')->default(false);
            $table->string('lieu_famille')->nullable();
            $table->boolean('est_loge')->default(false);
            $table->text('commentaire')->nullable();
            $table->enum('statut', ['en_attente', 'contacte', 'aide', 'archive'])->default('en_attente');
            $table->text('notes_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('demandes_logements');
    }
};
