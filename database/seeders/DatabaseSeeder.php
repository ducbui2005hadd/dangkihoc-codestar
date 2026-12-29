<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Repositories\JsonStudentRepository;

class DatabaseSeeder
{
    public function run(): void
    {
        $dataDirectory = dirname(__DIR__, 2) . '/data';

        if (!is_dir($dataDirectory)) {
            mkdir($dataDirectory, 0775, true);
        }

        $repository = new JsonStudentRepository();

        $users = $repository->findAll();

        $accounts = [
            [
                'id' => 'seed-admin-001',
                'username' => 'admin',
                'email' => '',
                'password' => 'Admin@12345',
                'role' => 'admin',
                'status' => 'active',
            ],
            [
                'id' => 'seed-student-001',
                'username' => 'student@example.com',
                'email' => 'student@example.com',
                'password' => 'Student@12345',
                'role' => 'student',
                'status' => 'active',
            ],
        ];

        foreach ($accounts as $account) {
            $exists = false;

            foreach ($users as $user) {
                if (
                    $user->getUsername() === $account['username']
                ) {
                    $exists = true;
                    break;
                }
            }

            if ($exists) {
                continue;
            }

            $student = new Student(
                $account['id'],
                $account['username'],
                $account['email'],
                password_hash($account['password'], PASSWORD_DEFAULT),
                $account['role'],
                $account['status']
            );

            $repository->save($student);
        }

        $registrationsFile = $dataDirectory . '/registrations.json';

        if (!file_exists($registrationsFile)) {
            file_put_contents($registrationsFile, "[]");
        }

        echo "Database seeding completed successfully.\n";
    }
}
