<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Subject;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_upload_question_attachment_for_assignment(): void
    {
        Storage::fake('public');

        [$guru, $subject] = $this->createGuruWithSubject();

        $this->actingAs($guru)
            ->post(route('guru.assignments.store', $subject->id), [
                'title' => 'Tugas dengan Lampiran',
                'description' => 'Lihat file soal.',
                'max_score' => 100,
                'assignment_file' => UploadedFile::fake()->image('soal.jpg'),
            ])
            ->assertRedirect(route('guru.subjects.show', $subject->id));

        $assignment = Assignment::firstOrFail();

        $this->assertNotNull($assignment->attachment_path);
        $this->assertStringContainsString('/storage/assignments/', $assignment->attachment_path);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', parse_url($assignment->attachment_path, PHP_URL_PATH)));
    }

    public function test_siswa_can_upload_photo_or_file_answer(): void
    {
        Storage::fake('public');

        [$guru, $subject, $siswa] = $this->createGuruWithSubject(withStudent: true);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Tugas Foto Jawaban',
            'description' => 'Kumpulkan foto.',
            'max_score' => 100,
        ]);

        $this->actingAs($siswa)
            ->post(route('siswa.assignments.submit', $assignment->id), [
                'answer' => 'Saya kumpulkan foto jawaban.',
                'answer_file' => UploadedFile::fake()->image('jawaban.jpg'),
            ])
            ->assertRedirect(route('siswa.subjects.show', $subject->id));

        $submission = Submission::firstOrFail();

        $this->assertNotNull($submission->file_path);
        $this->assertStringContainsString('/storage/submissions/', $submission->file_path);
        Storage::disk('public')->assertExists(str_replace('/storage/', '', parse_url($submission->file_path, PHP_URL_PATH)));
    }

    private function createGuruWithSubject(bool $withStudent = false): array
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

        if ($withStudent) {
            $siswa = User::factory()->create([
                'role' => 'siswa',
                'school_id' => $school->id,
                'classroom_id' => $classroom->id,
            ]);

            return [$guru, $subject, $siswa];
        }

        return [$guru, $subject];
    }
}
