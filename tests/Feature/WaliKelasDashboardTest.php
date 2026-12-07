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

class WaliKelasDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_with_class_can_open_wali_kelas_dashboard_and_export(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-1', 'join_code' => 'CLS123']);
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id, 'classroom_id' => $classroom->id]);
        $siswa = User::factory()->create(['role' => 'siswa', 'school_id' => $school->id, 'classroom_id' => $classroom->id, 'no_absen' => '01', 'name' => 'Andi']);
        $subject = Subject::create(['classroom_id' => $classroom->id, 'name' => 'Matematika', 'join_code' => 'SUB1']);
        $assignment = Assignment::create(['subject_id' => $subject->id, 'teacher_id' => $guru->id, 'title' => 'Tugas 1', 'max_score' => 100]);
        Submission::create(['assignment_id' => $assignment->id, 'student_id' => $siswa->id, 'answer' => 'Jawaban.', 'submitted_at' => now()]);

        $this->actingAs($guru)
            ->get(route('guru.wali.dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Wali Kelas')
            ->assertSee('No Absen')
            ->assertSee('01')
            ->assertSee($siswa->name)
            ->assertSee('Rekap Siswa')
            ->assertSee('Progres per Mata Pelajaran')
            ->assertSee('Matematika');

        $this->actingAs($guru)->get(route('guru.wali.export'))->assertStatus(200);
    }

    public function test_wali_dashboard_auto_numbers_students_in_classroom(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-1', 'join_code' => 'CLS123']);
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id, 'classroom_id' => $classroom->id]);
        $siswaZaki = User::factory()->create(['role' => 'siswa', 'school_id' => $school->id, 'classroom_id' => $classroom->id, 'name' => 'Zaki', 'no_absen' => null]);
        $siswaAndi = User::factory()->create(['role' => 'siswa', 'school_id' => $school->id, 'classroom_id' => $classroom->id, 'name' => 'Andi', 'no_absen' => null]);

        $this->actingAs($guru)
            ->get(route('guru.wali.dashboard'))
            ->assertOk()
            ->assertSee('No Absen')
            ->assertSee('01')
            ->assertSee('02');

        $this->assertDatabaseHas('users', ['id' => $siswaAndi->id, 'no_absen' => '01']);
        $this->assertDatabaseHas('users', ['id' => $siswaZaki->id, 'no_absen' => '02']);
    }

    public function test_guru_without_class_cannot_open_wali_kelas_dashboard(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id, 'classroom_id' => null]);

        $this->actingAs($guru)->get(route('guru.wali.dashboard'))->assertStatus(403);
        $this->actingAs($guru)->get(route('guru.wali.export'))->assertStatus(403);
    }
}
