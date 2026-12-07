<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Classroom extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'join_code',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function students(): HasMany
    {
        // Siswa terhubung lewat classroom_id, dan role harus siswa.
        return $this->hasMany(User::class, 'classroom_id')
            ->where('role', 'siswa');
    }

    /**
     * Nomor absen diberi otomatis per kelas, urut berdasarkan nama siswa.
     */
    public function renumberStudents(): void
    {
        DB::transaction(function (): void {
            $students = $this->students()
                ->orderBy('name')
                ->orderBy('id')
                ->get();

            foreach ($students as $index => $student) {
                $noAbsen = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);

                if ($student->no_absen === $noAbsen) {
                    continue;
                }

                $student->no_absen = $noAbsen;
                $student->saveQuietly();
            }
        });
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class, 'classroom_id');
    }
}
