<?php

namespace App\Services;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;

class StudentService
{
    public function __construct(
        private StudentRepositoryInterface $studentRepository
    ) {
    }

    public function getAllStudents(): array
    {
        return array_values(array_filter(
            $this->studentRepository->findAll(),
            fn (Student $student) => $student->getRole() === 'student'
        ));
    }

    public function getStudentById(string $id): ?Student
    {
        $student = $this->studentRepository->findById($id);

        if ($student === null || $student->getRole() !== 'student') {
            return null;
        }

        return $student;
    }

    public function getStudentByEmail(string $email): ?Student
    {
        $student = $this->studentRepository->findByEmail($email);

        if ($student === null || $student->getRole() !== 'student') {
            return null;
        }

        return $student;
    }

    public function saveStudent(Student $student): bool
    {
        if ($student->getRole() !== 'student') {
            throw new \InvalidArgumentException(
                'Only student accounts can be saved through StudentService.'
            );
        }

        return $this->studentRepository->save($student);
    }
}