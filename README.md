## Dogs API

API simples para cadastro e consulta de cães.

### Requisitos

- PHP 8+
- Composer
- Banco de dados configurado no .env

### Instalação

1. Instale as dependências:

```bash
composer install
```

2. Configure o .env (copie do .env.example) e ajuste o banco de dados.

3. Gere a chave da aplicação:

```bash
php artisan key:generate
```

4. Rode as migrations:

```bash
php artisan migrate
```

5. Inicie o servidor:

```bash
php artisan serve
```

### Documentação da API (Swagger UI)

A documentação estática está em [public/docs.html](public/docs.html) e consome o arquivo [public/openapi.yaml](public/openapi.yaml).

Com o servidor rodando, acesse:

- http://127.0.0.1:8000/docs.html

### Endpoints principais

- GET /api/dogs — lista todos os cães
- POST /api/dogs — cria um cão
- GET /api/dogs/{id} — busca por ID
- PUT /api/dogs/{id} — atualiza por ID
- DELETE /api/dogs/{id} — remove por ID

### Exemplo de payload

```json
{
    "raca": "Labrador",
    "nome": "Rex"
}
```
