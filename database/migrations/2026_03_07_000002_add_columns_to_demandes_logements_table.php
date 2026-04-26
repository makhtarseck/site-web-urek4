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
        Schema::table('demandes_logements', function (Blueprint $table) {
            $table->string('budget_range')->nullable()->after('departement');
            $table->string('preferred_area')->nullable()->after('budget_range');
            $table->string('status')->default('pending')->after('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('demandes_logements', function (Blueprint $table) {
            $table->dropColumn(['budget_range', 'preferred_area', 'status']);
        });
    }
};
