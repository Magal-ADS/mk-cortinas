# Atualização 02 — Escopo, arquitetura e ambiente Docker

Status: Concluída
Data: 2026-12-11
Commit: `6930bda` (implementação em andamento)

## Objetivo

Registrar o MVP proposto pelo usuário e preparar uma execução reproduzível com PostgreSQL e armazenamento persistente de imagens.

## O que está sendo implementado

- Escopo, arquitetura e plano incremental.
- Docker Compose com aplicação, servidor web e PostgreSQL.
- Primeira aplicação da marca oficial na página inicial.

## Decisões

- O MVP atende uma única loja; multi-tenancy é evolução futura.
- O cálculo ficará centralizado no backend e usará centavos.
- Simulações não serão salvas no MVP, pois histórico está fora do escopo inicial.
- Fórmula de preço, relação de produtos/modelos e cobrança dos serviços aguardam confirmação antes da etapa 03.

## Arquivos principais

`ESCOPO.md`, `ARQUITETURA.md`, `gestao/PLANO.md`, `Dockerfile`, `compose.yaml`, `docker/`, `resources/views/home.blade.php` e `public/images/logo.jpg`.

## Verificações realizadas

`docker compose config --quiet` e `docker compose build --quiet` passaram. Os serviços `app`, `web` e `db` subiram e ficaram saudáveis; as migrations iniciais rodaram em PostgreSQL. A página inicial, `/up` e a logomarca retornaram HTTP 200. Um arquivo gravado no volume de imagens pelo usuário `www-data` foi servido pelo Nginx em `/storage/` e removido após o teste. `npm run build` e `php artisan test --compact` passaram, com 2 testes e 2 assertions. `git diff --check` passou.

## Pendências

As decisões comerciais listadas em `ESCOPO.md` seguem para a etapa 03. O usuário aceitou esta fundação e pediu o próximo recorte com Docker ligado para testar em 2026-12-11.
