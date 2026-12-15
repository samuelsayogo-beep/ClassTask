<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rayons', function (Blueprint $table) {
            // Kode unik dipakai siswa/guru untuk masuk ke rayon, mirip kode kelas.
            $table->string('kode', 6)->nullable()->unique()->after('name');
        });

        // Rayon lama tetap bisa dipakai dengan kode yang dibuat otomatis.
        foreach (DB::table('rayons')->whereNull('kode')->get() as $rayon) {
            do {
                $kode = Str::upper(Str::random(6));
            } while (DB::table('rayons')->where('kode', $kode)->exists());

            DB::table('rayons')->where('id', $rayon->id)->update(['kode' => $kode]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rayons', function (Blueprint $table) {
            $table->dropUnique(['kode']);
            $table->dropColumn('kode');
        });
    }
};
