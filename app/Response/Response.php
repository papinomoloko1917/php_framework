<?php

namespace App\Response;

class Response
{
    public static function redirect(string $path)
    {
        header("Location: {$path}");

        exit();
    }
}
