<?php

declare(strict_types=1);

namespace App\Dispatcher;

use App\Database\Database;
use App\Request\Request;
use App\Response\Response;
use App\Route\Route;
use App\Services\ControllerManager;
use App\Validator\AuthValidator;
use App\View\View;
use Closure;

class Dispatcher
{
    public function __construct(
        public View $view,
        public ControllerManager $controllerManager,
        public Database $database,
        public Request $request,
        public Response $response,
        public AuthValidator $authValidator,
    ) {}

    public function dispatch(Route $route): mixed
    {
        if ($route->getHandler() instanceof Closure) {
            return $route->getHandler()();
        }

        [$handler, $method] = $route->getHandler();

        $needDb = $this->controllerManager->handle($handler);

        if ($needDb) {
            $controller = new $handler(
                $this->view,
                $this->response,
                $this->authValidator,
                $this->database,
                $this->request,
            );
        } else {
            $controller = new $handler(
                $this->view,
                $this->response,
            );
        }

        return $controller->$method();
    }
}
