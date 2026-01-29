<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->hasRole('teacher');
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

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $teacher = auth()->user();

            /** Czy teacher uczy tego przedmiotu */
            $teachesSubject = $teacher->subjects()
                ->where('subjects.id', $this->subject_id)
                ->exists();

            if (! $teachesSubject) {
                $validator->errors()->add(
                    'subject_id',
                    'Nie uczysz tego przedmiotu.'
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
