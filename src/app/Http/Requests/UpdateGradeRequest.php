<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Grade;

class UpdateGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        /** @var Grade $grade */
        $grade = $this->route('grade');

        if (! $user || ! $grade) {
            return false;
        }

        return match ($user->role_name) {
            'admin'   => true,
            'teacher' => $grade->teacher_id === $user->id,
            default   => false,
        };
    }

    public function rules(): array
    {
        return [
            'value'   => ['required', 'numeric', 'between:2,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ];
    }
}
