<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = \App\Models\Course::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'price' => $this->faker->randomFloat(2, 50, 500),
            'videos_count' => $this->faker->numberBetween(5, 50),
            'image' => 'courses/' . $this->faker->imageUrl(640, 480, 'education', true)
        ];
    }
}