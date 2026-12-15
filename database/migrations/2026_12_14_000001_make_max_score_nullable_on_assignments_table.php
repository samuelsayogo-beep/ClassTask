<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Materi tidak memiliki poin maksimal, jadi max_score perlu bisa null.
        Schema::table('assignments', function (Blueprint $table) {
            $table->unsignedInteger('max_score')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('assignments')->whereNull('max_score')->update(['max_score' => 100]);

        Schema::table('assignments', function (Blueprint $table) {
            $table->unsignedInteger('max_score')->nullable(false)->default(100)->change();
        });
    }
};
