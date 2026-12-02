<?php

namespace Database\Seeders;

use App\Models\courses;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Courses::factory()->count(10)->create();
    }
}
