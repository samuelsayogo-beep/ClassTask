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
        // Fitur tahun ajaran dihapus, tabel baru ini tidak dipakai lagi.
        Schema::dropIfExists('academic_years');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }
};
