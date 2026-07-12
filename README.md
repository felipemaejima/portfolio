# Portfolio

Aplicação de portfólio profissional com painel administrativo. Um único usuário
**admin** edita todo o conteúdo; visitantes **não autenticados** apenas visualizam.

O projeto é um **monorepo** com dois artefatos independentes:

| Pasta   | O que é                                                                 |
|---------|-------------------------------------------------------------------------|
| `api/`  | API REST em **Laravel 13** (fonte única de dados)                        |
| `web/`  | SPA em **Vue 3 + Vite** (build estático) que consome a API              |
| `layout/` | Referência de design (Nocturne) usada como base visual da SPA         |
| `.specs/` | Especificações (contrato global + spec local da API)                  |

Não há SSR: o front é estático e a API é stateless (autenticação por Bearer token).

---

## Stack

**API** — Laravel 13 · PHP 8.3+ · PostgreSQL · Laravel Sanctum (API token) ·
dompdf (geração do CV) · Scramble (OpenAPI) · Pest (testes). Chaves primárias em
**UUID**, arquitetura **modular** por domínio (`app/Modules/`).

**Web** — Vue 3 · Vite · Vue Router · Pinia · axios.

**Infra** — Docker Compose (PostgreSQL + Adminer) para desenvolvimento.

---

## Pré-requisitos

- PHP 8.3+ com as extensões `pdo_pgsql`, `gd`, `zip`, `dom`
- Composer 2
- Node 18+ e npm
- Docker + Docker Compose (para o PostgreSQL local)

---

## Como rodar

### 1. Banco de dados (PostgreSQL)

Na raiz do projeto:

```bash
docker compose up -d
```

Isso sobe o PostgreSQL em `localhost:5432` e o Adminer (inspeção do banco) em
`http://localhost:8080`.

> Sem Docker? Basta ter um PostgreSQL acessível e ajustar as variáveis `DB_*` do
> `api/.env`.

### 2. API (`api/`)

```bash
cd api
cp .env.example .env
composer install
php artisan key:generate
```

Antes de semear o banco, defina as **credenciais do admin** no `api/.env`
(o admin é criado a partir delas; não há rota de cadastro público):

```dotenv
ADMIN_NAME="Seu Nome"
ADMIN_EMAIL=admin@exemplo.com
ADMIN_PASSWORD=uma-senha-forte
```

Então rode as migrations, o seeder do admin e suba o servidor:

```bash
php artisan migrate --seed
php artisan serve            # http://localhost:8000
```

A API fica disponível sob o prefixo **`/api/v1`** e a documentação OpenAPI
(gerada pelo Scramble) em **`http://localhost:8000/docs/api`** (acesso liberado
apenas em ambiente local por padrão).

### 3. Front-end (`web/`)

```bash
cd web
cp .env.example .env         # VITE_API_URL aponta para http://localhost:8000/api/v1
npm install
npm run dev                  # http://localhost:5173
```

- Site público: `http://localhost:5173`
- Área administrativa: `http://localhost:5173/admin/login` (use as credenciais do
  admin definidas no passo 2)

Build de produção: `npm run build` (gera `web/dist/`).

---

## Variáveis de ambiente (API)

| Variável | Descrição |
|----------|-----------|
| `DB_*` | Conexão PostgreSQL |
| `ADMIN_NAME` / `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Credenciais do admin, lidas pelo seeder |
| `FRONTEND_URL` | Origem permitida no CORS (padrão `http://localhost:5173`) |
| `SANCTUM_TOKEN_EXPIRATION` | Expiração do token em minutos (vazio = sem expiração) |
| `MEDIA_DISK` / `MEDIA_URL_TTL` | Disco de armazenamento de mídia e validade (min) das URLs assinadas |

Imagens e o PDF do CV são gravados em um disco **privado** e expostos por meio de
**URLs temporárias assinadas** — nunca por caminho público permanente.

---

## Endpoints (contrato)

Todas as rotas sob `/api/v1`. **Público** = leitura sem autenticação;
**Admin** = requer `Authorization: Bearer <token>`.

| Método | Rota | Acesso |
|--------|------|--------|
| POST | `/login` · `/logout` · `/refresh` · GET `/me` | Auth (Sanctum) |
| GET / PUT | `/profile` | Público / Admin (seção "Sobre") |
| GET | `/projects` · `/projects/{slug}` | Público |
| POST/PUT/DELETE | `/projects` | Admin (com upload de imagens) |
| GET | `/skill-categories` | Público (categorias + skills aninhadas) |
| POST/PUT/DELETE | `/skill-categories` · `/skills` | Admin |
| GET / write | `/experiences` · `/education` · `/services` | Público / Admin |
| GET / write | `/contact-links` | Público / Admin |
| POST | `/contact-messages` | Público (visitante envia) |
| GET | `/contact-messages` | Admin (histórico) |
| GET | `/cv` | Público (PDF sob demanda → URL temporária) |

A referência completa fica em `/docs/api` (OpenAPI).

---

## Autenticação

1. `POST /api/v1/login` com e-mail e senha retorna um **token**.
2. O front guarda o token e o envia em `Authorization: Bearer <token>`.
3. `POST /refresh` renova; `POST /logout` invalida o token atual.

A API é stateless (sem sessão/cookie). Toda rota de escrita é revalidada por
**Policy** no servidor — o papel (`role`) exposto ao front é apenas dica de UI.

---

## Testes (API)

```bash
cd api
php artisan test          # Pest — roda em SQLite in-memory
vendor/bin/pint           # formatação (Laravel Pint)
```

---

## Arquitetura da API (resumo)

Organização por **módulo de domínio** (`app/Modules/{Módulo}/`), cada um com
Controllers, Requests (validação), Resources (serialização), Services
(interface + implementação), Models, Policies, Providers e `routes.php`. Módulos:
`Auth`, `Project`, `Skill`, `Experience`, `Education`, `Service`, `Contact`, `Cv`.

Recursos transversais em `app/Support/`: abstração de storage de mídia
(`Storage`), policy base de escrita admin (`Policies`) e o provider base de módulo
(`Modules`). Detalhes em `.specs/api/api.md`.
