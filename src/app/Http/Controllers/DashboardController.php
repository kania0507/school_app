<?php
namespace App\Http\Controllers;
// use App\Models\ClassModel;
// use App\Models\Grade;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller {
    public function index() {
        $user = Auth::user();
        $data = [];
        
        $data['users_count'] = \App\Models\User::count();
        /*
        if ($user->role->name === 'admin') {
            $data['users_count'] = \App\Models\User::count();
            $data['classes_count'] = ClassModel::count();
        } elseif ($user->role->name === 'teacher') {
            $data['my_classes'] = ClassModel::where('teacher_id', $user->id)->with('students')->get();
            $data['grades_given'] = Grade::where('teacher_id', $user->id)->get();
        } else { // student
            $data['my_grades'] = Grade::where('student_id', $user->id)->get();
        }
        */

        return Inertia::render('Dashboard', [
            'user' => $user,
            'data' => $data
        ]);

    }
}
