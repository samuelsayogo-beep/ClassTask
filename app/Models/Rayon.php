<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Rayon extends Model
{
    protected $fillable = [
        'name',
        'kode',
        'keterangan',
    ];

    protected static function booted(): void
    {
        static::creating(function (Rayon $rayon): void {
            if (blank($rayon->kode)) {
                $rayon->kode = static::generateKode();
            }
        });
    }

    /**
     * Buat kode rayon unik seperti kode kelas.
     */
    public static function generateKode(): string
    {
        do {
            $kode = Str::upper(Str::random(6));
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class, 'rayon_id')
            ->where('role', 'siswa');
    }

    public function pembimbing(): HasOne
    {
        return $this->hasOne(User::class, 'rayon_id')
            ->where('role', 'guru');
    }
}
