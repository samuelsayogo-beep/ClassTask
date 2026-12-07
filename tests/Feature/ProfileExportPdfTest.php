<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileExportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_siswa_profile_has_export_pdf_button(): void
    {
        [$siswa] = $this->createSiswa();

        $this->actingAs($siswa)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Export PDF')
            ->assertSee(route('profile.export-pdf'), false);
    }

    public function test_siswa_can_download_profile_data_as_pdf(): void
    {
        [$siswa] = $this->createSiswa();

        $response = $this->actingAs($siswa)
            ->get(route('profile.export-pdf'));

        $response->assertOk();
        $response->assertDownload('profil-siswa-andi-pratama.pdf');

        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    /**
     * @return array{0: User}
     */
    private function createSiswa(): array
    {
        $school = School::create(['name' => 'SMK Wikrama Bogor', 'address' => 'Bogor']);
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'name' => 'PPLG X-1',
            'join_code' => 'CLS123',
        ]);

        $siswa = User::factory()->create([
            'name' => 'Andi Pratama',
            'role' => 'siswa',
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
            'tempat_lahir' => 'Bogor',
            'tanggal_lahir' => '2009-05-14',
            'angkatan' => '2025',
            'no_telp' => '081234567890',
            'nis' => '12309876',
            'no_absen' => '01',
            'rayon' => 'Cicurug 1',
        ]);

        return [$siswa];
    }
}
