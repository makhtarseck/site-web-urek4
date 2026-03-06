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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone')->unique();
            $table->string('email')->unique();
            $table->enum('faculty', [
                'Médecine', 
                'Droit', 
                'Sciences', 
                'Lettres et Sciences Humaines', 
                'Sciences Economiques', 
                'Ingénierie',
                'Institut Supérieur',
                'Autre'
            ]);
            $table->string('institution')->default('UCAD'); // UCAD par défaut
            $table->integer('year_of_study'); // 1, 2, 3, etc.
            $table->boolean('needs_housing')->default(false);
            $table->text('current_address')->nullable();
            $table->text('special_needs')->nullable(); // Besoins particuliers
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->string('verification_token')->nullable();
            $table->timestamps();
            $table->softDeletes(); // Pour archiver plutôt que supprimer
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};