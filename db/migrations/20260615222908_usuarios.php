<?php

declare(strict_types=1);

use Phinx\Db\Action\AddColumn;
use Phinx\Migration\AbstractMigration;

final class Usuarios extends AbstractMigration
{

    // https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method

    public function change(): void
    {
        $table = $this->table('usuarios');
        $table->addColumn('nome', 'string')
                ->addColumn('email', 'string')
                ->addColumn('senha', 'string')
                ->addColumn('create', 'datetime')
                ->addColumn('modified', 'datetime')
                ->create();
    }
}
