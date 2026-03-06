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
        Schema::create('bureau_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position'); // Président, VP, Secrétaire, Trésorier, etc.
            $table->string('faculty'); // Faculté ou établissement
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('description')->nullable(); // Description du rôle
            $table->string('photo')->nullable(); // Chemin de la photo
            $table->integer('order')->default(0); // Pour trier l'affichage
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bureau_members');
    }
};