# MK Cortinas

Sistema de orçamentos de cortinas para a MK Cortinas & Enxovais. O MVP está sendo construído em Laravel 13, Blade, Tailwind CSS e PostgreSQL, por etapas. Leia o [escopo](ESCOPO.md), a [arquitetura](ARQUITETURA.md), as [regras comerciais](docs/REGRAS_DE_NEGOCIO.md) e o [estado atual](gestao/STATUS.md) antes de implementar uma funcionalidade.

## Regras comerciais

O levantamento da Tati está centralizado em [`docs/REGRAS_DE_NEGOCIO.md`](docs/REGRAS_DE_NEGOCIO.md), com [visão geral](docs/VISAO_GERAL.md), [pendências](docs/PENDENCIAS.md), [casos de teste](docs/CASOS_DE_TESTE.md) e [histórico de decisões](docs/HISTORICO_DE_DECISOES.md). O simulador atual continua demonstrativo e ainda não aplica essas novas regras.

## Executar com Docker Compose

Requisitos: Docker e Docker Compose. A configuração padrão publica a aplicação na porta `8083`.

```bash
cp .env.example .env
docker compose build
docker compose run --rm --no-deps app php artisan key:generate
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=DemoCatalogSeeder
```

Acesse `http://localhost:8083`. Os comandos acima geram a chave pelo contêiner e a gravam no `.env` local. Neste diretório, a chave local já foi gerada; nesse caso, `docker compose up --build -d` basta para iniciar a aplicação antes de aplicar migrations.

Altere `MK_PORT` no `.env` para mudar a porta e `MK_DB_PASSWORD` para definir a senha local do PostgreSQL. O banco e as imagens futuras de produtos ficam em volumes separados (`postgres_data` e `product_images`). O banco não expõe porta ao host. Para parar sem apagar dados: `docker compose down`.

O seeder de demonstração é opcional e não faz parte do seeder padrão. Ele cria uma cortina fictícia com três cores e valores ilustrativos. Depois de executá-lo, abra `http://localhost:8083/cortinas/cortina-demonstracao` para testar medidas, cores, instalação e visita. Não use esses valores como tabela comercial da loja.

## Acesso administrativo

O login fica em `http://localhost:8083/admin/login`. Crie a primeira conta pelo comando abaixo. A senha é gerada aleatoriamente e exibida uma vez no terminal; guarde-a para entrar no painel.

```bash
docker compose exec app php artisan admin:create admin@exemplo.com --name="Administrador" --generate-password
```

Sem `--generate-password`, o comando solicita uma senha de pelo menos 12 caracteres sem mostrá-la enquanto é digitada. Nenhuma conta administrativa padrão é criada pelas migrations ou pelo seeder do catálogo.

No painel, abra **Modelos** para cadastrar os tipos de cortina e **Produtos** para editar descrições, limites de medidas, método e preço base demonstrativos. Instalação e visita técnica também podem receber valores por produto; deixe o campo vazio para não oferecer o serviço na simulação ou use zero para oferecê-lo sem cobrança. Depois de criar um produto, adicione pelo menos uma cor ativa e fotos na tela de edição. Um produto só aparece na vitrine quando ele, seu modelo e pelo menos uma cor estiverem ativos. As imagens ficam no volume `product_images` do Docker e continuam disponíveis após reconstruir os contêineres.

## Executar sem Docker

Requisitos: PHP 8.3+, Composer, Node.js e um PostgreSQL acessível. Ajuste `DB_HOST` e as demais variáveis `DB_*` no `.env` para o banco local.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan storage:link
php artisan serve
```

Para desenvolver CSS e JavaScript, execute `npm run dev` em outro terminal. Os testes automatizados usam SQLite em memória, independentemente do banco configurado no `.env`.

## Estrutura MVC

| Responsabilidade | Local |
| --- | --- |
| Rotas HTTP | `routes/web.php` |
| Controllers | `app/Http/Controllers/` |
| Models Eloquent | `app/Models/` |
| Views Blade | `resources/views/` |
| Migrations, factories e seeders | `database/` |
| CSS e JavaScript | `resources/css/` e `resources/js/` |
| Testes | `tests/` |

A rota inicial usa `HomeController` e a view `home.blade.php` como primeiro exemplo do fluxo MVC. As próximas entidades, telas e regras seguem o escopo registrado, sem criar camadas extras por antecipação.

## Agentes e acompanhamento

O Laravel Boost está instalado como dependência de desenvolvimento. `AGENTS.md` contém as diretrizes do Boost e a rotina de trabalho adaptada de `Vaga.io`. `.codex/config.toml` e `.mcp.json` configuram o servidor MCP do Boost; `.agents/skills/` e `.claude/skills/` guardam as skills geradas. Após abrir o projeto no agente, ele pode precisar reiniciar a sessão para carregar o MCP.

O andamento fica em [gestao/STATUS.md](gestao/STATUS.md), a sequência em [gestao/PLANO.md](gestao/PLANO.md) e o histórico em [gestao/atualizacoes/](gestao/atualizacoes/).

## Verificar

```bash
php artisan test
npm run build
docker compose config --quiet
```
