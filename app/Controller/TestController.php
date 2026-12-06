<?php

declare(strict_types=1);

namespace App\Controller;

class TestController extends Controller
{
    public function index()
    {
        return $this->view('home', ['number' => 7,]);
    }
}
