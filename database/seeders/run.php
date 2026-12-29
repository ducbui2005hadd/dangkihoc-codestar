<?php

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';
require_once __DIR__ . '/DatabaseSeeder.php';

use Database\Seeders\DatabaseSeeder;

$seeder = new DatabaseSeeder();
$seeder->run();