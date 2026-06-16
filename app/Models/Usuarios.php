<?php

namespace App\Models;

use App\Core\Database;
use PDO;
use Exception;

class Usuarios
{


    private ?int $id = null;
    private string $nome;
    private string $email;
    private string $senha;

    public function __set(string $atributo, mixed $valor): void
    {
        if (!property_exists($this, $atributo)) {
            throw new \Exception("Atributo {$atributo} não existe !");
        }
        $this->$atributo = $valor;
    }

    public function __get(string $atributo): mixed
    {
        if (!property_exists($this, $atributo)) {
            throw new \Exception("Atributo {$atributo} Não existe !");
        }

        return $this->$atributo;
    }

    public function listarTodos(): array 
    {
        $pdo = Database::conectar();

        $sql = " SELECT *
                 FROM usuarios
                 ORDER BY id DESC";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscaPorEmail(string $email): array|false
    {
        $pdo = Database::conectar();

        $sql = "SELECT *
                FROM usuarios
                where email = :email";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":email" => $email,        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function cadastrar(): bool
    {
        $pdo = Database::conectar();

        $sql = "INSERT INTO usuarios
                    (nome, email, senha)
                VALUES
                    (:nome, :email, :senha)";

        $stmt =  $pdo->prepare($sql);

        return $stmt->execute([
            ':nome'=> $this->nome,
            ':email' => $this->email,
            ':senha' => password_hash($this->senha, PASSWORD_DEFAULT),
        ]);
    }
}
