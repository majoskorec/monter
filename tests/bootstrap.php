<?php

declare(strict_types=1);

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = new Dotenv();
$dotenv->bootEnv(dirname(__DIR__) . '/.env');
// Symfony CLI can export development values before PHPUnit starts.
$dotenv->overload(dirname(__DIR__) . '/.env.test');
