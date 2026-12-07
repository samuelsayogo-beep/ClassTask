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
        if (! Schema::hasColumn('subjects', 'join_code')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->string('join_code', 6)->nullable()->unique();
            });
        }

        if (! Schema::hasColumn('subject_teacher', 'subject_id')) {
            Schema::table('subject_teacher', function (Blueprint $table) {
                $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('assignments', 'subject_id')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
                $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->dateTime('deadline')->nullable();
                $table->unsignedInteger('max_score')->default(100);
            });
        }

        if (! Schema::hasColumn('submissions', 'assignment_id')) {
            Schema::table('submissions', function (Blueprint $table) {
                $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
                $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
                $table->text('answer')->nullable();
                $table->string('file_path')->nullable();
                $table->unsignedInteger('score')->nullable();
                $table->text('feedback')->nullable();
                $table->timestamp('submitted_at')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('submissions', 'assignment_id')) {
            Schema::table('submissions', function (Blueprint $table) {
                $table->dropConstrainedForeignId('assignment_id');
                $table->dropConstrainedForeignId('student_id');
                $table->dropColumn(['answer', 'file_path', 'score', 'feedback', 'submitted_at']);
            });
        }

        if (Schema::hasColumn('assignments', 'subject_id')) {
            Schema::table('assignments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('subject_id');
                $table->dropConstrainedForeignId('teacher_id');
                $table->dropColumn(['title', 'description', 'deadline', 'max_score']);
            });
        }

        if (Schema::hasColumn('subject_teacher', 'subject_id')) {
            Schema::table('subject_teacher', function (Blueprint $table) {
                $table->dropConstrainedForeignId('subject_id');
                $table->dropConstrainedForeignId('teacher_id');
            });
        }

        if (Schema::hasColumn('subjects', 'join_code')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->dropUnique(['join_code']);
                $table->dropColumn('join_code');
            });
        }
    }
};
