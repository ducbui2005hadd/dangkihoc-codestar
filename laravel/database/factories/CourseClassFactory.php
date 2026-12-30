<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\CourseClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseClass>
 */
class CourseClassFactory extends Factory
{
    protected $model = CourseClass::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'name' => 'Class ' . fake()->unique()->bothify('??-###'),
            'start_date' => fake()->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'end_date' => fake()->dateTimeBetween('+2 months', '+4 months')->format('Y-m-d'),
            'status' => 'active',
        ];
    }
}