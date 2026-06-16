<?php

declare(strict_types=1);

use Phinx\Seed\AbstractSeed;

class AddUsuario extends AbstractSeed
{
    /**
     * https://book.cakephp.org/phinx/0/en/seeding.html
     */
    public function run(): void
    {
        $dados = [
            [
                'nome' => 'Alex',
                'email' => 'admin@admin.com.br',
                'senha' => password_hash('Jonasmen@5533', PASSWORD_DEFAULT),
                'create' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
        ];

        $usuario = $this->table('usuarios');
        $usuario->insert($dados)->save();
    }
}
