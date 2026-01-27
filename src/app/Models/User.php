<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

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

public function classesTeaching() {
        return $this->hasMany(ClassModel::class, 'teacher_id');
    }

    public function classesAttending() {
        return $this->belongsToMany(ClassModel::class, 'class_student', 'student_id', 'class_id');
    }

    public function grades() {
        return $this->hasMany(Grade::class, 'student_id');
    }

    public function gradesGiven() {
        return $this->hasMany(Grade::class, 'teacher_id');
    }
}
