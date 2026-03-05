<?php

namespace Database\Seeders\courses;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
class CourseSeeder extends Seeder
{
  
    public function run(): void
    {
       Course::query()->insert([
        [
            'title' => '1 دورة شاملة في اللغة العربية',
            'description' => '1 دورة شاملة في اللغة العربية',
            'image' => 'images/course1.jfif',
            'price' => 120,
            'videos_count'=>25,
            'created_at' => now(),
            'updated_at' => now(),
        ] , 
        [
            'title' => 'دورة شاملة في اللغة العربية 2',
            'description' => '2 دورة شاملة في القواعد والنحو ',
            'image' => 'images/course2.jfif',
            'price' => 100, 
             'videos_count'=>25,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    ]);

    }
}
