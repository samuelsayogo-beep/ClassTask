<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::firstOrCreate(
            ['name' => 'SMK Wikrama Bogor']
        );

        // Admin, guru, dan nama sekolah default; data kelas/mapel/tugas lainnya dibiarkan kosong.
        User::firstOrCreate(
            ['email' => 'admin@classtask.test'],
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'school_id' => $school->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'budit@classtask.test'],
            [
                'name' => 'Budi Susanto',
                'password' => Hash::make('guru1234'),
                'role' => 'guru',
                'school_id' => $school->id,
            ]
        );
    }
}
