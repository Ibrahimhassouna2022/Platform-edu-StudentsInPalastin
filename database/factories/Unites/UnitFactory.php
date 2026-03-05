<?php

namespace Database\Factories\Unites;

use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Unit::class; 

    public function definition(): array
    {
        // course_id,title,description,order
        return [
           'course_id'=>$this->faker->numberBetween(1,2),
           'title'=>$this->faker->sentence(3),
           'description'=>$this->faker->sentence(10),
           'order'=>$this->faker->numberBetween(1,11),
        ];
    }
}
