# Ambiente de homologação (HML) na VPS Hostinger com Docker

Este guia sobe o site da Ana Tomé (Laravel 13 + MariaDB) em uma VPS da Hostinger usando Docker,
com HTTPS automático em um subdomínio de homologação (ex.: `hml.seudominio.com.br`).

## O que vai rodar

| Container | Função |
|---|---|
| `db` | MariaDB 11.4 (dados no volume `db_data`) |
| `app` | PHP 8.3-FPM com o código do site. Ao subir, roda as migrations e gera os caches |
| `queue` | Worker de filas do Laravel (`QUEUE_CONNECTION=database`) |
| `web` | nginx servindo `public/` e repassando o PHP para o `app` |
| `caddy` | Proxy na frente de tudo, com certificado HTTPS automático (Let's Encrypt) nas portas 80/443 |

Os assets (Vite/Tailwind) e o `composer install` são feitos **dentro do build da imagem**,
então a VPS não precisa ter PHP, Composer nem Node instalados. Só Docker.

Arquivos envolvidos (todos na pasta `site/`): `Dockerfile`, `docker-compose.hml.yml`, `.env.hml.example`,
`docker/php/*`, `docker/nginx/default.conf`, `docker/caddy/Caddyfile`.

---

## 1. Antes de começar (no painel da Hostinger)

1. **Sistema da VPS**: o guia assume **Ubuntu 22.04 ou 24.04** (template padrão da Hostinger).
   Se a VPS foi criada com o template *"Ubuntu 24.04 com Docker"*, o passo 3 já está feito.
2. **IP da VPS**: em *hPanel → VPS → Visão geral*, anote o IPv4.
3. **DNS do subdomínio**: no painel onde o domínio está (hPanel → *Domínios → DNS / Nameservers*), crie:

   | Tipo | Nome | Aponta para | TTL |
   |---|---|---|---|
   | A | `hml` | IP da VPS | 300 |

   Confira depois de alguns minutos: `ping hml.seudominio.com.br` deve responder com o IP da VPS.
4. **Firewall**: se você ativou o firewall da VPS no hPanel, libere as portas **22, 80 e 443** (TCP) e **443 UDP**.

## 2. Acessar a VPS por SSH

No seu computador (PowerShell no Windows ou terminal):

```bash
ssh root@IP_DA_VPS
```

A senha de root está em *hPanel → VPS → Visão geral → Acesso SSH* (dá para redefinir lá).
Se preferir, o hPanel também tem um **Terminal do navegador** na mesma tela.

Recomendado na primeira vez: atualizar o sistema.

```bash
apt update && apt upgrade -y
```

## 3. Instalar o Docker (pule se já tiver)

```bash
docker --version || curl -fsSL https://get.docker.com | sh
docker compose version
```

As duas linhas devem mostrar versões (Docker 24+ e Compose v2).

## 4. Baixar o projeto

```bash
mkdir -p /opt && cd /opt
git clone https://github.com/FelipeThiagoSantana/prototipos-ana-tome-pages.git anatome
cd anatome
git checkout claude/project-thread-d02ea7   # enquanto o site não estiver na main; depois do merge use "main"
cd site
```

## 5. Configurar o `.env.hml`

```bash
cp .env.hml.example .env.hml
nano .env.hml
```

Troque **obrigatoriamente**:

| Variável | Valor |
|---|---|
| `APP_URL` | `https://hml.seudominio.com.br` |
| `HML_DOMAIN` | `hml.seudominio.com.br` (sem `https://`) |
| `DB_PASSWORD` | uma senha forte (gere com `openssl rand -base64 24`) |
| `DB_ROOT_PASSWORD` | outra senha forte |

Gere a chave da aplicação e cole no `.env.hml`:

```bash
echo "APP_KEY=base64:$(openssl rand -base64 32)"
```

Copie a linha que aparecer e substitua a linha `APP_KEY=` vazia do arquivo.
Salve no nano com `Ctrl+O`, `Enter`, e saia com `Ctrl+X`.

> Opcional: para enviar e-mails de verdade (recuperação de senha), preencha `MAIL_MAILER=smtp`,
> `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` e `MAIL_FROM_ADDRESS` com os dados do
> e-mail da Hostinger (`smtp.hostinger.com`, porta 465, `MAIL_SCHEME=smtps`). Sem isso, os e-mails só vão para o log.

## 6. Subir o ambiente

Para não repetir os parâmetros, crie um atalho (vale para a sessão atual; coloque no `~/.bashrc` para ficar fixo):

```bash
alias hml='docker compose -f /opt/anatome/site/docker-compose.hml.yml --env-file /opt/anatome/site/.env.hml'
```

Construa e suba (o primeiro build leva alguns minutos):

```bash
hml up -d --build
hml ps
```

Todos os serviços devem ficar `running` (o `db` como `healthy`). Acompanhe o `app` rodando as migrations:

```bash
hml logs -f app
```

Quando aparecer `ready to handle connections`, aperte `Ctrl+C`.

## 7. Popular o banco (só na primeira vez)

```bash
hml exec app php artisan db:seed --force
```

Isso cria os usuários (`admin@anatomerh.com.br`, `usuario@anatomerh.com.br`, `empresa@exemplo.com.br`, senha `password`)
e o conteúdo do protótipo. **Troque a senha do admin logo no primeiro acesso** (menu *Perfil*), já que o HML fica na internet.

> Não rode o seed de novo depois: o `UserSeeder` volta a senha desses usuários para `password`.
> Para recarregar só o conteúdo: `hml exec app php artisan db:seed --class=SiteContentSeeder --force`.

## 8. Acessar

- Site: `https://hml.seudominio.com.br`
- Painel: `https://hml.seudominio.com.br/login`
- Verificação rápida: `https://hml.seudominio.com.br/up` deve responder 200.

O Caddy emite o certificado sozinho no primeiro acesso (precisa do DNS do passo 1 já apontando e das portas 80/443 livres).
Se der erro de certificado, veja `hml logs caddy`.

O HML envia o cabeçalho `X-Robots-Tag: noindex`, então não aparece no Google.

---

## Atualizar o HML com a versão nova do código

```bash
cd /opt/anatome && git pull
hml up -d --build
```

As migrations novas rodam sozinhas quando o `app` reinicia.

## Comandos úteis

| O que | Comando |
|---|---|
| Ver status | `hml ps` |
| Logs do Laravel | `hml exec app tail -n 100 storage/logs/laravel.log` |
| Logs de um container | `hml logs -f app` (ou `web`, `db`, `caddy`, `queue`) |
| Artisan | `hml exec app php artisan <comando>` |
| Abrir o MariaDB | `hml exec db mariadb -u anatome -p anatome` |
| Backup do banco | `hml exec db sh -c 'mariadb-dump -u root -p"$MARIADB_ROOT_PASSWORD" anatome' > backup-$(date +%F).sql` |
| Restaurar backup | `hml exec -T db sh -c 'mariadb -u root -p"$MARIADB_ROOT_PASSWORD" anatome' < backup.sql` |
| Parar tudo | `hml down` (os dados ficam nos volumes) |
| Apagar tudo, inclusive o banco | `hml down -v` ⚠️ |

## Problemas comuns

- **Porta 80/443 já em uso** (`bind: address already in use`): outro serviço (Apache, nginx, painel) está usando a porta.
  Veja quem é com `ss -ltnp | grep -E ':80|:443'` e pare-o (`systemctl disable --now apache2` ou `nginx`).
  Se você já tem um proxy na VPS (Traefik, Nginx Proxy Manager), remova o serviço `caddy` do compose,
  descomente o `ports: "8080:80"` do `web` e aponte o seu proxy para a porta 8080.
- **Testar antes do DNS propagar**: descomente `ports: "8080:80"` no serviço `web`, rode `hml up -d`
  e acesse `http://IP_DA_VPS:8080` (lembre de liberar a 8080 no firewall e de comentar de novo depois).
- **Erro 500**: veja `storage/logs/laravel.log` (comando acima). Depois de mudar o `.env.hml`, rode `hml up -d`
  para recriar os containers com a configuração nova.
- **Imagens enviadas pelo painel não aparecem**: confira se `APP_URL` está exatamente com o domínio do HML e com `https://`.
