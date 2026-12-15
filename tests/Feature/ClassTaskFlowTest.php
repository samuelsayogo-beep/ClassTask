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

class ClassTaskFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role, School $school, ?Classroom $classroom = null): User
    {
        return User::factory()->create([
            'role' => $role,
            'school_id' => $school->id,
            'classroom_id' => $classroom?->id,
        ]);
    }

    public function test_login_and_register_pages_render_successfully(): void
    {
        $this->get(route('login'))
            ->assertStatus(200)
            ->assertSee('Selamat Datang Kembali');

        $this->get(route('register'))
            ->assertStatus(200)
            ->assertSee('Buat Akun Class Task');
    }

    public function test_registration_only_creates_siswa_and_ignores_role_input(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);

        $this->post(route('register.store'), [
            'name' => 'Siswa Baru',
            'email' => 'siswa.baru@classtask.test',
            'password' => 'password',
            'role' => 'guru',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'siswa.baru@classtask.test',
            'school_id' => $school->id,
            'role' => 'siswa',
        ]);
    }

    public function test_admin_can_view_classroom_detail_and_create_subject(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $admin = $this->createUserWithRole('admin', $school);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.classrooms.show', $classroom->id))
            ->assertStatus(200)
            ->assertSee('PPLG X-1')
            ->assertSee('CLS123');

        $this->actingAs($admin)
            ->post(route('admin.subjects.store', $classroom->id), ['name' => 'Pemrograman Web'])
            ->assertRedirect(route('admin.classrooms.show', $classroom->id));

        $this->assertDatabaseHas('subjects', [
            'classroom_id' => $classroom->id,
            'name' => 'Pemrograman Web',
        ]);
    }

    public function test_guru_can_join_subject_create_assignment_and_grade_submission(): void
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

        $guru = $this->createUserWithRole('guru', $school);
        $siswa = $this->createUserWithRole('siswa', $school, $classroom);

        $this->actingAs($guru)
            ->get(route('guru.dashboard'))
            ->assertStatus(200)
            ->assertSee('Gabung ke Mata Pelajaran');

        $this->actingAs($guru)
            ->post(route('guru.join'), ['join_code' => 'sub999'])
            ->assertRedirect(route('guru.dashboard'));

        $this->actingAs($guru)
            ->get(route('guru.dashboard'))
            ->assertStatus(200)
            ->assertSee('Matematika');

        $this->actingAs($guru)
            ->post(route('guru.assignments.store', $subject->id), [
                'title' => 'Latihan Fungsi Kuadrat',
                'description' => 'Kerjakan soal nomor 1 sampai 5.',
                'max_score' => 100,
            ])
            ->assertRedirect(route('guru.subjects.show', $subject->id));

        $assignment = Assignment::firstOrFail();

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Jawaban nomor 1-5 sudah lengkap.',
            'submitted_at' => now(),
        ]);

        $this->actingAs($guru)
            ->get(route('guru.subjects.show', $subject->id))
            ->assertStatus(200)
            ->assertSee('Latihan Fungsi Kuadrat')
            ->assertSee($siswa->name);

        $this->actingAs($guru)
            ->patch(route('guru.submissions.grade', $submission->id), [
                'score' => '95',
                'feedback' => 'Sangat bagus!',
            ])
            ->assertRedirect(route('guru.subjects.show', $subject->id));

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'score' => '95',
            'feedback' => 'Sangat bagus!',
        ]);
    }

    public function test_siswa_can_join_classroom_view_subject_and_submit_assignment(): void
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
        $guru = $this->createUserWithRole('guru', $school);
        $guru->subjects()->attach($subject->id);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Menulis Esai Pendidikan',
            'description' => 'Minimal 300 kata.',
            'max_score' => 100,
        ]);

        $siswa = $this->createUserWithRole('siswa', $school);

        $this->actingAs($siswa)
            ->get(route('siswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('Gabung ke Kelas Anda');

        $this->actingAs($siswa)
            ->post(route('siswa.join'), ['join_code' => 'cls123'])
            ->assertRedirect(route('siswa.dashboard'));

        $siswa->refresh();

        $this->actingAs($siswa)
            ->get(route('siswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('Bahasa Indonesia')
            ->assertSee('Menulis Esai Pendidikan');

        $this->actingAs($siswa)
            ->get(route('siswa.subjects.show', $subject->id))
            ->assertStatus(200)
            ->assertSee('Menulis Esai Pendidikan');

        $this->actingAs($siswa)
            ->post(route('siswa.assignments.submit', $assignment->id), [
                'answer' => 'Ini adalah esai pendidikan saya.',
                'file_path' => 'https://example.com/esai.pdf',
            ])
            ->assertRedirect(route('siswa.subjects.show', $subject->id));

        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Ini adalah esai pendidikan saya.',
        ]);
    }

    public function test_siswa_can_update_profile_and_leave_rombel_for_new_academic_year(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $oldClass = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'OLD123',
        ]);
        $newClass = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG XI-1',
            'join_code' => 'NEW456',
        ]);
        $rayon = Rayon::create([
            'name' => 'Cicurug 1',
            'keterangan' => 'Rayon',
        ]);

        $siswa = $this->createUserWithRole('siswa', $school, $oldClass);

        $this->actingAs($siswa)
            ->get(route('siswa.dashboard'))
            ->assertStatus(200)
            ->assertSee(route('profile.show'), false);

        $this->actingAs($siswa)
            ->get(route('profile.show'))
            ->assertStatus(200)
            ->assertSee('PPLG X-1')
            ->assertSee('Keluar dari Rombel');

        $this->actingAs($siswa)
            ->put(route('profile.update'), [
                'name' => 'Andi Pratama',
                'tempat_lahir' => 'Bogor',
                'tanggal_lahir' => '2009-05-14',
                'angkatan' => '2025',
                'no_telp' => '081234567890',
                'nis' => '12309876',
                'rayon_code' => $rayon->kode,
            ])
            ->assertRedirect(route('profile.show'));

        $this->assertDatabaseHas('users', [
            'id' => $siswa->id,
            'name' => 'Andi Pratama',
            'tempat_lahir' => 'Bogor',
            'angkatan' => '2025',
            'no_telp' => '081234567890',
            'nis' => '12309876',
            'rayon_id' => $rayon->id,
            'rayon' => 'Cicurug 1',
        ]);

        $siswa->refresh();

        $this->actingAs($siswa)
            ->post(route('siswa.leave'))
            ->assertRedirect(route('siswa.dashboard'));

        $siswa->refresh();
        $this->assertNull($siswa->classroom_id);

        $this->actingAs($siswa)
            ->post(route('siswa.join'), ['join_code' => 'NEW456'])
            ->assertRedirect(route('siswa.dashboard'));

        $siswa->refresh();
        $this->assertSame($newClass->id, $siswa->classroom_id);
    }

    public function test_siswa_cannot_submit_assignment_after_deadline(): void
    {
        [$siswa, $subject, $assignment] = $this->createSiswaWithAssignment(now()->subDay()->toDateTimeString());

        $this->actingAs($siswa)
            ->from(route('siswa.subjects.show', $subject->id))
            ->post(route('siswa.assignments.submit', $assignment->id), [
                'answer' => 'Jawaban terlambat.',
                'file_path' => null,
            ])
            ->assertRedirect(route('siswa.subjects.show', $subject->id))
            ->assertSessionHas('error', 'Tugas sudah kadaluarsa, pengumpulan sudah ditutup.');

        $this->assertDatabaseMissing('submissions', [
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
        ]);
    }

    public function test_siswa_can_submit_assignment_before_deadline(): void
    {
        [$siswa, $subject, $assignment] = $this->createSiswaWithAssignment(now()->addDay()->toDateTimeString());

        $this->actingAs($siswa)
            ->post(route('siswa.assignments.submit', $assignment->id), [
                'answer' => 'Jawaban tepat waktu.',
            ])
            ->assertRedirect(route('siswa.subjects.show', $subject->id))
            ->assertSessionHas('success', 'Tugas berhasil dikumpulkan!');

        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Jawaban tepat waktu.',
        ]);
    }

    public function test_siswa_can_submit_assignment_without_deadline(): void
    {
        [$siswa, $subject, $assignment] = $this->createSiswaWithAssignment(null);

        $this->actingAs($siswa)
            ->post(route('siswa.assignments.submit', $assignment->id), [
                'answer' => 'Jawaban tanpa tenggat.',
            ])
            ->assertRedirect(route('siswa.subjects.show', $subject->id))
            ->assertSessionHas('success', 'Tugas berhasil dikumpulkan!');

        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $assignment->id,
            'student_id' => $siswa->id,
            'answer' => 'Jawaban tanpa tenggat.',
        ]);
    }

    public function test_expired_assignment_shows_kadaluarsa_and_closes_submission_form(): void
    {
        [$siswa, $subject, $assignment] = $this->createSiswaWithAssignment(now()->subDay()->toDateTimeString());

        $this->actingAs($siswa)
            ->get(route('siswa.assignments.show', $assignment->id))
            ->assertStatus(200)
            ->assertSee('Kadaluarsa')
            ->assertSee('Tenggat sudah lewat. Pengumpulan tugas ditutup.')
            ->assertDontSee('Kumpulkan Tugas');
    }

    private function createSiswaWithAssignment(?string $deadline): array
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

        $guru = $this->createUserWithRole('guru', $school);
        $guru->subjects()->attach($subject->id);

        $siswa = $this->createUserWithRole('siswa', $school, $classroom);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Tugas Kadaluarsa',
            'description' => 'Cek status kadaluarsa.',
            'deadline' => $deadline,
            'max_score' => 100,
        ]);

        return [$siswa, $subject, $assignment];
    }
}
