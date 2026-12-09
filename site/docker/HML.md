# Ambiente de homologação (HML) na VPS Hostinger com Docker

Este guia sobe o site da Ana Tomé (Laravel 13 + MariaDB) em uma VPS da Hostinger usando Docker, atrás do Traefik
que já roda na VPS, com HTTPS automático em um subdomínio de homologação (ex.: `hml.seudominio.com.br`).

## O que vai rodar

A VPS já tem um **Traefik** (projeto `traefik` do Gerenciador Docker da Hostinger) recebendo as portas 80/443
e gerando os certificados HTTPS. O HML entra atrás dele, como os outros projetos (`ama-hml`, `site-institucional` etc.),
sem ocupar nenhuma porta da VPS.

| Container | Função |
|---|---|
| `anatome-hml-db-1` | MariaDB 11.4 (dados no volume `anatome-hml_db_data`) |
| `anatome-hml-app-1` | PHP 8.3-FPM com o código do site. Ao subir, roda as migrations e gera os caches |
| `anatome-hml-queue-1` | Worker de filas do Laravel (`QUEUE_CONNECTION=database`) |
| `anatome-hml-web-1` | nginx servindo `public/`; é o único ligado à rede do Traefik |

Tudo usa o nome de projeto `anatome-hml` (containers, volumes, redes e o roteador do Traefik), então não colide com
os projetos que já existem. O banco fica numa rede interna só deste projeto.

Os assets (Vite/Tailwind) e o `composer install` são feitos **dentro do build da imagem**,
então a VPS não precisa ter PHP, Composer nem Node instalados.

> **Por que pelo terminal e não pelo botão "Compose" do painel?** O compose daqui constrói a imagem a partir do
> código (`build:`), e para isso o código precisa estar na VPS. Subindo pelo terminal, o projeto `anatome-hml`
> aparece normalmente na lista do Gerenciador Docker, onde dá para ver status, logs e reiniciar.

Arquivos envolvidos (todos na pasta `site/`): `Dockerfile`, `docker-compose.hml.yml`, `.env.hml.example`,
`docker/php/*`, `docker/nginx/default.conf`.

---

## 1. Antes de começar

1. **DNS do subdomínio**: anote o IPv4 da VPS (*hPanel → VPS → Visão geral*) e, na zona DNS do domínio, crie:

   | Tipo | Nome | Aponta para | TTL |
   |---|---|---|---|
   | A | `hml` | IP da VPS | 300 |

   Confira depois de alguns minutos: `ping hml.seudominio.com.br` deve responder com o IP da VPS.
2. **Firewall**: as portas 80 e 443 já devem estar liberadas, porque o Traefik atende os outros projetos.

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

## 3b. Descobrir a rede e o certresolver do Traefik

O template da Hostinger usa a rede **`traefik-proxy`**, o certresolver **`letsencrypt`** e o entrypoint **`websecure`**,
que já são os padrões do `.env.hml.example`. Confira na sua VPS:

```bash
# nome do container do Traefik
docker ps --filter "name=traefik" --format "{{.Names}}"

# redes do Traefik (a que NÃO termina em _default costuma ser a compartilhada, ex.: traefik-proxy)
docker inspect $(docker ps -q --filter "name=traefik") --format '{{range $k,$v := .NetworkSettings.Networks}}{{$k}} {{end}}'

# certresolver e entrypoints configurados
docker inspect $(docker ps -q --filter "name=traefik") --format '{{join .Config.Cmd "\n"}}' | grep -E "certificatesresolvers|entrypoints"

# outra forma: ver os labels de um projeto que já funciona (ex.: ama-hml)
docker ps --format "{{.Names}}" | grep ama-hml
docker inspect NOME_DO_CONTAINER_WEB_DO_AMA_HML --format '{{json .Config.Labels}}' | tr ',' '\n' | grep traefik
```

Se algum nome for diferente, anote para usar no `.env.hml` (variáveis `TRAEFIK_NETWORK`, `TRAEFIK_CERTRESOLVER`
e `TRAEFIK_ENTRYPOINT`).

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
| `TRAEFIK_*` | só se o passo 3b mostrou nomes diferentes dos padrões |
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

O Traefik emite o certificado sozinho no primeiro acesso (precisa do DNS do passo 1 já apontando).
Se aparecer certificado inválido ou 404, veja os logs do Traefik: `docker logs --tail 50 $(docker ps -q --filter "name=traefik")`.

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
| Logs de um container | `hml logs -f app` (ou `web`, `db`, `queue`) |
| Artisan | `hml exec app php artisan <comando>` |
| Abrir o MariaDB | `hml exec db mariadb -u anatome -p anatome` |
| Backup do banco | `hml exec db sh -c 'mariadb-dump -u root -p"$MARIADB_ROOT_PASSWORD" anatome' > backup-$(date +%F).sql` |
| Restaurar backup | `hml exec -T db sh -c 'mariadb -u root -p"$MARIADB_ROOT_PASSWORD" anatome' < backup.sql` |
| Parar tudo | `hml down` (os dados ficam nos volumes) |
| Apagar tudo, inclusive o banco | `hml down -v` ⚠️ |

## Problemas comuns

- **`network traefik-proxy declared as external, but could not be found`**: o nome da rede é outro.
  Refaça o passo 3b e ajuste `TRAEFIK_NETWORK` no `.env.hml`.
- **404 do Traefik no domínio**: o roteador não foi criado. Confira se `HML_DOMAIN` está certo, se o `web` está
  rodando (`hml ps`) e se o entrypoint/certresolver batem com o passo 3b.
- **Gateway timeout / 502**: o `web` não está na mesma rede do Traefik. Veja `docker network inspect traefik-proxy`
  e confira se `anatome-hml-web-1` aparece na lista.
- **Erro 500**: veja `storage/logs/laravel.log` (comando acima). Depois de mudar o `.env.hml`, rode `hml up -d`
  para recriar os containers com a configuração nova.
- **Imagens enviadas pelo painel não aparecem**: confira se `APP_URL` está exatamente com o domínio do HML e com `https://`.
