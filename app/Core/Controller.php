<?php

namespace App\Core;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

abstract class Controller
{
    protected Environment $twig;

    public function __construct()
    {
        $loader = new FilesystemLoader(
            dirname(__DIR__).'/Views'
        );

        $this->twig = new Environment($loader, [
            'cache' => false,
            'debug' => true
        ]);
    }

    protected function render(string $view, array $dados = []): void
    {
        echo $this->twig->render($view, $dados);
    }
}