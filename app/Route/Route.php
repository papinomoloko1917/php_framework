<?php

declare(strict_types=1);

namespace App\Route;

use Closure;

class Route
{
    public function __construct(
        private string $method,
        private string $path,
        private mixed $handler,
    ) {}

    public static function get(string $path, mixed $handler): self
    {
        return new self(
            method: 'GET',
            path: $path,
            handler: $handler,
        );
    }

    public static function post(string $path, mixed $handler): self
    {
        return new self(
            method: 'POST',
            path: $path,
            handler: $handler,
        );
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getHandler(): mixed
    {
        return $this->handler;
    }
}
