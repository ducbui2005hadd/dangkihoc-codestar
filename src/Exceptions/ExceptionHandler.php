<?php

namespace App\Exceptions;

use App\Logging\AppLogger;
use Throwable;

class ExceptionHandler
{
    public function __construct(
        private AppLogger $logger
    ) {
    }

    public function handle(Throwable $exception): void
    {
        $this->logger->error(
            $exception->getMessage(),
            [
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'exception' => get_class($exception),
            ]
        );

        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=UTF-8');
        }

        echo '<h1>Đã xảy ra lỗi hệ thống</h1>';
        echo '<p>Vui lòng thử lại sau.</p>';
    }

    public function register(): void
    {
        set_exception_handler([$this, 'handle']);
    }
}