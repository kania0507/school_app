<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class GradePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role->name, ['admin', 'teacher', 'student']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Grade $grade): bool
    {
        // uczeń widzi tylko swoje oceny
        if ($user->id === $grade->student_id) {
            return true;
        }

        // nauczyciel widzi tylko oceny, które wystawił
        if ($user->id === $grade->teacher_id) {
            return true;
        }

        // admin (jeśli masz role)
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('teacher');
    }

    /**
     * Determine whether the user can update the model.
     */
public function update(User $user, Grade $grade): bool
{
    return match ($user->role_name) {
        'admin'   => true,
        'teacher' => $grade->teacher_id === $user->id,
        default   => false,
    };
}

    /**
     * Determine whether the user can delete the model.
     */
public function delete(User $user, Grade $grade): bool
{
    return match ($user->role_name) {
        'admin'   => true,
        'teacher' => $grade->teacher_id === $user->id,
        default   => false,
    };
}

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Grade $grade): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Grade $grade): bool
    {
        //
    }
}
