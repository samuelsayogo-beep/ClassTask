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
        Schema::table('users', function (Blueprint $table) {
            // Untuk siswa: rayon yang diikuti. Untuk guru: rayon yang dibimbing.
            $table->foreignId('rayon_id')->nullable()->after('classroom_id')->constrained()->nullOnDelete();
        });

        // Sambungkan data rayon lama yang masih berupa teks nama rayon.
        foreach (DB::table('users')->whereNotNull('rayon')->get() as $user) {
            $rayonId = DB::table('rayons')->where('name', $user->rayon)->value('id');

            if ($rayonId) {
                DB::table('users')->where('id', $user->id)->update(['rayon_id' => $rayonId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rayon_id');
        });
    }
};
