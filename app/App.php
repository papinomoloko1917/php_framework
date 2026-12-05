<?php

declare(strict_types=1);

namespace App;

use App\Dispatcher\Dispatcher;
use App\Request\Request;
use App\Router\Router;

class App
{
    public function run()
    {
        $request = new Request;

        $router = new Router;

        $dispatcher = new Dispatcher;

        $routes = require __DIR__ . '/routes/routes.php';

        $route = $router->handler($routes, $request);

        $page = $dispatcher->dispatch($route);
    }
}
