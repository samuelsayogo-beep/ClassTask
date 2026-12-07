<?php

namespace Tests\Feature;

use App\Models\Rayon;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RayonCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_rayon_and_duplicate_name_is_rejected(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)->get(route('admin.rayons.index'))->assertStatus(200)->assertSee('Belum ada rayon');

        $this->actingAs($admin)
            ->post(route('admin.rayons.store'), ['name' => 'Cibedug 1', 'keterangan' => 'Rayon utara'])
            ->assertRedirect(route('admin.rayons.index'));

        $this->assertDatabaseHas('rayons', ['name' => 'Cibedug 1', 'keterangan' => 'Rayon utara']);

        $rayon = Rayon::where('name', 'Cibedug 1')->firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.rayons.index'))
            ->post(route('admin.rayons.store'), ['name' => 'Cibedug 1'])
            ->assertRedirect(route('admin.rayons.index'))
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)
            ->put(route('admin.rayons.update', $rayon->id), ['name' => 'Cibedug 2', 'keterangan' => 'Diubah'])
            ->assertRedirect(route('admin.rayons.index'));

        $this->assertDatabaseHas('rayons', ['id' => $rayon->id, 'name' => 'Cibedug 2', 'keterangan' => 'Diubah']);

        $this->actingAs($admin)->delete(route('admin.rayons.destroy', $rayon->id))->assertRedirect(route('admin.rayons.index'));
        $this->assertDatabaseMissing('rayons', ['id' => $rayon->id]);
    }

    public function test_only_admin_can_access_rayons(): void
    {
        $rayon = Rayon::create(['name' => 'Cibedug 1', 'keterangan' => 'Rayon']);

        foreach (['guru', 'siswa'] as $role) {
            $user = $this->createUser($role);

            $this->actingAs($user)->get(route('admin.rayons.index'))->assertStatus(403);
            $this->actingAs($user)->post(route('admin.rayons.store'), ['name' => 'Tidak Boleh'])->assertStatus(403);
            $this->actingAs($user)->put(route('admin.rayons.update', $rayon->id), ['name' => 'Tidak Boleh'])->assertStatus(403);
            $this->actingAs($user)->delete(route('admin.rayons.destroy', $rayon->id))->assertStatus(403);
        }
    }

    public function test_rayon_dropdown_on_student_profile_keeps_legacy_value(): void
    {
        $siswa = $this->createUser('siswa');
        $siswa->update(['rayon' => 'Cicurug 1']);
        Rayon::create(['name' => 'Cibedug 1', 'keterangan' => 'Rayon']);

        $this->actingAs($siswa)
            ->get(route('profile.show'))
            ->assertStatus(200)
            ->assertSee('Pilih rayon')
            ->assertSee('Cibedug 1')
            ->assertSee('Cicurug 1', false)
            ->assertSee('value="Cicurug 1" selected', false);
    }

    public function test_student_rayon_is_saved_as_text_without_foreign_key(): void
    {
        $siswa = $this->createUser('siswa');
        Rayon::create(['name' => 'Cibedug 1', 'keterangan' => 'Rayon']);

        $this->actingAs($siswa)
            ->put(route('profile.update'), [
                'name' => $siswa->name,
                'rayon' => 'Cibedug 1',
            ])
            ->assertRedirect(route('profile.show'));

        $this->assertDatabaseHas('users', ['id' => $siswa->id, 'rayon' => 'Cibedug 1']);
    }

    private function createUser(string $role): User
    {
        if (! $school = School::first()) {
            $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        }

        return User::factory()->create(['role' => $role, 'school_id' => $school->id]);
    }
}
