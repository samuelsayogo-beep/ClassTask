<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = [
        'name',
        'address',
    ];

    public function classrooms(): HasMany
    {
        // Kelas menunjuk sekolahnya lewat school_id.
        return $this->hasMany(Classroom::class, 'school_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'school_id');
    }
}
