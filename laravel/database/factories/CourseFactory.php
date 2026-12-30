<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'PHP Web Development',
                'Java Programming',
                'Python Fundamentals',
                'Laravel Framework',
                'ReactJS Development',
                'Database Design',
            ]),
            'description' => fake()->sentence(12),
            'fee' => fake()->numberBetween(1000000, 10000000),
            'duration' => fake()->numberBetween(30, 180),
            'status' => 'active',
        ];
    }
}