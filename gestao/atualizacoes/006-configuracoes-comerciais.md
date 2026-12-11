# Atualização 06 — Configurações comerciais

Status: Em andamento
Data: 2026-12-11
Commit principal: `6abcc36`

## Objetivo

Permitir configurar no painel os valores de instalação e visita técnica já previstos no cálculo demonstrativo, enquanto a loja define a regra comercial real.

## Decisões

- O preço base e o método demonstrativo já são editáveis por produto. Os serviços continuarão associados ao produto até a loja definir se devem ser gerais ou específicos.
- Serviço sem valor cadastrado não será cobrado nem exibido como opção no simulador. Valor zero representa serviço oferecido sem cobrança.
- A escolha opcional dos serviços permanece provisória, conforme a etapa 03.

## O que foi implementado

- Campos opcionais de instalação e visita técnica na edição de produtos, com valores em reais e conversão para centavos no backend.
- Validação de valores monetários, inclusive rejeição de negativos e de mais de duas casas decimais.
- Campo vazio remove o serviço do simulador; zero mantém o serviço disponível sem cobrança.
- Testes cobrindo cadastro, impacto no orçamento, remoção de cobrança e entradas inválidas.

## Verificações realizadas

Os 14 testes específicos do painel passaram com 85 assertions. A suíte completa passou com 35 testes e 152 assertions; Pint e o build do Vite passaram. O Docker foi reconstruído e iniciado com o PostgreSQL persistente; `/up`, o login administrativo e a vitrine responderam 200.

## Pendências

Confirmar fórmula real, política de cobrança e escolha dos serviços com a loja. O recorte configurável está pronto para avaliação do usuário.

Em 2026-12-11 o usuário enviou uma consolidação detalhada das regras da Tati e determinou uma rodada **somente de documentação**. A referência comercial passou a ser `docs/REGRAS_DE_NEGOCIO.md`; não houve alteração funcional nesta rodada. As diferenças do simulador demonstrativo estão em `docs/PENDENCIAS.md`.

Depois, no mesmo dia, a Tati forneceu uma tabela de instalação. Os valores foram registrados em RN-007 e CT-005, com limites intermediários e a divergência de 3,00 × 3,00 m ainda pendentes. Nenhuma funcionalidade foi implementada nesta atualização documental.
