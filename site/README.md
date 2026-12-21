# Ana Tomé · Site institucional com painel administrativo

Site da consultoria Ana Tomé no layout **"Corporativa e moderna"** (`../proposta-02-corporativa.html`),
com todo o conteúdo vindo do banco de dados e editável em um painel com login.

- **Laravel 13** · PHP 8.3+
- **Jetstream (Livewire)** para login, recuperação de senha, perfil, 2FA e passkeys
- **MariaDB** como banco local
- Interface em português (pt_BR)

## Como rodar localmente

Pré-requisitos: PHP 8.3+, Composer, Node 20+ e MariaDB.

```bash
cd site
composer install
npm install && npm run build

cp .env.example .env
php artisan key:generate
```

Crie o banco no MariaDB:

```sql
CREATE DATABASE anatome CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Ajuste `DB_USERNAME` e `DB_PASSWORD` no `.env` e rode:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Acesse http://localhost:8000 (site) e http://localhost:8000/login (painel).

## Usuários criados pelo seeder

Senha de todos: `password` (troque no primeiro acesso, em *Perfil*).

| Papel | E-mail | O que pode fazer |
|---|---|---|
| Administrador | admin@anatomerh.com.br | Tudo: conteúdo, vagas, mensagens, **usuários** (criar, editar, bloquear, excluir) e **aprovação** de empresas e vagas |
| Usuário | usuario@anatomerh.com.br | Ler, criar, editar e excluir o conteúdo do site (textos, blocos, artigos, vagas da consultoria) e ler mensagens |
| Empresa | empresa@exemplo.com.br | Área da empresa: dados da empresa e as próprias vagas (cada vaga passa pela aprovação do Administrador) |

O `SiteContentSeeder` grava todo o conteúdo atual do protótipo (textos, números, formação, propósito/missão/visão,
valores, frentes de trabalho, vagas, depoimentos, artigos, contato e rodapé). Ele pode ser executado de novo sem
apagar o que foi editado: `php artisan db:seed --class=SiteContentSeeder`.

## Ambiente de homologação (Docker)

Passo a passo para subir o HML em uma VPS com Docker e HTTPS: [`docker/HML.md`](docker/HML.md).

## Papéis e permissões

As permissões ficam em `app/Providers/AppServiceProvider.php` (Gates) e `app/Policies/VacancyPolicy.php`:

- `admin` → Administrador
- `manage-content` → Administrador e Usuário
- `access-vacancies` → Administrador, Usuário e Empresa **aprovada**

Usuários bloqueados não conseguem entrar e, se estiverem logados, são desconectados na próxima página.

### Fluxo das empresas

1. A empresa se cadastra em **/register** (link "Área da empresa" no rodapé do site), informando razão social,
   CNPJ (validado), responsável e senha. O cadastro fica **pendente**.
2. O Administrador aprova ou rejeita em **Painel › Empresas** (pode deixar uma observação para a empresa).
3. Aprovada, a empresa publica vagas em **Painel › Vagas**. Toda vaga nova ou alterada pela empresa fica
   **pendente** até o Administrador aprovar. Só vagas aprovadas, de empresas aprovadas, aparecem no site.

Vagas criadas pelo Administrador ou pelo Usuário (vagas da própria consultoria) são publicadas direto.

## O que é editável no painel

| Menu | Conteúdo |
|---|---|
| Textos do site | Todos os textos fixos por seção, botões e links, logotipo e foto do topo (upload) |
| Blocos | Itens repetíveis: menu, números, formação, propósito/missão/visão, valores, frentes (com ícones), passos, depoimentos, contato e colunas do rodapé. Cada item pode ser ocultado e reordenado |
| Artigos | Artigos com capa (upload ou URL), resumo e texto. O primeiro na ordem ganha destaque na home |
| Vagas | Vagas da consultoria e das empresas, com aprovação |
| Mensagens | Mensagens enviadas pelo formulário de contato do site |
| Empresas | Aprovação, rejeição e exclusão de empresas (Administrador) |
| Usuários | Criar, editar, bloquear e excluir usuários (Administrador) |

## Testes

Os testes usam SQLite em memória, sem precisar do MariaDB:

```bash
php artisan test
```

## Estrutura

- `resources/views/site/` · páginas públicas (CSS do protótipo em `public/css/site.css`)
- `resources/views/admin/` · telas do painel (Tailwind + componentes do Jetstream)
- `config/site.php` · seções de blocos editáveis e biblioteca de ícones
- `database/seeders/` · `UserSeeder` e `SiteContentSeeder`
