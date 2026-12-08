<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database\Database;
use App\View\View;

class AuthController extends Controller
{

    public function __construct(
        View $view,
        protected Database $database,
    ) {
        parent::__construct($view);
    }

    public function create(): string
    {
        return $this->view('auth/register');
    }

    public function store(): string
    {
        if ($this->database->conn()) {
            return "Подключение к базе данных успешно";
        }

        return "Некорректное подключаение к базе данных";
    }
}
