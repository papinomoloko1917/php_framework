<?php

declare(strict_types=1);

namespace App\Container;

use App\Dispatcher\Dispatcher;
use App\Request\Request;
use App\Router\Router;

class Container
{
    public readonly array $routes;
    public readonly Request $request;
    public readonly Router $router;
    public readonly Dispatcher $dispatcher;

    public function __construct()
    {
        $this->registerServices();
    }

    public function registerServices(): void
    {
        $this->routes = require dirname(__DIR__) . '/routes/routes.php';

        $this->request = new Request;

        $this->router = new Router(
            $this->routes,
            $this->request,
        );

        $this->dispatcher = new Dispatcher;
    }
}
