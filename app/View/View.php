<?php

declare(strict_types=1);

namespace App\View;

class View
{
    public function render(string $name, array $data = [])
    {
        extract($data);

        ob_start();
        require dirname(__DIR__, 2) . "/app/public/views/pages/{$name}.php";
        $content = ob_get_clean();

        ob_start();
        require dirname(__DIR__, 2) . "/app/public/views/layouts/app.layout.php";
        $layout = ob_get_clean();

        return $layout;
    }
}
