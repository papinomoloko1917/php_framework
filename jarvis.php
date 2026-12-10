<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

/** На данный момент jarvis - это простейший скрипт, микроаналог laravel artisan,
 пердназначен прежде всего для создания рабочей таблицы в базе данных pgsql */

use App\Database\Database;

$command = $argv[1];

if ($command === 'migrate') {

    $database =  new Database;

    $conn = $database->conn();

    $conn->exec(
        'CREATE TABLE IF NOT EXISTS users(
id SERIAL PRIMARY KEY,
email VARCHAR(255) NOT NULL,
name VARCHAR(255) NOT NULL,
password VARCHAR(255) NOT NULL)'
    );

    echo "Миграция таблицы users прошла успешно" . PHP_EOL;
    exit(0);
}

echo "Неверная команда" . ' - ' . $command . PHP_EOL;
exit(1);
