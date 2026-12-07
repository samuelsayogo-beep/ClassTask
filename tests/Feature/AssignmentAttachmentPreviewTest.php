<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AssignmentAttachmentPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignment_attachment_can_be_opened_inline_without_download_disposition(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('assignments/soal.txt', 'Soal tanpa download paksa.');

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
        $guru = User::factory()->create(['role' => 'guru', 'school_id' => $school->id]);
        $guru->subjects()->attach($subject->id);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'teacher_id' => $guru->id,
            'title' => 'Menulis Esai',
            'max_score' => 100,
            'attachment_path' => Storage::disk('public')->url('assignments/soal.txt'),
            'assignment_type' => 'tugas',
        ]);

        $response = $this->actingAs($guru)
            ->get(route('attachments.assignment', $assignment->id));

        $response->assertOk();
        $response->assertHeader('Content-Disposition', 'inline; filename="soal.txt"');
    }
}
