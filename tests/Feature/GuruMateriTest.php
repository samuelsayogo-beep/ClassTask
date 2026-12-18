<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuruMateriTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: User, 1: Subject, 2: Classroom, 3: User}
     */
    private function createGuruSubjectWithStudent(): array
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

        return [$guru, $subject, $classroom, $siswa];
    }

    public function test_guru_dashboard_does_not_show_publish_form_and_materi_can_be_published_from_subject(): void
    {
        [$guru, $subject] = $this->createGuruSubjectWithStudent();

        $this->actingAs($guru)
            ->get(route('guru.dashboard'))
            ->assertOk()
            ->assertDontSee('Publikasikan Tugas atau Materi')
            ->assertDontSee(route('guru.assignments.store', $subject->id));

        $this->actingAs($guru)
            ->get(route('guru.subjects.show', $subject->id))
            ->assertOk()
            ->assertSee('Publikasikan Tugas atau Materi');

        $this->actingAs($guru)
            ->post(route('guru.assignments.store', $subject->id), [
                'assignment_type' => 'materi',
                'title' => 'Materi Aljabar Bab 2',
                'description' => 'Ringkasan materi aljabar.',
                'deadline' => '2026-12-31T10:00',
                'max_score' => 90,
            ])
            ->assertRedirect(route('guru.subjects.show', $subject->id))
            ->assertSessionHas('success', 'Materi baru berhasil dipublikasikan!');

        $this->assertDatabaseHas('assignments', [
            'subject_id' => $subject->id,
            'assignment_type' => 'materi',
            'title' => 'Materi Aljabar Bab 2',
            'deadline' => null,
            'max_score' => null,
        ]);
    }

    public function test_siswa_can_read_materi_but_cannot_submit_it(): void
    {
        [$guru, $subject, , $siswa] = $this->createGuruSubjectWithStudent();

        $materi = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Materi Aljabar Bab 2',
            'description' => 'Baca ringkasan materi berikut.',
            'assignment_type' => 'materi',
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.assignments.show', $materi->id))
            ->assertOk()
            ->assertSee('Belum Dibaca')
            ->assertSee('Tandai Sudah Dibaca')
            ->assertDontSee('Kumpulkan Tugas');

        $this->actingAs($siswa)
            ->post(route('siswa.assignments.submit', $materi->id), [
                'answer' => 'Mencoba mengumpulkan materi.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('submissions', 0);
    }

    public function test_materi_is_excluded_from_subject_progress_total(): void
    {
        [$guru, $subject] = $this->createGuruSubjectWithStudent();

        Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Tugas Aljabar',
            'assignment_type' => 'tugas',
            'max_score' => 100,
        ]);

        Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Materi Aljabar',
            'assignment_type' => 'materi',
        ]);

        $this->actingAs($guru)
            ->get(route('guru.subjects.progress', $subject->id))
            ->assertOk()
            ->assertViewHas('totalAssignments', 1);
    }

    public function test_siswa_can_mark_materi_as_read_and_guru_can_see_it(): void
    {
        [$guru, $subject, , $siswa] = $this->createGuruSubjectWithStudent();

        $materi = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Materi Aljabar Bab 2',
            'description' => 'Baca ringkasan materi berikut.',
            'assignment_type' => 'materi',
        ]);

        $this->actingAs($siswa)
            ->post(route('siswa.assignments.read', $materi->id))
            ->assertRedirect(route('siswa.assignments.show', $materi->id))
            ->assertSessionHas('success', 'Materi ditandai sudah dibaca.');

        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $materi->id,
            'student_id' => $siswa->id,
        ]);

        $this->actingAs($siswa)
            ->get(route('siswa.assignments.show', $materi->id))
            ->assertOk()
            ->assertSee('Sudah Dibaca')
            ->assertDontSee('Tandai Sudah Dibaca');

        $this->actingAs($guru)
            ->get(route('guru.subjects.show', $subject->id))
            ->assertOk()
            ->assertSee('1/1 Dibaca')
            ->assertSee($siswa->name);

        $this->actingAs($guru)
            ->get(route('guru.assignments.show', $materi->id))
            ->assertOk()
            ->assertSee('Sudah membaca')
            ->assertSee($siswa->name)
            ->assertSee('Sudah dibaca');
    }
}
