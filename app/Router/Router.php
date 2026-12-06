<?php

namespace App\Router;

use App\Request\Request;
use App\Route\Route;
use RuntimeException;

class Router
{
    public function __construct(
        public array $routes,
        public Request $request,
    ) {}

    public function handler(): Route
    {
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if ($this->request->getPath() !== $route->getPath()) {
                continue;
            }

            $pathMatched = true;

            if ($this->request->getMethod() === $route->getMethod()) {
                return $route;
            }
        }

        if ($pathMatched) {
            throw new RuntimeException(
                "Метод {$this->request->getMethod()} не поддерживается для {$this->request->getPath()}",
                405
            );
        }

        throw new RuntimeException(
            "Маршрут {$this->request->getPath()} не найден",
            404
        );
    }
}
