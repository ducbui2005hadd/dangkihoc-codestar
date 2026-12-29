<?php

namespace App\Repositories\Contracts;

use App\Models\Student;

interface StudentRepositoryInterface
{
    public function findById(string $id): ?Student;

    public function findByEmail(string $email): ?Student;

    public function findAll(): array;

    public function save(Student $student): bool;

    public function delete(string $id): bool;
}