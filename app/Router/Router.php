<?php

namespace App\Router;

use App\Request\Request;
use RuntimeException;

class Router
{
    public function handler(array $routes, Request $request)
    {
        foreach ($routes as $route) {
            if ($route->getPath() === $request->getPath()) {
                if ($route->getMethod() === $request->getMethod()) {
                    return $route;
                }

                throw new RuntimeException("Некорректный метод . {$request->getMethod()}");
            }
        }
        throw new RuntimeException("Некорректный маршрут . {$request->getPath()}");
    }
}
