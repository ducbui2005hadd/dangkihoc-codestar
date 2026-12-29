<?php

namespace App\Repositories;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;

class JsonStudentRepository implements StudentRepositoryInterface
{
    private string $filePath;

    public function __construct(?string $filePath = null)
    {
        $this->filePath = $filePath ?? dirname(__DIR__, 2) . '/data/users.json';
    }

    public function findById(string $id): ?Student
    {
        foreach ($this->findAll() as $student) {
            if ($student->getId() === $id) {
                return $student;
            }
        }

        return null;
    }

    public function findByEmail(string $email): ?Student
    {
        foreach ($this->findAll() as $student) {
            if (strcasecmp($student->getEmail(), $email) === 0) {
                return $student;
            }
        }

        return null;
    }

    public function findAll(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $handle = fopen($this->filePath, 'r');

        if ($handle === false) {
            throw new \RuntimeException('Cannot open users data file.');
        }

        try {
            if (!flock($handle, LOCK_SH)) {
                throw new \RuntimeException('Cannot lock users data file.');
            }

            $content = stream_get_contents($handle);
            $data = json_decode($content ?: '[]', true);

            if (!is_array($data)) {
                throw new \RuntimeException('Invalid users JSON data.');
            }

            $students = [];

            foreach ($data as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $students[] = Student::fromArray($item);
            }

            return $students;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    public function save(Student $student): bool
    {
        $handle = fopen($this->filePath, 'c+');

        if ($handle === false) {
            throw new \RuntimeException('Cannot open users data file.');
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new \RuntimeException('Cannot lock users data file.');
            }

            rewind($handle);
            $content = stream_get_contents($handle);
            $data = json_decode($content ?: '[]', true);

            if (!is_array($data)) {
                throw new \RuntimeException('Invalid users JSON data.');
            }

            $updated = false;

            foreach ($data as $index => $item) {
                if (($item['id'] ?? '') === $student->getId()) {
                    $data[$index] = $student->toArray();
                    $updated = true;
                    break;
                }
            }

            if (!$updated) {
                $data[] = $student->toArray();
            }

            $json = json_encode(
                $data,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            );

            if ($json === false) {
                throw new \RuntimeException('Cannot encode users JSON data.');
            }

            rewind($handle);
            ftruncate($handle, 0);

            return fwrite($handle, $json) !== false;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    public function delete(string $id): bool
    {
        $handle = fopen($this->filePath, 'c+');

        if ($handle === false) {
            throw new \RuntimeException('Cannot open users data file.');
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                throw new \RuntimeException('Cannot lock users data file.');
            }

            rewind($handle);
            $content = stream_get_contents($handle);
            $data = json_decode($content ?: '[]', true);

            if (!is_array($data)) {
                throw new \RuntimeException('Invalid users JSON data.');
            }

            $filtered = array_values(array_filter(
                $data,
                fn ($item) => ($item['id'] ?? '') !== $id
            ));

            if (count($filtered) === count($data)) {
                return false;
            }

            $json = json_encode(
                $filtered,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            );

            if ($json === false) {
                throw new \RuntimeException('Cannot encode users JSON data.');
            }

            rewind($handle);
            ftruncate($handle, 0);

            return fwrite($handle, $json) !== false;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}