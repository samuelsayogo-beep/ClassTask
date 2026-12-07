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

class SiswaAssignmentDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignment_list_links_to_detail_and_detail_shows_attachment_and_submission_form(): void
    {
        [$siswa, $assignment] = $this->createSiswaWithAssignment();

        $this->actingAs($siswa)
            ->get(route('siswa.subjects.show', $assignment->subject_id))
            ->assertOk()
            ->assertSee('Menulis Esai Pendidikan')
            ->assertSee('Detail')
            ->assertDontSee('Kumpulkan Tugas');

        $this->actingAs($siswa)
            ->get(route('siswa.assignments.show', $assignment->id))
            ->assertOk()
            ->assertSee('Menulis Esai Pendidikan')
            ->assertSee('Minimal 300 kata.')
            ->assertSee('Lampiran Soal')
            ->assertSee(route('attachments.assignment', $assignment->id), false)
            ->assertSee('Kumpulkan Tugas');
    }

    public function test_teacher_correction_shows_assignment_and_submission_attachments(): void
    {
        [$siswa, $assignment, $guru] = $this->createSiswaWithAssignment();

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Ini adalah esai pendidikan saya.',
            'file_path' => 'https://example.com/jawaban.pdf',
            'submitted_at' => now(),
        ]);

        $this->actingAs($guru)
            ->get(route('guru.assignments.show', $assignment->id))
            ->assertOk()
            ->assertSee('Koreksi')
            ->assertSee('Lampiran Soal')
            ->assertSee('Lampiran Jawaban')
            ->assertSee('Buka lampiran soal')
            ->assertSee('Buka lampiran jawaban')
            ->assertSee(route('attachments.assignment', $assignment->id), false)
            ->assertSee(route('attachments.submission', $submission->id), false);
    }

    /**
     * @return array{0: User, 1: Assignment, 2: User}
     */
    private function createSiswaWithAssignment(): array
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);
        $subject = Subject::create([
            'classroom_id' => $classroom->id,
            'name' => 'Bahasa Indonesia',
            'join_code' => 'IND456',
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
            'title' => 'Menulis Esai Pendidikan',
            'description' => 'Minimal 300 kata.',
            'max_score' => 100,
            'attachment_path' => 'https://example.com/soal.pdf',
            'assignment_type' => 'tugas',
        ]);

        return [$siswa, $assignment, $guru];
    }
}
