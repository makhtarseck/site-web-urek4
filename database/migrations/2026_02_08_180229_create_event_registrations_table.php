<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, confirmed, cancelled
            $table->integer('guests_count')->default(1);
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['event_id', 'student_id']); // Éviter les doublons
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};