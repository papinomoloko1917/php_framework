<?php

declare(strict_types=1);

session_start();

use App\Database\Database;

define('APP_PATH', dirname(__DIR__, 2) . '/vendor/autoload.php');

require APP_PATH;

use App\App;

$app = new App;

$app->run();
