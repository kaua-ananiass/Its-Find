# itsfind

Sistema de achados e perdidos em PHP com MySQL, PDO e organização MVC/DAO.
Permite publicar objetos, buscar por nome, filtrar perdidos/encontrados e acessar
a gestão com login para editar ou excluir publicações.

## Executar com MAMP

1. Instale o MAMP para macOS e selecione PHP 8 ou superior e MySQL 8.
2. Configure a porta web como `8888` e a porta MySQL como `8889`.
3. Defina a pasta `public` deste projeto como Document Root e inicie os servidores.
4. Abra o phpMyAdmin pelo WebStart do MAMP e importe `database.sql` em um banco novo.
5. Confira a conexão em `app/configuracao.php`: host `127.0.0.1`, porta `8889`,
   banco `achados_perdidos`, usuário `root` e senha `root`.
6. Acesse <http://localhost:8888>.

As configurações também aceitam as variáveis de ambiente `DB_HOST`, `DB_PORT`,
`DB_NOME`, `DB_USUARIO` e `DB_SENHA`. O upload precisa das extensões PHP `gd` e
`fileinfo`, além de permissão de escrita em `public/uploads`. A conexão usa `pdo_mysql`.

A conta inicial de gestão é `admin@itsfind.test`, com senha `Itsfind@2026`.
Essa conta serve para demonstração local; altere suas credenciais antes de disponibilizar o sistema.
O banco inicia sem publicações; cadastre os objetos pelo site.

## Arquivos principais

- `public/index.php`: recebe as requisições e escolhe o controller.
- `app/controllers`: controla as ações do mural e da gestão.
- `app/models`: valida os dados e trata as fotos.
- `app/dao`: consulta e grava os registros com SQL e PDO.
- `app/views`: telas do sistema.
- `app/Database.php` e `app/configuracao.php`: conexão e configurações.
- `database.sql`: cria as quatro tabelas e os cadastros iniciais.

O banco relaciona `publicacoes` com `categorias` e `locais`. A tabela `usuarios`
guarda as contas que acessam a gestão. As fotos são armazenadas em `public/uploads`
e não são enviadas ao GitHub.
