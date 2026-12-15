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

    public function test_admin_can_crud_rayon_with_generated_code_and_duplicate_name_is_rejected(): void
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin)->get(route('admin.rayons.index'))->assertStatus(200)->assertSee('Belum ada rayon');

        $this->actingAs($admin)
            ->post(route('admin.rayons.store'), ['name' => 'Cibedug 1', 'keterangan' => 'Rayon utara'])
            ->assertRedirect(route('admin.rayons.index'));

        $this->assertDatabaseHas('rayons', ['name' => 'Cibedug 1', 'keterangan' => 'Rayon utara']);

        $rayon = Rayon::where('name', 'Cibedug 1')->firstOrFail();
        $this->assertSame(6, strlen($rayon->kode));

        $this->actingAs($admin)
            ->from(route('admin.rayons.index'))
            ->post(route('admin.rayons.store'), ['name' => 'Cibedug 1'])
            ->assertRedirect(route('admin.rayons.index'))
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)
            ->put(route('admin.rayons.update', $rayon->id), ['name' => 'Cibedug 2', 'keterangan' => 'Diubah'])
            ->assertRedirect(route('admin.rayons.index'));

        $this->assertDatabaseHas('rayons', ['id' => $rayon->id, 'name' => 'Cibedug 2', 'keterangan' => 'Diubah']);

        $oldKode = $rayon->kode;

        $this->actingAs($admin)
            ->patch(route('admin.rayons.code', $rayon->id))
            ->assertRedirect(route('admin.rayons.index'));

        $rayon->refresh();
        $this->assertNotSame($oldKode, $rayon->kode);
        $this->assertSame(6, strlen($rayon->kode));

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

    public function test_student_joins_rayon_by_entering_code_on_profile(): void
    {
        $siswa = $this->createUser('siswa');
        $rayon = Rayon::create(['name' => 'Cibedug 1', 'keterangan' => 'Rayon']);

        $this->actingAs($siswa)
            ->put(route('profile.update'), [
                'name' => $siswa->name,
                'rayon_code' => strtolower($rayon->kode),
            ])
            ->assertRedirect(route('profile.show'));

        $this->assertDatabaseHas('users', [
            'id' => $siswa->id,
            'rayon_id' => $rayon->id,
            'rayon' => 'Cibedug 1',
        ]);
    }

    public function test_student_cannot_join_rayon_with_unknown_code(): void
    {
        $siswa = $this->createUser('siswa');

        $this->actingAs($siswa)
            ->from(route('profile.show'))
            ->put(route('profile.update'), [
                'name' => $siswa->name,
                'rayon_code' => 'NOPE99',
            ])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHasErrors('rayon_code');

        $this->assertNull($siswa->fresh()->rayon_id);
    }

    public function test_student_profile_shows_joined_rayon_without_code_input(): void
    {
        $siswa = $this->createUser('siswa');
        $rayon = Rayon::create(['name' => 'Cibedug 1', 'keterangan' => 'Rayon']);
        $siswa->update(['rayon_id' => $rayon->id, 'rayon' => $rayon->name]);

        $this->actingAs($siswa)
            ->get(route('profile.show'))
            ->assertStatus(200)
            ->assertSee('Cibedug 1')
            ->assertSee('Kamu sudah tergabung di rayon ini.')
            ->assertDontSee('Masukkan kode rayon');
    }

    public function test_student_without_rayon_sees_rayon_code_input(): void
    {
        $siswa = $this->createUser('siswa');

        $this->actingAs($siswa)
            ->get(route('profile.show'))
            ->assertStatus(200)
            ->assertSee('Masukkan kode rayon')
            ->assertSee('name="rayon_code"', false);
    }

    public function test_guru_can_become_pembimbing_by_entering_rayon_code(): void
    {
        $guru = $this->createUser('guru');
        $rayon = Rayon::create(['name' => 'Cibedug 1', 'keterangan' => 'Rayon']);

        $this->actingAs($guru)
            ->post(route('profile.rayon.join'), ['rayon_code' => $rayon->kode])
            ->assertRedirect(route('profile.show'));

        $this->assertDatabaseHas('users', ['id' => $guru->id, 'rayon_id' => $rayon->id]);

        $guru->refresh();

        $this->actingAs($guru)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Rayon Bimbingan')
            ->assertSee($rayon->name)
            ->assertSee('Buka Dashboard Pembimbing');

        $this->actingAs($guru)
            ->get(route('guru.pembimbing.dashboard'))
            ->assertOk()
            ->assertSee($rayon->name);
    }

    public function test_rayon_can_only_have_one_pembimbing(): void
    {
        $pembimbingLama = $this->createUser('guru');
        $guruBaru = $this->createUser('guru');
        $rayon = Rayon::create(['name' => 'Cibedug 1', 'keterangan' => 'Rayon']);
        $pembimbingLama->update(['rayon_id' => $rayon->id]);

        $this->actingAs($guruBaru)
            ->post(route('profile.rayon.join'), ['rayon_code' => $rayon->kode])
            ->assertRedirect(route('profile.show'))
            ->assertSessionHas('error');

        $this->assertNull($guruBaru->fresh()->rayon_id);
    }

    private function createUser(string $role): User
    {
        if (! $school = School::first()) {
            $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        }

        return User::factory()->create(['role' => $role, 'school_id' => $school->id]);
    }
}
