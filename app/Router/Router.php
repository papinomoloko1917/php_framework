<?php

namespace App\Router;

use App\Request\Request;
use RuntimeException;

class Router
{
    public function __construct(
        public array $routes,
        public Request $request,
    ) {}

    public function handler()
    {
        foreach ($this->routes as $route) {
            if ($route->getPath() === $this->request->getPath()) {
                if ($route->getMethod() === $this->request->getMethod()) {
                    return $route;
                }

                throw new RuntimeException("Некорректный метод . {$this->request->getMethod()}");
            }
        }
        throw new RuntimeException("Некорректный маршрут . {$this->request->getPath()}");
    }
}
