<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
use App\Models\ClassModel;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GradeController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // policja na widok
        if ($user->hasRole('teacher')) {
            $grades = Grade::where('teacher_id', $user->id)->with(['student', 'subject', 'class'])->get();
        } else {
            $grades = Grade::where('student_id', $user->id)->with(['teacher', 'subject', 'class'])->get();
        }

        return Inertia::render('Grades/Index', [
            'grades' => $grades
        ]);
    }

    public function create()
    {
        $this->authorize('create', Grade::class);

        $user = auth()->user();

        // lista uczniów i przedmiotów nauczyciela
        $students = User::role('student')->get();
        $subjects = Subject::whereHas('teachers', fn($q) => $q->where('user_id', $user->id))->get();
        $classes = ClassModel::all(); // albo filtrować wg nauczyciela

        return Inertia::render('Grades/Create', [
            'students' => $students,
            'subjects' => $subjects,
            'classes' => $classes
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Grade::class);

        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'value' => ['required', 'numeric', 'between:2,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        // dodatkowe bezpieczeństwo: teacher nie może wystawić oceny w imieniu innego nauczyciela
        if ($validated['teacher_id'] != auth()->id()) {
            abort(403);
        }

        $grade = Grade::create($validated);

        return redirect()->route('grades.index')->with('success', 'Ocena dodana!');
    }

    public function edit(Grade $grade)
    {
        $this->authorize('update', $grade);

        return Inertia::render('Grades/Edit', [
            'grade' => $grade,
            'students' => User::role('student')->get(),
            'subjects' => Subject::all(),
            'classes' => ClassModel::all()
        ]);
    }

    public function update(Request $request, Grade $grade)
    {
        $this->authorize('update', $grade);

        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'value' => ['required', 'numeric', 'between:2,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        $grade->update($validated);

        return redirect()->route('grades.index')->with('success', 'Ocena zaktualizowana!');
    }

    public function destroy(Grade $grade)
    {
        $this->authorize('delete', $grade);

        $grade->delete();

        return redirect()->route('grades.index')->with('success', 'Ocena usunięta!');
    }
}
