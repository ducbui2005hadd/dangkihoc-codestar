<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Registration;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create admin account
        User::updateOrCreate(
            ['email' => 'admin@codestar.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // 2. Create Vietnamese students
$studentNames = [
    'Nguyễn Văn An',
    'Trần Thị Bình',
    'Lê Minh Đức',
    'Phạm Thu Hà',
    'Hoàng Quốc Bảo',
    'Vũ Ngọc Anh',
    'Đặng Tuấn Kiệt',
    'Bùi Phương Linh',
    'Đỗ Thành Nam',
    'Ngô Khánh Vy',
];

$students = collect();

foreach ($studentNames as $index => $name) {
    $number = $index + 1;

    $students->push(
        User::updateOrCreate(
            ['email' => "student{$number}@codestar.com"],
            [
                'name' => $name,
                'password' => Hash::make('Student@12345'),
                'role' => 'student',
                'status' => 'active',
            ]
        )
    );
}

        // 3. Create courses and classes
        $courseNames = [
            'PHP Web Development',
            'Java Programming',
            'Python Fundamentals',
            'Laravel Framework',
            'ReactJS Development',
        ];

        $courses = collect();

        foreach ($courseNames as $name) {
            $course = Course::updateOrCreate(
                ['name' => $name],
                [
                    'description' => "Learn {$name}",
                    'fee' => 3000000,
                    'duration' => 90,
                    'status' => 'active',
                ]
            );

            $courses->push($course);

            for ($i = 1; $i <= 2; $i++) {
                CourseClass::updateOrCreate(
                    [
                        'course_id' => $course->id,
                        'name' => "Class {$i}",
                    ],
                    [
                        'status' => 'active',
                    ]
                );
            }
        }

        // 4. Create registrations
        foreach ($students as $student) {
            $course = $courses->random();

            $courseClass = $course->classes()->first();

            Registration::firstOrCreate(
                [
                    'user_id' => $student->id,
                ],
                [
                    'course_id' => $course->id,
                    'class_id' => $courseClass->id,
                    'fullname' => $student->name,
                    'phone' => '0900000000',
                    'image' => null,
                ]
            );
        }
    }
}
