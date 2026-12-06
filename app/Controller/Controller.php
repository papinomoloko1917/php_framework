<?php

declare(strict_types=1);

namespace App\Controller;

use App\View\View;

abstract class Controller
{
    public function __construct(public View $view) {}

    public function view(string $name, array $data = [])
    {
        $this->view = new View;

        return $this->view->render($name, $data);
    }
}
