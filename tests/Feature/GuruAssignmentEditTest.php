<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruAssignmentEditTest extends TestCase
{
    use RefreshDatabase;

    private function createSubjectWithTeacher(School $school, Classroom $classroom, User $guru): Subject
    {
        $subject = Subject::create([
            'classroom_id' => $classroom->id,
            'name' => 'Matematika',
            'join_code' => 'SUB999',
        ]);

        $guru->subjects()->attach($subject->id);

        return $subject;
    }

    private function createUserWithRole(string $role, School $school, ?Classroom $classroom = null): User
    {
        return User::factory()->create([
            'role' => $role,
            'school_id' => $school->id,
            'classroom_id' => $classroom?->id,
        ]);
    }

    public function test_guru_can_open_edit_modal_and_update_assignment(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $guru = $this->createUserWithRole('guru', $school);
        $subject = $this->createSubjectWithTeacher($school, $classroom, $guru);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Latihan Fungsi Kuadrat',
            'description' => 'Kerjakan soal nomor 1 sampai 5.',
            'deadline' => '2026-12-05 10:00:00',
            'max_score' => 100,
        ]);

        $this->actingAs($guru)
            ->get(route('guru.subjects.show', $subject->id))
            ->assertOk()
            ->assertSee('data-bs-target="#editAssignmentModal'.$assignment->id.'"', false)
            ->assertSee('id="editAssignmentModal'.$assignment->id.'"', false)
            ->assertSee(route('guru.assignments.update', $assignment->id), false);

        $this->actingAs($guru)
            ->patch(route('guru.assignments.update', $assignment->id), [
                'title' => 'Latihan Fungsi Kuadrat Revisi',
                'description' => 'Kerjakan soal nomor 1 sampai 10.',
                'deadline' => '2026-12-10T15:30',
                'max_score' => 90,
                '_editing' => (string) $assignment->id,
            ])
            ->assertRedirect(route('guru.subjects.show', $subject->id))
            ->assertSessionHas('success', 'Tugas berhasil diperbarui!');

        $assignment->refresh();

        $this->assertSame('Latihan Fungsi Kuadrat Revisi', $assignment->title);
        $this->assertSame('Kerjakan soal nomor 1 sampai 10.', $assignment->description);
        $this->assertNull($assignment->max_score);
        $this->assertSame('2026-12-10 15:30', $assignment->deadline?->format('Y-m-d H:i'));
    }

    public function test_guru_can_reopen_expired_assignment_by_updating_deadline_only(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $guru = $this->createUserWithRole('guru', $school);
        $subject = $this->createSubjectWithTeacher($school, $classroom, $guru);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Latihan Fungsi Kuadrat',
            'description' => 'Kerjakan soal nomor 1 sampai 5.',
            'deadline' => now()->subDay(),
        ]);

        $this->actingAs($guru)
            ->get(route('guru.subjects.show', $subject->id))
            ->assertOk()
            ->assertSee('data-bs-target="#extendDeadlineModal'.$assignment->id.'"', false)
            ->assertSee('id="extendDeadlineModal'.$assignment->id.'"', false);

        $newDeadline = now()->addDays(3)->startOfMinute();

        $this->actingAs($guru)
            ->patch(route('guru.assignments.deadline', $assignment->id), [
                'deadline' => $newDeadline->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('guru.subjects.show', $subject->id))
            ->assertSessionHas('success', 'Tenggat tugas berhasil diperbarui!');

        $assignment->refresh();

        $this->assertSame($newDeadline->format('Y-m-d H:i'), $assignment->deadline?->format('Y-m-d H:i'));
        $this->assertSame('Latihan Fungsi Kuadrat', $assignment->title);
        $this->assertSame('Kerjakan soal nomor 1 sampai 5.', $assignment->description);
    }

    public function test_guru_cannot_edit_assignment_of_subject_they_are_not_assigned_to(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $owner = $this->createUserWithRole('guru', $school);
        $otherGuru = $this->createUserWithRole('guru', $school);
        $subject = $this->createSubjectWithTeacher($school, $classroom, $owner);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $owner->id,
            'title' => 'Latihan Fungsi Kuadrat',
            'description' => 'Kerjakan soal nomor 1 sampai 5.',
            'max_score' => 100,
        ]);

        $this->actingAs($otherGuru)
            ->patch(route('guru.assignments.update', $assignment->id), [
                'title' => 'Judul Tidak Sah',
                'description' => 'Tidak boleh diubah.',
                'max_score' => 50,
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('assignments', [
            'id' => $assignment->id,
            'title' => 'Latihan Fungsi Kuadrat',
            'max_score' => 100,
        ]);
    }

    public function test_update_assignment_requires_valid_title(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $guru = $this->createUserWithRole('guru', $school);
        $subject = $this->createSubjectWithTeacher($school, $classroom, $guru);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Latihan Fungsi Kuadrat',
            'max_score' => 100,
        ]);

        $this->actingAs($guru)
            ->from(route('guru.subjects.show', $subject->id))
            ->patch(route('guru.assignments.update', $assignment->id), [
                'title' => 'ab',
                'description' => 'Judul terlalu pendek.',
                'max_score' => 100,
                '_editing' => (string) $assignment->id,
            ])
            ->assertRedirect(route('guru.subjects.show', $subject->id))
            ->assertSessionHasErrors('title');

        $this->assertSame('Latihan Fungsi Kuadrat', $assignment->refresh()->title);
    }
}
