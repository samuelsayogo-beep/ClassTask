<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Classroom;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicYearCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_academic_year_with_required_format(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)->get(route('admin.academic-years.index'))->assertStatus(200)->assertSee('Belum ada tahun ajaran');

        $this->actingAs($admin)
            ->from(route('admin.academic-years.index'))
            ->post(route('admin.academic-years.store'), ['name' => '2026-2027'])
            ->assertRedirect(route('admin.academic-years.index'))
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)
            ->post(route('admin.academic-years.store'), ['name' => '2026/2027', 'is_active' => '1'])
            ->assertRedirect(route('admin.academic-years.index'));

        $this->assertDatabaseHas('academic_years', ['name' => '2026/2027', 'is_active' => true]);

        $academicYear = AcademicYear::where('name', '2026/2027')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.academic-years.update', $academicYear->id), ['name' => '2025/2026', 'is_active' => '1'])
            ->assertRedirect(route('admin.academic-years.index'));

        $this->assertDatabaseHas('academic_years', ['id' => $academicYear->id, 'name' => '2025/2026', 'is_active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.academic-years.index'))
            ->post(route('admin.academic-years.store'), ['name' => '2025/2026'])
            ->assertRedirect(route('admin.academic-years.index'))
            ->assertSessionHasErrors('name');
    }

    public function test_activating_one_academic_year_deactivates_others(): void
    {
        $admin = $this->createUser('admin');
        $old = AcademicYear::create(['name' => '2025/2026', 'is_active' => true]);
        $new = AcademicYear::create(['name' => '2026/2027', 'is_active' => false]);

        $this->actingAs($admin)
            ->put(route('admin.academic-years.update', $new->id), ['name' => '2026/2027', 'is_active' => '1'])
            ->assertRedirect(route('admin.academic-years.index'));

        $this->assertDatabaseHas('academic_years', ['id' => $old->id, 'is_active' => false]);
        $this->assertDatabaseHas('academic_years', ['id' => $new->id, 'is_active' => true]);
        $this->assertSame($new->id, AcademicYear::aktif()?->id);
    }

    public function test_active_academic_year_cannot_be_deleted(): void
    {
        $admin = $this->createUser('admin');
        $academicYear = AcademicYear::create(['name' => '2026/2027', 'is_active' => true]);

        $this->actingAs($admin)
            ->from(route('admin.academic-years.index'))
            ->delete(route('admin.academic-years.destroy', $academicYear->id))
            ->assertRedirect(route('admin.academic-years.index'))
            ->assertSessionHas('error', 'Tahun ajaran aktif tidak bisa dihapus.');

        $this->assertDatabaseHas('academic_years', ['id' => $academicYear->id, 'is_active' => true]);
    }

    public function test_only_admin_can_access_academic_years(): void
    {
        $academicYear = AcademicYear::create(['name' => '2026/2027', 'is_active' => true]);

        foreach (['guru', 'siswa'] as $role) {
            $user = $this->createUser($role);

            $this->actingAs($user)->get(route('admin.academic-years.index'))->assertStatus(403);
            $this->actingAs($user)->post(route('admin.academic-years.store'), ['name' => '2027/2028'])->assertStatus(403);
            $this->actingAs($user)->put(route('admin.academic-years.update', $academicYear->id), ['name' => '2026/2027'])->assertStatus(403);
            $this->actingAs($user)->delete(route('admin.academic-years.destroy', $academicYear->id))->assertStatus(403);
        }
    }

    public function test_pdf_and_admin_dashboard_remain_200_with_or_without_active_academic_year(): void
    {
        $admin = $this->createUser('admin');
        $school = School::firstOrFail();
        Classroom::create(['school_id' => $school->id, 'name' => 'PPLG X-1', 'join_code' => 'CLS123']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.classrooms.export.pdf'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.classrooms.export.excel'))->assertStatus(200);

        AcademicYear::create(['name' => '2026/2027', 'is_active' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200)->assertSee('2026/2027');
        $this->actingAs($admin)->get(route('admin.classrooms.export.pdf'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.classrooms.export.excel'))->assertStatus(200);
    }

    private function createUser(string $role): User
    {
        if (! $school = School::first()) {
            $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        }

        return User::factory()->create(['role' => $role, 'school_id' => $school->id]);
    }
}
