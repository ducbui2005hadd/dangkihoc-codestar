<?php

namespace App\Logging;

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Level;

class AppLogger
{
    private Logger $logger;

    public function __construct()
    {
        $this->logger = new Logger('codestar');

        $logDirectory = dirname(__DIR__, 2) . '/logs';

        if (!is_dir($logDirectory)) {
            mkdir($logDirectory, 0775, true);
        }

        $this->logger->pushHandler(
            new StreamHandler($logDirectory . '/app.log', Level::Debug)
        );
    }

    public function info(string $message, array $context = []): void
    {
        $this->logger->info($message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->logger->warning($message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->logger->error($message, $context);
    }
}