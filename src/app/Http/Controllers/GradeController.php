<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreGradeRequest;
use App\Http\Requests\UpdateGradeRequest;

class GradeController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Grade::class, 'grade');
    }

    public function index()
    {
        $user = auth()->user();

        $grades = Grade::query()
            ->when($user->hasRole('teacher'), fn ($q) =>
                $q->where('teacher_id', $user->id)
            )
            ->when($user->hasRole('student'), fn ($q) =>
                $q->where('student_id', $user->id)
            )
            ->with(['student', 'subject', 'class'])
            ->get();

        return Inertia::render('Grades/Index', [
            'grades' => $grades
        ]);
    }

    public function create()
    {
        $user = auth()->user();

        return Inertia::render('Grades/Create', [
            'students' => User::role('student')->get(),
            'subjects' => Subject::whereHas('teachers', fn ($q) =>
                $q->where('users.id', $user->id)
            )->get(),
            'classes' => ClassModel::all(),
        ]);
    }

    public function store(StoreGradeRequest $request)
    {
        Grade::create([
            ...$request->validated(),
            'teacher_id' => auth()->id(),
        ]);

        return redirect()
            ->route('grades.index')
            ->with('success', 'Ocena dodana');
    }

    public function edit(Grade $grade)
    {
        return Inertia::render('Grades/Edit', [
            'grade' => $grade,
            'students' => User::role('student')->get(),
            'subjects' => Subject::all(),
            'classes' => ClassModel::all(),
        ]);
    }

    public function update(UpdateGradeRequest $request, Grade $grade)
    {
        $grade->update($request->validated());

        return redirect()
            ->route('grades.index')
            ->with('success', 'Ocena zaktualizowana');
    }

    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()
            ->route('grades.index')
            ->with('success', 'Ocena usunięta');
    }
}
