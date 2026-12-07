<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_landing_page(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $this->get(route('landing'))
            ->assertStatus(200)
            ->assertSee('Class Task')
            ->assertSee('Kelola tugas kelas jadi lebih mudah')
            ->assertSee('SMK Wikrama Bogor')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false)
            ->assertSee('1', false);
    }

    public function test_logged_in_users_are_redirected_to_their_role_dashboard(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);

        foreach (['admin' => 'admin.dashboard', 'guru' => 'guru.dashboard', 'siswa' => 'siswa.dashboard'] as $role => $routeName) {
            $user = User::factory()->create([
                'role' => $role,
                'school_id' => $school->id,
            ]);

            $this->actingAs($user)
                ->get(route('landing'))
                ->assertRedirect(route($routeName));
        }
    }

    public function test_guest_can_view_login_page(): void
    {
        $this->get(route('login'))->assertStatus(200);
    }

    public function test_logged_in_user_opening_login_is_redirected_to_dashboard(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $user = User::factory()->create([
            'role' => 'guru',
            'school_id' => $school->id,
        ]);

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('guru.dashboard'));
    }
}
