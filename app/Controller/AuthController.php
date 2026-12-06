<?php

declare(strict_types=1);

namespace App\Controller;

use App\View\View;

class AuthController extends Controller
{
    public function create(): string
    {
        return $this->view('auth/register');
    }

    public function store(): string
    {
        return 'asdasdas';
    }
}
