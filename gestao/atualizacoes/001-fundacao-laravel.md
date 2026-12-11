# Atualização 01 — Fundação Laravel e rotina de agentes

Status: Concluída
Data: 2026-12-11
Commit: `512a17c`

## Objetivo

Iniciar o MK Cortinas com Laravel, estrutura MVC e diretrizes de agente baseadas no fluxo do `Vaga.io`.

## O que foi implementado

- Laravel 13 com dependências PHP e Node, SQLite local e migrations iniciais.
- Rota inicial com controller e view Blade, como base do fluxo MVC.
- Laravel Boost, diretrizes para Codex e Claude, skills e configuração MCP.
- Rotina de acompanhamento com status, plano e registro de etapas.

## Arquivos principais

`app/Http/Controllers/HomeController.php`, `routes/web.php`, `resources/views/home.blade.php`, `AGENTS.md`, `boost.json`, `README.md` e `gestao/`.

## Verificações realizadas

`composer validate --no-check-publish` passou; `php artisan route:list` mostra a rota `home`; `php artisan test --compact` passou com 2 testes e 2 assertions; `npm run build` concluiu; Laravel Pint passou nos arquivos PHP alterados. `php artisan config:show` confirmou o nome MK Cortinas e o fuso America/Sao_Paulo.

## Decisões e pendências

O escopo de negócio ainda não foi definido. Nenhum model, migration ou tela de negócio foi criado. O usuário aceitou a base inicial e pediu sua publicação no repositório em 2026-12-11.

## Próxima atualização

Definir o primeiro recorte funcional com o usuário.
