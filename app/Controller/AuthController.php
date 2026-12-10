<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database\Database;
use App\View\View;
use App\Request\Request;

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

    public function store(): void
    {
        $name = Request::input('name');

        $email = Request::input('email');

        $password = Request::input('password');

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (
        name, email, password
        ) VALUES (
        :name, :email, :password
        )";

        $stmt = $this->database->conn()->prepare($sql);

        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
        ]);

        header('Location: /');
        exit();
    }
}
