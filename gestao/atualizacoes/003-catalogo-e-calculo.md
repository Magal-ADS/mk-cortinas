# Atualização 03 — Catálogo demonstrativo e cálculo

Status: Em andamento
Data: 2026-12-11
Commit: `825f2a4` (recorte demonstrativo)

## Objetivo

Criar a primeira simulação navegável sem presumir os preços reais da loja.

## Recorte implementado

- Modelos de cortina, produtos e cores com migrations, relações e factories.
- Métodos de preço configuráveis: fixo, por metro quadrado e por metro linear da largura.
- Preços em centavos e arredondamento no backend; serviços só entram no total se selecionados e se houver preço cadastrado.
- Validação de cor, medidas e disponibilidade no servidor.
- Catálogo público e página para simular um produto; recálculo via requisição ao backend.
- Seeder separado com um produto fictício e preços ilustrativos, executado apenas sob comando explícito.

## Decisões provisórias

As opções de instalação e visita são selecionáveis na demonstração. O produto de exemplo usa preço por m² para facilitar o teste. Essas escolhas não definem a regra comercial da loja. O catálogo definitivo, a forma de cobrança dos serviços e o modelo de cadastro no painel dependerão da resposta do usuário.

## Arquivos principais

`app/Models/`, `app/Enums/PricingMethod.php`, `app/Support/QuoteCalculator.php`, `app/Http/`, `database/migrations/`, `database/factories/`, `database/seeders/DemoCatalogSeeder.php`, `resources/views/products/`, `resources/js/quote.js` e `tests/Feature/ProductQuoteTest.php`.

## Verificações realizadas

`php artisan test --compact` passou com 13 testes e 35 assertions; `npm run build` e Laravel Pint passaram. A imagem Docker foi reconstruída, os serviços subiram e as três migrations novas foram aplicadas no PostgreSQL. O seeder criou o produto fictício sem alterar o seeder padrão. Catálogo, página do produto e `/up` responderam HTTP 200. Uma simulação HTTP real, com sessão e CSRF, retornou HTTP 200 e total de R$ 1.050,00 para o exemplo de 200 × 100 cm com instalação e visita; a resposta explicou `2,00 m² × R$ 425,00/m²`.

## Pendências

O usuário aprovou o recorte demonstrativo em 2026-12-11. Confirmar fórmula e preços reais, política de instalação e visita e exemplos de produtos. A etapa permanece parcialmente aberta enquanto essas regras não estiverem definidas.

## Incremento do motor real — 2026-12-11

Após a Tati corrigir a tabela de partes e confirmar os critérios de inversão, varão e medidas originais, foi iniciado o motor de `ILHOS_TRADICIONAL_VARAO_SIMPLES`. Foram criadas tabelas para perfil de cálculo, tecidos, forros, combinação com preço por metro, franzimento, faixas de partes, varões, preços comerciais e faixas de instalação. Os valores ficam nos registros do banco; a migration não insere preços.

O cálculo usa centímetros inteiros para consumo e centavos para dinheiro. Até o limite configurado de inversão, usa `(largura original × multiplicador) + margem`; acima, `(altura + margem de corte) × partes`. O varão escolhe um tamanho comercial cadastrado que cubra a medida e, acima do limite de barra única, divide a largura pelo número de barras configurado. Uma faixa de partes ou instalação ausente ou sobreposta, um material inativo ou um preço de varão ausente retorna `manual_review`, sem total público.

A rota pública da modalidade real mostra o total e “Instalação inclusa”, sem enviar o preço individual da instalação. O produto demonstrativo anterior ainda usa o cálculo antigo. O painel administrativo das novas tabelas e a remoção da divergência visual do demonstrativo são próximos passos; não houve carga automática dos pontos ambíguos da tabela da Tati.

Verificações finais: `php artisan test --compact` passou com **40 testes e 191 assertions**; `npm run build`, Laravel Pint e `git diff --check` passaram. O Docker foi reconstruído, a migration nova foi aplicada no PostgreSQL persistente e `/up` e a vitrine responderam HTTP 200 na porta local 8083. Os valores comerciais da nova modalidade não foram semeados automaticamente.
