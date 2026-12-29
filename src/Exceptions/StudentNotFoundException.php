<?php

namespace App\Exceptions;

class StudentNotFoundException extends \RuntimeException
{
    public function __construct(string $message = 'Student not found.')
    {
        parent::__construct($message);
    }
}