Verificar se o Composer esta instalado
### composer -v

Iniciar o composer como comando abaixo
### composer init

Dependencias do projeto
robmorgan/phinx
twig/twig
vlucas/phpdotenv

Para instaslar as dependencias utilize o comando baixo e a dependencia exemplo abaixo
### composer require robmorgan/phinx

Para criar o arquivo "phinx.php" utilize o comando abaixo
### vendor/bin/phinx init -f php 

Testar as configurações do "phinx.php"
### vendor/bin/phinx test

Comando para criar a migração
### vendor/bin/phinx create Usuarios

Comando para atulizar colunas
### vendor/bin/phinx create AddColumn(Nome da coluna)

Para reverter alterações realizadas na tablea cria utilize o comando de rollback
### vendor/bin/phinx rollback

Para criar a Seed pelo php phinx utilize o comando abaixo
### vendor/bin/phinx seed:create AddUsuario

Comando para executar a seed
### vendor/bin/phinx seed:run