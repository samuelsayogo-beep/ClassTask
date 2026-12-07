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

class GuruProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_view_and_export_student_progress_for_assigned_subject(): void
    {
        [$guru, $subject, $siswa] = $this->createSubjectWithStudent();

        $firstAssignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Tugas 1',
            'max_score' => 100,
        ]);
        $secondAssignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Tugas 2',
            'max_score' => 100,
        ]);
        Submission::create([
            'assignment_id' => $firstAssignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Jawaban.',
            'submitted_at' => now(),
        ]);

        $this->actingAs($guru)
            ->get(route('guru.subjects.progress', $subject->id))
            ->assertStatus(200)
            ->assertSee('Rekap Siswa')
            ->assertSee($siswa->name)
            ->assertSee('1')
            ->assertSee('50%')
            ->assertSee('Export Excel');

        $this->actingAs($guru)
            ->get(route('guru.subjects.progress.export', $subject->id))
            ->assertStatus(200);
    }

    public function test_guru_cannot_view_progress_for_other_teachers_subject(): void
    {
        [$guru, $subject] = $this->createSubjectWithStudent();
        $otherGuru = User::factory()->create(['role' => 'guru', 'school_id' => $subject->classroom->school_id]);

        $this->actingAs($otherGuru)
            ->get(route('guru.subjects.progress', $subject->id))
            ->assertNotFound();
    }

    private function createSubjectWithStudent(): array
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-1', 'join_code' => 'CLS123']);
        $subject = Subject::create(['classroom_id' => $classroom->id, 'name' => 'Matematika', 'join_code' => 'SUB999']);
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id]);
        $guru->subjects()->attach($subject->id);
        $siswa = User::factory()->create(['role' => 'siswa', 'school_id' => $school->id, 'classroom_id' => $classroom->id]);

        return [$guru, $subject, $siswa];
    }
}
