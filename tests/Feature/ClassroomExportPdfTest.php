<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassroomExportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_classrooms_pdf_and_other_roles_cannot(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-1', 'join_code' => 'CLS123']);

        $admin = User::factory()->create(['role' => 'admin', 'school_id' => $school->id]);

        $this->actingAs($admin)
            ->get(route('admin.classrooms.export.pdf'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');

        foreach (['guru', 'siswa'] as $role) {
            $user = User::factory()->create(['role' => $role, 'school_id' => $school->id]);

            $this->actingAs($user)
                ->get(route('admin.classrooms.export.pdf'))
                ->assertStatus(403);
        }

        $this->assertDatabaseHas('classrooms', ['id' => $classroom->id]);
    }
}
