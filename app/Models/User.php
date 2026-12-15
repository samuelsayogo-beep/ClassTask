<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Fillable pakai properti biasa, tanpa attribute PHP.
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'school_id',
        'classroom_id',
        'rayon_id',
        'tempat_lahir',
        'tanggal_lahir',
        'angkatan',
        'no_telp',
        'nis',
        'no_absen',
        'rayon',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class, 'classroom_id');
    }

    public function rayonGroup(): BelongsTo
    {
        // Kolom users.rayon tetap menyimpan nama untuk data lama; relasi ini yang utama.
        return $this->belongsTo(Rayon::class, 'rayon_id');
    }

    public function subjects(): BelongsToMany
    {
        // Tabel pivot subject_teacher menyimpan teacher_id dan subject_id.
        return $this->belongsToMany(Subject::class, 'subject_teacher', 'teacher_id', 'subject_id')
            ->withTimestamps();
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'student_id');
    }
}
