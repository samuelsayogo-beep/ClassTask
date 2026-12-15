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
        // Nilai kini fleksibel: angka, huruf (A/B/C), atau tanda +/-.
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('score', 10)->nullable()->change();
        });

        Schema::table('submission_logs', function (Blueprint $table) {
            $table->string('old_score', 10)->nullable()->change();
            $table->string('new_score', 10)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->clearNonNumericScores('submissions', 'score');
        $this->clearNonNumericScores('submission_logs', 'old_score');
        $this->clearNonNumericScores('submission_logs', 'new_score');

        Schema::table('submissions', function (Blueprint $table) {
            $table->unsignedInteger('score')->nullable()->change();
        });

        Schema::table('submission_logs', function (Blueprint $table) {
            $table->unsignedInteger('old_score')->nullable()->change();
            $table->unsignedInteger('new_score')->nullable()->change();
        });
    }

    private function clearNonNumericScores(string $table, string $column): void
    {
        DB::table($table)
            ->whereNotNull($column)
            ->orderBy('id')
            ->get()
            ->each(function (object $row) use ($table, $column): void {
                if (! is_numeric($row->{$column})) {
                    DB::table($table)->where('id', $row->id)->update([$column => null]);
                }
            });
    }
};
