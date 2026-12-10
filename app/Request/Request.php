<?php

namespace App\Request;

class Request
{
    private string $url;
    private string $method;
    private string $path;

    public function __construct()
    {
        $this->createFromGlobals();
    }


    public function createFromGlobals(): void
    {
        $this->url = $_SERVER['REQUEST_URI'] ?? '/';

        $this->method = strtoupper($_SERVER['REQUEST_METHOD']) ?? 'GET';

        $this->path = rtrim(parse_url($this->url, PHP_URL_PATH) ?: '/', '/') ?: '/';
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public static function input(string $value): string
    {
        return $_REQUEST[$value] ?? '';
    }
}
