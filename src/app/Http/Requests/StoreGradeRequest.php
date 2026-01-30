<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\TeachingAssignment;
use App\Models\User;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'teacher';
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

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $teacher = $this->user();

            /** Czy teacher uczy tego przedmiotu W TEJ KLASIE */
            $assignmentExists = TeachingAssignment::where([
                'teacher_id' => $teacher->id,
                'class_id'   => $this->class_id,
                'subject_id' => $this->subject_id,
            ])->exists();

            if (! $assignmentExists) {
                $validator->errors()->add(
                    'subject_id',
                    'Nie uczysz tego przedmiotu w tej klasie.'
                );
            }

            /** Czy uczeń należy do tej klasy */
            $studentInClass = User::where('id', $this->student_id)
                ->whereHas('classes', fn ($q) =>
                    $q->where('classes.id', $this->class_id)
                )
                ->exists();

            if (! $studentInClass) {
                $validator->errors()->add(
                    'student_id',
                    'Uczeń nie należy do wybranej klasy.'
                );
            }
        });
    }
}
