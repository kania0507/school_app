<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    /**
     * Roles
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Accessor: role_name
     * Dostepny jako $user->role_name
     */
    public function getRoleNameAttribute(): ?string
    {
        return $this->role?->name;
    }

    // Klasy, do których należy student
    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(
            ClassModel::class,
            'class_student',
            'student_id',
            'class_id'
        );
    }

    // Przedmioty, których uczy nauczyciel
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(
            Subject::class,
            'subject_teacher',
            'teacher_id',
            'subject_id'
        );
    }

// Oceny otrzymane przez studenta
public function receivedGrades(): HasMany
{
    return $this->hasMany(Grade::class, 'student_id');
}

// Oceny wystawione przez nauczyciela
public function givenGrades(): HasMany
{
    return $this->hasMany(Grade::class, 'teacher_id');
}

public function teachingAssignments()
{
    return $this->hasMany(TeachingAssignment::class, 'teacher_id');
}

     /* =======================
     |  HELPERY RÓL (SECURITY)
     ======================= */

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role?->name === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->role?->name === 'student';
    }

}
