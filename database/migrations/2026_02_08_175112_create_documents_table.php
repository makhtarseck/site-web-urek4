<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path'); // Chemin du fichier
            $table->string('file_name'); // Nom original du fichier
            $table->string('file_size'); // Taille en format lisible
            $table->string('file_type'); // pdf, doc, ppt, etc.
            $table->enum('category', ['Cours', 'TD', 'TP', 'Examen', 'Correction', 'Autre']);
            $table->enum('faculty', [
                'Médecine', 
                'Droit', 
                'Sciences', 
                'Lettres', 
                'Sciences Economiques', 
                'Ingénierie',
                'Toutes'
            ]);
            $table->integer('year'); // Année académique
            $table->string('subject'); // Matière
            $table->string('teacher')->nullable(); // Enseignant
            $table->integer('download_count')->default(0);
            $table->decimal('average_rating', 3, 2)->nullable(); // Note moyenne
            $table->boolean('is_approved')->default(false);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};