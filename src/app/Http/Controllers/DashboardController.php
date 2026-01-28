<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // === GRADES ===
        if ($user->isStudent()) {
            $grades = $user->receivedGrades();
        } elseif ($user->isTeacher()) {
            $grades = $user->givenGrades();
        } else {
            // admin
            $grades = \App\Models\Grade::query();
        }

        $data = [
            'grades' => $grades
                ->with([
                    'subject:id,name',
                    'class:id,name',
                    'teacher:id,name',
                    'student:id,name',
                ])
                ->select(
                    'id',
                    'student_id',
                    'teacher_id',
                    'class_id',
                    'subject_id',
                    'grade',
                    'comment',
                    'created_at'
                )
                ->latest()
                ->limit(50)
                ->get(),

            'classes' => $user->isStudent()
                ? $user->classes()->select('classes.id', 'classes.name')->get()
                : collect(),

            'teaching_classes' => $user->isTeacher()
                ? $user->subjects()->select('subjects.id', 'subjects.name')->get()
                : collect(),
        ];

        return Inertia::render('Dashboard', [
            'data' => $data,
            'userRole' => $user->role_name,
        ]);
    }
}
