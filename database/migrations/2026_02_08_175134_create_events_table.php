<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['Conférence', 'Atelier', 'Rencontre', 'Social', 'Culturel', 'Sportif']);
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->string('location');
            $table->string('address')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('capacity')->nullable(); // Nombre max de participants
            $table->integer('registered_count')->default(0);
            $table->string('photo')->nullable(); // Photo de couverture
            $table->boolean('is_published')->default(false);
            $table->boolean('requires_registration')->default(false);
            $table->json('gallery')->nullable(); // Galerie photos JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};