<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database\Database;
use App\View\View;
use App\Request\Request;
use App\Response\Response;
use App\Validator\AuthValidator;

class AuthController extends Controller
{

    public function __construct(
        View $view,
        Response $response,
        protected AuthValidator $authValidator,
        protected Database $database,
    ) {
        parent::__construct($view, $response);
    }

    public function create(): string
    {
        return $this->view('auth/register');
    }

    public function store(): void
    {
        $name = Request::input('name');

        $error[] = $this->authValidator->name($name);

        $email = Request::input('email');

        $error[] = $this->authValidator->email($email);

        $password = Request::input('password');

        $error[] = $this->authValidator->password($password);

        dd($error);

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

        Response::redirect('/');
    }
}
