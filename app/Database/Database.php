<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

class Database
{
    public string $dbname;
    public string $hostname;
    public string $port;
    public string $username;
    public string $password;

    public function __construct()
    {
        $this->dbname = $this->getEnv('DB_DATABASE');
        $this->hostname = $this->getEnv('DB_HOST');
        $this->port = $this->getEnv('DB_PORT');
        $this->username = $this->getEnv('DB_USERNAME');
        $this->password = $this->getEnv('DB_PASSWORD');
    }
    public function conn(): PDO
    {
        $dsn = "pgsql:dbname={$this->dbname};host={$this->hostname}";

        return new PDO(
            $dsn,
            $this->username,
            $this->password
        );
    }

    private function getEnv(string $value): string
    {
        if (getenv($value)) {
            return getenv($value);
        }

        return '';
    }
}
