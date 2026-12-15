<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruGradingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_grade_submission_with_letter_and_sign(): void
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

        $guru = User::factory()->create([
            'role' => 'guru',
            'school_id' => $school->id,
        ]);
        $guru->subjects()->attach($subject->id);

        $siswa = User::factory()->create([
            'role' => 'siswa',
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
        ]);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Latihan Aljabar',
            'deadline' => now()->addDay(),
        ]);

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Jawaban lengkap.',
            'submitted_at' => now(),
        ]);

        $this->actingAs($guru)
            ->patch(route('guru.submissions.grade', $submission->id), [
                'score' => 'a+',
                'feedback' => 'Sangat baik.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Nilai dan masukan berhasil disimpan!');

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'score' => 'A+',
            'feedback' => 'Sangat baik.',
        ]);
    }
}
