# Plataforma logada base em PHP

Starter simples em PHP para criar projetos com area autenticada, usuarios e permissoes basicas.

## O que vem pronto

- Login e logout com sessao
- Protecao CSRF em formularios
- Senhas com `password_hash`
- Mini MVC com controllers, models, views e router
- Layout interno com sidebar, topbar e menu de conta
- Cadastro de usuarios
- Troca de senha pelo proprio usuario
- Reset de senha de usuarios pelo administrador
- Perfil `admin` e `user`

## Requisitos

- PHP 8.1 ou superior
- MySQL ou MariaDB
- Laragon, Apache/Nginx ou servidor embutido do PHP

## Como iniciar um novo projeto

1. Copie esta pasta para o nome do novo projeto.
2. Ajuste o arquivo `.env`.
3. Importe o schema em `sql/schema.sql`.
4. Entre com o usuario inicial criado pelo schema.
5. Troque a senha inicial antes de usar em qualquer ambiente real.
6. Comece seus modulos novos criando controller, model e view.

## Configuracao

Exemplo de `.env`:

```text
APP_NAME=Portal Base
APP_BASE_PATH=/plataforma_logada

DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=platform_base
DB_USERNAME=root
DB_PASSWORD=
```

Use `APP_BASE_PATH` quando o projeto estiver em uma subpasta do servidor, como `/meu_projeto`.
Se rodar na raiz de um host ou no servidor embutido do PHP, deixe vazio:

```text
APP_BASE_PATH=
```

## Banco de dados

Importe o schema:

```sql
SOURCE sql/schema.sql;
```

Ou use phpMyAdmin/Adminer para importar `sql/schema.sql`.

O schema cria um usuario administrador inicial para desenvolvimento:

```text
Email: admin@teste.com
Senha: 123456
```

Troque essa senha ou remova esse seed antes de publicar um projeto real.

## Servidor local

Na raiz do projeto:

```bash
php -S localhost:8000
```

Acesse:

```text
http://localhost:8000/
```

## Rotas principais

As rotas usam a query `p`:

- `auth/login`: formulario de login
- `auth/logout`: sair
- `dashboard/index`: area privada inicial
- `user/index`: listar usuarios, permitido para administradores
- `user/create`: cadastrar usuario
- `user/changePassword`: trocar a propria senha
- `user/resetPassword`: resetar senha de usuario, permitido para administradores

## Estrutura

```text
app/
  Config/        configuracao e conexao com banco
  Controllers/   fluxo das paginas
  Core/          controller base, model base e router
  Models/        acesso a dados
  Views/         telas e layout
public/css/      estilos
sql/             schema inicial
storage/         arquivos gerados em runtime
```

## Producao

Antes de publicar, configure HTTPS, permissoes corretas em `storage/`, backups do banco e uma politica de usuarios/senhas adequada ao projeto.
