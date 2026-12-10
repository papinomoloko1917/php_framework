<?php

declare(strict_types=1);

namespace App\Container;

use App\Database\Database;
use App\Dispatcher\Dispatcher;
use App\Request\Request;
use App\Router\Router;
use App\Services\ControllerManager;
use App\View\View;

class Container
{
    public readonly array $routes;
    public readonly Request $request;
    public readonly Router $router;
    public readonly Dispatcher $dispatcher;
    public readonly View $view;
    public readonly Database $database;
    public readonly ControllerManager $controllerManager;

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

        $this->view = new View;

        $this->controllerManager = new ControllerManager;

        $this->database = new Database;

        $this->dispatcher = new Dispatcher(
            $this->view,
            $this->controllerManager,
            $this->database,
            $this->request,
        );
    }
}
