<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Trigger MySQL mencatat perubahan nilai supaya riwayat nilai tetap utuh walau update dari mana pun.
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('
            CREATE TRIGGER trg_submissions_score_log
            AFTER UPDATE ON submissions
            FOR EACH ROW
            BEGIN
                IF NOT (OLD.score <=> NEW.score) THEN
                    INSERT INTO submission_logs (
                        submission_id,
                        old_score,
                        new_score,
                        changed_at,
                        created_at,
                        updated_at
                    ) VALUES (
                        NEW.id,
                        OLD.score,
                        NEW.score,
                        NOW(),
                        NOW(),
                        NOW()
                    );
                END IF;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_submissions_score_log');
    }
};
