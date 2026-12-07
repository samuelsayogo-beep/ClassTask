<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\SubmissionLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class SubmissionScoreTriggerTest extends TestCase
{
    use RefreshDatabase;

    public function test_giving_score_creates_submission_log_when_mysql_trigger_is_supported(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Trigger MySQL hanya diuji pada koneksi MySQL; phpunit memakai SQLite in-memory.');
        }

        [$guru, $submission] = $this->createSubmissionWithScore(null);
        $before = SubmissionLog::count();

        $this->actingAs($guru)
            ->patch(route('guru.submissions.grade', $submission->id), [
                'score' => 95,
                'feedback' => 'Bagus!',
            ])
            ->assertRedirect(route('guru.subjects.show', $submission->assignment->subject_id));

        $this->assertSame($before + 1, SubmissionLog::count());
        $this->assertDatabaseHas('submission_logs', [
            'submission_id' => $submission->id,
            'old_score' => null,
            'new_score' => 95,
        ]);
    }

    public function test_failed_transaction_rolls_back_score_change(): void
    {
        [$guru, $submission] = $this->createSubmissionWithScore(null);
        $beforeLogs = SubmissionLog::count();

        Submission::updating(function () {
            throw new RuntimeException('Simulasi kegagalan transaksi.');
        });

        $this->actingAs($guru)
            ->from(route('guru.subjects.show', $submission->assignment->subject_id))
            ->patch(route('guru.submissions.grade', $submission->id), [
                'score' => 95,
                'feedback' => 'Tidak boleh tersimpan.',
            ])
            ->assertRedirect(route('guru.subjects.show', $submission->assignment->subject_id))
            ->assertSessionHas('error');

        $submission->refresh();

        $this->assertNull($submission->score);
        $this->assertNotSame('Tidak boleh tersimpan.', $submission->feedback);
        $this->assertSame($beforeLogs, SubmissionLog::count());
    }

    private function createSubmissionWithScore(?int $score): array
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);
        $subject = Subject::create([
            'classroom_id' => $classroom->id,
            'name' => 'Matematika',
            'join_code' => 'SUB999',
        ]);

        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id]);
        $guru->subjects()->attach($subject->id);

        $siswa = User::factory()->create([
            'role' => 'siswa',
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
        ]);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Tugas Nilai',
            'description' => 'Kumpulkan.',
            'max_score' => 100,
        ]);

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Jawaban siswa.',
            'score' => $score,
            'submitted_at' => now(),
        ]);

        return [$guru, $submission];
    }
}
