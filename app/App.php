<?php

declare(strict_types=1);

namespace App;

use App\Container\Container;

class App
{
    private readonly Container $container;

    public function __construct()
    {
        $this->container = new Container;
    }

    public function run()
    {
        $routes = require __DIR__ . '/routes/routes.php';

        $route = $this->container
            ->router
            ->handler();

        $page = $this->container->dispatcher->dispatch($route);

        echo $page;
    }
}
