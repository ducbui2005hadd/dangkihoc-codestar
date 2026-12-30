<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Registration>
 */
class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        $course = Course::query()->inRandomOrder()->first()
            ?? Course::factory()->create();

        $courseClass = $course->classes()->inRandomOrder()->first();

        return [
            'user_id' => User::factory(),
            'course_id' => $course->id,
            'class_id' => $courseClass?->id,
            'fullname' => fake()->name(),
            'phone' => fake()->numerify('09########'),
            'image' => null,
        ];
    }
}