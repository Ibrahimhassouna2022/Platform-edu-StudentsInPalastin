<?php

namespace Database\Factories\Lessons;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Lesson;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Lesson::class; // خطوة أساسية عند استخدام مجلدات فرعية

    public function definition(): array
    {
        return [
            'unit_id'=>$this->faker->numberBetween(1,10),
            'title'=>$this->faker->sentence(3),
            'order'=>$this->faker->numberBetween(1,11), 
            'duration_minutes'=>$this->faker->numberBetween(1,40),          
        ];
    }
}
