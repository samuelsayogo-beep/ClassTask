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
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'tempat_lahir')) {
                $table->string('tempat_lahir')->nullable();
            }
            if (! Schema::hasColumn('users', 'tanggal_lahir')) {
                $table->date('tanggal_lahir')->nullable();
            }
            if (! Schema::hasColumn('users', 'angkatan')) {
                $table->string('angkatan', 30)->nullable();
            }
            if (! Schema::hasColumn('users', 'no_telp')) {
                $table->string('no_telp', 30)->nullable();
            }
            if (! Schema::hasColumn('users', 'nis')) {
                $table->string('nis', 50)->nullable();
            }
            if (! Schema::hasColumn('users', 'rayon')) {
                $table->string('rayon', 100)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = ['tempat_lahir', 'tanggal_lahir', 'angkatan', 'no_telp', 'nis', 'rayon'];
            $existing = array_filter($columns, fn (string $col) => Schema::hasColumn('users', $col));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
