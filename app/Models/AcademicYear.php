<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = [
        'name',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function aktif()
    {
        // Satu tahun ajaran aktif untuk tampilan, tidak ada foreign key ke tabel lain.
        return static::where('is_active', true)->first();
    }
}
