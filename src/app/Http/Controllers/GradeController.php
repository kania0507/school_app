<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
use App\Models\Subject;
use App\Models\ClassModel;
use App\Http\Requests\StoreGradeRequest;
use App\Http\Requests\UpdateGradeRequest;
use Inertia\Inertia;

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
            ->when($user->role === 'teacher', function ($q) use ($user) {
                $q->where('teacher_id', $user->id);
            })
            ->when($user->role === 'student', function ($q) use ($user) {
                $q->where('student_id', $user->id);
            })
            ->with(['student', 'subject', 'class'])
            ->get();

        return Inertia::render('Grades/Index', [
            'grades' => $grades,
        ]);
    }

    public function create()
    {
        return Inertia::render('Grades/Create', [
            'students' => User::where('role', 'student')->get(),
            'classes'  => ClassModel::all(),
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
    $grade->load(['student', 'subject', 'class']);

    return Inertia::render('Grades/Edit', [
        'grade' => $grade,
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
