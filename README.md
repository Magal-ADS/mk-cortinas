# MK Cortinas

Base inicial em Laravel 13 para o projeto MK Cortinas. A aplicação usa PHP, Blade, Tailwind CSS, Vite e SQLite no desenvolvimento local. O escopo das funcionalidades ainda será definido.

## Executar localmente

Requisitos: PHP 8.3+, Composer e Node.js.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install
npm run build
php artisan serve
```

Abra o endereço exibido pelo servidor. Para desenvolver CSS e JavaScript, execute `npm run dev` em outro terminal.

Neste diretório, as dependências, a chave local e o banco SQLite já foram preparados. Em uma nova instalação, siga os comandos acima.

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

A rota inicial usa `HomeController` e a view `home.blade.php` como primeiro exemplo do fluxo MVC. As próximas entidades, telas e regras devem seguir o escopo aprovado, sem criar camadas extras por antecipação.

## Agentes e acompanhamento

O Laravel Boost está instalado como dependência de desenvolvimento. `AGENTS.md` contém as diretrizes do Boost e a rotina de trabalho adaptada de `Vaga.io`. `.codex/config.toml` e `.mcp.json` configuram o servidor MCP do Boost; `.agents/skills/` e `.claude/skills/` guardam as skills geradas. Após abrir o projeto no agente, ele pode precisar reiniciar a sessão para carregar o MCP.

O andamento fica em [gestao/STATUS.md](gestao/STATUS.md), a sequência em [gestao/PLANO.md](gestao/PLANO.md) e o histórico em [gestao/atualizacoes/](gestao/atualizacoes/).

## Verificar

```bash
php artisan test
npm run build
```
# mk-cortinas
