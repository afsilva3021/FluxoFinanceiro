<?php

namespace App\Core;

use PDO;
use PDOException;
use Dotenv\Dotenv;

class Database
{
    private static ?PDO $conexao = null;

    public static function conectar(): PDO
    {

        if (self::$conexao === null) {
            $dotenv = Dotenv::createImmutable(__DIR__ . "/../../");
            $dotenv->load();
            try {

                $host = $_ENV['DB_HOST'] ?? 'localhost';
                $dbname = $_ENV['DB_NAME'] ?? 'fluxo';
                $user = $_ENV['DB_USER'] ?? 'admin';
                $pass = $_ENV['DB_PASS'] ?? 'Jonasmen@5533';
                $port = $_ENV['DB_PORT'] ??  '3306';

                $dsn = "mysql:host{$host};port={$port};dbname={$dbname};chartset=utf8mb4";
                self::$conexao = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                throw new PDOException('Erro ao conectar com o banco de dados.');
            }
        }
        return self::$conexao;
    }
}
