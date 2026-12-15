<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $fillable = [
        'subject_id',
        'teacher_id',
        'title',
        'description',
        'deadline',
        'max_score',
        'attachment_path',
        'assignment_type',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'max_score' => 'integer',
        ];
    }

    public function subject(): BelongsTo
    {
        // subject_id eksplisit supaya tidak salah tebak foreign key
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'assignment_id');
    }

    public function isMateri(): bool
    {
        return $this->assignment_type === 'materi';
    }

    public function isTugas(): bool
    {
        return ! $this->isMateri();
    }

    // cek apakah tugas sudah lewat tenggat (materi & tugas tanpa deadline tidak pernah kadaluarsa)
    public function isExpired()
    {
        return $this->isTugas() && $this->deadline && $this->deadline->isPast();
    }
}
