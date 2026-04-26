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
        Schema::table('bureau_members', function (Blueprint $table) {
            $table->string('level')->nullable()->after('faculty'); // L1, L2, L3, M1, etc.
            $table->string('commune')->nullable()->after('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bureau_members', function (Blueprint $table) {
            $table->dropColumn(['level', 'commune']);
        });
    }
};