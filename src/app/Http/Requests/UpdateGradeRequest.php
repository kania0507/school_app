<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class UpdateGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = auth()->user();
        $grade = $this->route('grade');

        return $user->hasRole('admin')
            || $grade->teacher_id === $user->id;
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'exists:users,id'],
            'class_id'   => ['required', 'exists:classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'value'      => ['required', 'numeric', 'between:2,5'],
            'comment'    => ['nullable', 'string', 'max:500'],
        ];
    }
}
