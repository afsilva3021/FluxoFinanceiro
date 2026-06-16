<?php

namespace App\Services;

use App\Models\Usuarios;

class AuthService
{
    private Usuarios $usuariosModel;

    public function __construct()
    {
        $this->usuariosModel = new Usuarios();
    }

    public function autenticar(string $email, string $senha): bool
    {
        $usuario = $this->usuariosModel->buscaPorEmail($email);

        if (!$usuario) {
            return false;
        }

        if (!password_hash($senha, $usuario['senha'])) {
            return false;
        }

        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nome' => $usuario['nome'],
            'email' => $usuario['email'],
        ];

        return true;
    }

    public function usuarioLogado(): bool
    {
        return isset($_SESSION['usuario']);
    }

    public function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public function logout(): void
    {
        unset($_SESSION['usuario']);

        session_destroy();
    }
}
