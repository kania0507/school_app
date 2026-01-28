<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
        	RoleSeeder::class,
        	UserSeeder::class,
        	SubjectSeeder::class,
        	ClassSeeder::class,
        	SubjectTeacherSeeder::class,
        	ClassStudentSeeder::class,
        	GradeSeeder::class,
    	]);

    }
}
