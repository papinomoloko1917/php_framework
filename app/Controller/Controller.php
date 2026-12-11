<?php

declare(strict_types=1);

namespace App\Controller;

use App\Response\Response;
use App\View\View;

abstract class Controller
{
    public function __construct(
        protected View $view,
        protected Response $response,
    ) {}

    public function view(string $name, array $data = []): string
    {
        return $this->view->render($name, $data);
    }
}
