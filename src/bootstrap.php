<?php

use App\Exceptions\ExceptionHandler;
use App\Logging\AppLogger;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$logger = new AppLogger();

$exceptionHandler = new ExceptionHandler($logger);
$exceptionHandler->register();

return [
    'logger' => $logger,
    'exceptionHandler' => $exceptionHandler,
];