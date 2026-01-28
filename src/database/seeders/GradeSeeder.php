<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        Grade::create([
            'student_id' => 3,
            'teacher_id' => 2,
            'class_id' => 1,
            'subject_id' => 1,
            'grade' => 4.0,
            'comment' => 'Sprawdzian',
        ]);

	Grade::create([
            'student_id' => 3,
            'teacher_id' => 2,
            'class_id' => 1,
            'subject_id' => 1,
            'grade' => 5.0,
            'comment' => 'Kartkówka',
        ]);
    }
}
