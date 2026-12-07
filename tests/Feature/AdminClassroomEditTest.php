<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminClassroomEditTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_classroom_from_dashboard(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'school_id' => $school->id,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.classrooms.store'), ['name' => 'PPLG X-1'])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success', 'Berhasil membuat kelas!');

        $this->assertDatabaseHas('classrooms', [
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
        ]);
    }

    public function test_admin_can_edit_classroom_name_from_dashboard_table(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'school_id' => $school->id,
        ]);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-bs-target="#editClassroomModal'.$classroom->id.'"', false)
            ->assertSee(route('admin.classrooms.update', $classroom->id), false);

        $this->actingAs($admin)
            ->put(route('admin.classrooms.update', $classroom->id), [
                'name' => 'PPLG X-2',
                '_editing' => (string) $classroom->id,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success', 'Kelas berhasil diperbarui!');

        $this->assertDatabaseHas('classrooms', [
            'id' => $classroom->id,
            'name' => 'PPLG X-2',
            'join_code' => 'CLS123',
        ]);
    }

    public function test_update_classroom_requires_valid_name(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $admin = User::factory()->create([
            'role' => 'admin',
            'school_id' => $school->id,
        ]);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.dashboard'))
            ->put(route('admin.classrooms.update', $classroom->id), [
                'name' => 'ab',
                '_editing' => (string) $classroom->id,
            ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHasErrors('name');

        $this->assertSame('PPLG X-1', $classroom->refresh()->name);
    }
}
