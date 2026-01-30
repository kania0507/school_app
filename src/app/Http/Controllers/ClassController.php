<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function students(ClassModel $class)
    {
        $this->authorize('view', $class);

        return response()->json(
        $class->students()
            ->select('users.id', 'users.name')
            ->get()
    	);
    }

    public function subjects(ClassModel $class)
    {
        $this->authorize('view', $class);

        $teacher = auth()->user();

        return $class->subjects()
            ->whereHas('teachers', fn ($q) =>
                $q->where('users.id', $teacher->id)
            )
            ->select('subjects.id', 'subjects.name')
	    ->orderBy('name')
            ->get();
    }
}
