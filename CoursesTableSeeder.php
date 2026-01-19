<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CoursesTableSeeder extends Seeder
{
    public function run(): void
    {
        Course::create(['name' => 'Computer Science', 'fee' => 1200]);
        Course::create(['name' => 'Mathematics', 'fee' => 1000]);
        Course::create(['name' => 'Physics', 'fee' => 1100]);
    }
}
