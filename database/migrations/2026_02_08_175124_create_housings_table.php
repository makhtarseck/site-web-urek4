<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('housing', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['Chambre', 'Studio', 'Appartement', 'Maison', 'Colocation']);
            $table->decimal('price', 10, 2);
            $table->string('location'); // Quartier/Adresse
            $table->string('city')->default('Dakar');
            $table->json('facilities')->nullable(); // JSON: {wifi: true, eau: true, etc.}
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_email')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->date('available_from')->nullable();
            $table->integer('view_count')->default(0);
            $table->json('photos')->nullable(); // Tableau JSON des chemins photos
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('housing');
    }
};