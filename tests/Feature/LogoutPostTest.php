<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LogoutPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_uses_post_csrf_and_all_roles_can_login_again(): void
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);

        foreach (['admin', 'guru', 'siswa'] as $role) {
            $user = User::factory()->create([
                'role' => $role,
                'school_id' => $school->id,
                'email' => $role.'@classtask.test',
                'password' => Hash::make('password'),
            ]);

            $this->actingAs($user)
                ->get(route('logout'))
                ->assertStatus(405);

            $this->actingAs($user)
                ->post(route('logout'))
                ->assertRedirect(route('login'));

            $this->assertGuest();

            $this->post(route('login.auth'), [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route($role.'.dashboard'));

            $this->assertAuthenticatedAs($user);
        }
    }
}
