# Laravel Docker Template

Ambiente base para desenvolvimento de projetos Laravel com Docker.

## Tecnologias

- PHP 8.4
- Laravel
- PostgreSQL 17
- Nginx
- Composer
- Docker Compose

## Criar um novo projeto

1. Copiar esta pasta para uma nova localização.
2. Editar o ficheiro `.env` da raiz.
3. Definir um `COMPOSE_PROJECT_NAME` único.
4. Definir uma `APP_PORT` disponível.
5. Definir uma `DB_PORT` disponível.
6. Definir as credenciais da base de dados.

## Configurar Laravel

1. Copiar `.env.example` da raiz para `.env`, caso ainda não exista.
2. Copiar `src/.env.example` para `src/.env`.
3. Configurar `APP_NAME` e `APP_URL`.
4. Confirmar as credenciais PostgreSQL.
5. Iniciar os containers:

   ```bash
   docker compose up -d --build
   ```

6. Instalar as dependências:

   ```bash
   docker compose exec app composer install
   ```

7. Gerar uma nova chave:

   ```bash
   docker compose exec app php artisan key:generate
   ```

## Executar migrations

```bash
docker compose exec app php artisan migrate
```

## Consultar containers

```bash
docker compose ps
```

## Parar o projeto

```bash
docker compose down
```

## Importante

- Cada projeto deve ter um `COMPOSE_PROJECT_NAME` diferente.
- Cada projeto deve utilizar portas externas disponíveis.
- Cada projeto utiliza o seu próprio volume PostgreSQL.
- Não reutilizar a `APP_KEY` entre projetos.
- Não partilhar os ficheiros `.env`.
- Não utilizar `docker compose down -v` se quiser preservar os dados da base de dados.