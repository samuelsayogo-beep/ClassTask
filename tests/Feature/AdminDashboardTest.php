<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\School;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(School $school): User
    {
        $admin = User::factory()->make();
        $admin->role = 'admin';
        $admin->school_id = $school->id;
        $admin->save();

        return $admin;
    }

    public function test_admin_can_view_empty_dashboard(): void
    {
        $school = School::create([
            'name' => 'SMK Wikrama Bogor',
            'address' => 'Jl. Raya Wangun',
        ]);
        $admin = $this->createAdminUser($school);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Admin');
        $response->assertSee('Belum ada kelas terdaftar');
    }

    public function test_admin_dashboard_displays_classrooms_and_stats(): void
    {
        $school = School::create([
            'name' => 'SMK Wikrama Bogor',
            'address' => 'Jl. Raya Wangun',
        ]);
        $admin = $this->createAdminUser($school);

        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'ABC123',
        ]);

        Subject::create([
            'classroom_id' => $classroom->id,
            'name' => 'Matematika',
        ]);

        $teacher = User::factory()->make();
        $teacher->role = 'guru';
        $teacher->school_id = $school->id;
        $teacher->save();

        $student = User::factory()->make();
        $student->role = 'siswa';
        $student->school_id = $school->id;
        $student->classroom_id = $classroom->id;
        $student->save();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('PPLG X-1');
        $response->assertSee('ABC123');
        $response->assertSee('1 Mapel');
        $response->assertSee('1 Siswa');
    }

    public function test_admin_can_create_classroom_from_dashboard(): void
    {
        $school = School::create([
            'name' => 'SMK Wikrama Bogor',
            'address' => 'Jl. Raya Wangun',
        ]);
        $admin = $this->createAdminUser($school);

        $response = $this->actingAs($admin)->post(route('admin.classrooms.store'), [
            'name' => 'TJKT XI-2',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('classrooms', [
            'name' => 'TJKT XI-2',
            'school_id' => $school->id,
        ]);
    }
}
