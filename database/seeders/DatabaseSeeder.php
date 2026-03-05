<?php

namespace Database\Seeders;

use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\Unites\UnitSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
          $this->call([
        
            \Database\Seeders\Courses\CourseSeeder::class,
            \Database\Seeders\Unites\UnitSeeder::class,
            \Database\Seeders\Lessons\LessonSeeder::class,
    ]);

    }
}
