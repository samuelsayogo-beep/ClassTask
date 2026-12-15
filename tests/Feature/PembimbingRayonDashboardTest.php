<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\Rayon;
use App\Models\School;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembimbingRayonDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembimbing_with_rayon_can_open_dashboard_and_export(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-1', 'join_code' => 'CLS123']);
        $rayon = Rayon::create(['name' => 'Cicurug 1']);
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id, 'rayon_id' => $rayon->id]);
        $siswa = User::factory()->create([
            'role' => 'siswa',
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
            'rayon_id' => $rayon->id,
            'no_absen' => '01',
            'name' => 'Andi',
        ]);
        $siswaLain = User::factory()->create([
            'role' => 'siswa',
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
            'name' => 'Budi',
        ]);
        $subject = Subject::create(['classroom_id' => $classroom->id, 'name' => 'Matematika', 'join_code' => 'SUB1']);
        $assignment = Assignment::create(['subject_id' => $subject->id, 'teacher_id' => $guru->id, 'title' => 'Tugas 1', 'max_score' => 100]);
        Submission::create(['assignment_id' => $assignment->id, 'student_id' => $siswa->id, 'answer' => 'Jawaban.', 'submitted_at' => now()]);

        $this->actingAs($guru)
            ->get(route('guru.pembimbing.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Pembimbing Rayon')
            ->assertSee('Cicurug 1')
            ->assertSee($siswa->name)
            ->assertDontSee($siswaLain->name)
            ->assertSee('Rekap Siswa')
            ->assertSee('Progres per Mata Pelajaran')
            ->assertSee('Matematika');

        $this->actingAs($guru)->get(route('guru.pembimbing.export'))->assertStatus(200);
    }

    public function test_pembimbing_dashboard_combines_students_from_different_classrooms(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroomSatu = Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-1', 'join_code' => 'CLS111']);
        $classroomDua = Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-2', 'join_code' => 'CLS222']);
        $rayon = Rayon::create(['name' => 'Cicurug 1']);
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id, 'rayon_id' => $rayon->id]);
        $siswaSatu = User::factory()->create([
            'role' => 'siswa',
            'school_id' => $school->id,
            'classroom_id' => $classroomSatu->id,
            'rayon_id' => $rayon->id,
            'name' => 'Andi',
        ]);
        $siswaDua = User::factory()->create([
            'role' => 'siswa',
            'school_id' => $school->id,
            'classroom_id' => $classroomDua->id,
            'rayon_id' => $rayon->id,
            'name' => 'Zaki',
        ]);
        $subjectSatu = Subject::create(['classroom_id' => $classroomSatu->id, 'name' => 'Matematika', 'join_code' => 'SUB111']);
        $subjectDua = Subject::create(['classroom_id' => $classroomDua->id, 'name' => 'Bahasa Indonesia', 'join_code' => 'SUB222']);
        Assignment::create(['subject_id' => $subjectSatu->id, 'teacher_id' => $guru->id, 'title' => 'Tugas 1', 'max_score' => 100]);
        Assignment::create(['subject_id' => $subjectDua->id, 'teacher_id' => $guru->id, 'title' => 'Tugas 2', 'max_score' => 100]);

        $this->actingAs($guru)
            ->get(route('guru.pembimbing.dashboard'))
            ->assertOk()
            ->assertSee($siswaSatu->name)
            ->assertSee($siswaDua->name)
            ->assertSee('Matematika')
            ->assertSee('Bahasa Indonesia');
    }

    public function test_guru_without_rayon_cannot_open_pembimbing_dashboard(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id, 'rayon_id' => null]);

        $this->actingAs($guru)->get(route('guru.pembimbing.dashboard'))->assertStatus(403);
        $this->actingAs($guru)->get(route('guru.pembimbing.export'))->assertStatus(403);
    }
}
