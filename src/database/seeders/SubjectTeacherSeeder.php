<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectTeacherSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('subject_teacher')->insert([
            'subject_id' => 1,
            'teacher_id' => 2,
        ]);
    }
}
