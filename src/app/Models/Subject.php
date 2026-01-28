<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{
    BelongsToMany,
    HasMany
};

class Subject extends Model
{
    protected $fillable = ['name'];

    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'subject_teacher',
            'subject_id',
            'teacher_id'
        );
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }
}
