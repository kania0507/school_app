<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClassStudentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('class_student')->insert([
            'class_id' => 1,
            'student_id' => 3,
        ]);
    }
}
