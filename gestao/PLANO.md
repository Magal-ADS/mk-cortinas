# Plano de atualizações

Fonte dos requisitos: [`ESCOPO.md`](../ESCOPO.md). A ordem abaixo permite entregas pequenas e verificáveis. Novas necessidades entram na etapa apropriada com sua origem registrada.

As regras comerciais levantadas após o escopo inicial estão em [`docs/REGRAS_DE_NEGOCIO.md`](../docs/REGRAS_DE_NEGOCIO.md). O desenvolvimento incremental do MVP foi autorizado em 2026-12-11. O primeiro motor da modalidade real já calcula apenas combinações cobertas por configurações válidas; lacunas pedem confirmação manual. CT-001 permanece como regressão comercial; CT-002 usa a correção da instalação para R$ 100,00 e total derivado de R$ 1.080,00, preservando o antigo R$ 1.070,00 no histórico.

## Etapas

- [x] ~~**01. Fundação Laravel e rotina de agentes** — Iniciar o projeto em Laravel, organizar o fluxo MVC, instalar o Laravel Boost e adaptar a rotina de `Vaga.io` para acompanhamento de etapas.~~ [Registro](atualizacoes/001-fundacao-laravel.md).
- [x] ~~**02. Escopo, arquitetura e ambiente Docker** — Documentar MVP, decisões abertas e arquitetura; configurar PHP, Nginx, PostgreSQL e volumes persistentes; aplicar a marca oficial à página inicial.~~ [Registro](atualizacoes/002-escopo-e-ambiente.md).
- [ ] **03. Modelagem e regras de preço** — Fórmulas reais, tabelas configuráveis, cadastro administrativo e testes de CT-001/CT-002 iniciados; CT-002 foi atualizado para o preço corrigido de instalação e total derivado. Tati aprovou o resumo da modalidade com varão simples em 2026-12-15; faltam cobertura completa das configurações e refinamento dos arredondamentos comerciais pendentes. O trilho será levantado separadamente quando ela enviar a explicação. O recorte demonstrativo anterior permanece separado. [Registro](atualizacoes/003-catalogo-e-calculo.md).
- [x] ~~**04. Acesso administrativo** — Implementar login, proteção das rotas, criação inicial de administradores e testes de acesso.~~ [Registro](atualizacoes/004-acesso-administrativo.md).
- [x] ~~**05. Catálogo no painel** — Gerenciar modelos, produtos, disponibilidade, descrições, cores, medidas e imagens persistentes com validação.~~ [Registro](atualizacoes/005-catalogo-no-painel.md).
- [ ] **06. Configurações comerciais** — Tabelas e telas administrativas implementadas, com rejeição de faixas ativas sobrepostas. Pontos confirmados foram carregados em produto interno inativo, incluindo as correções de 2,00 × 3,00 m para R$ 100,00 e 2,00 × 3,20 m para R$ 110,00. Tati aprovou o resumo do varão simples; faltam faixas de partes, limites de instalação e avaliação final do painel pelo usuário. Política por cidades e deslocamento adiada pelo usuário; a visita técnica ainda depende da loja. [Registro](atualizacoes/006-configuracoes-comerciais.md).
- [ ] **07. Vitrine pública** — Mostrar catálogo ativo e imagens em ambiente decorado com identidade visual responsiva.
- [ ] **08. Personalização e orçamento** — Configuração curta no celular, recálculo automático no backend, discriminação dos valores, aviso de simulação e caminho de contato.
- [ ] **09. Revisão do MVP** — Verificar fluxos completos, acessibilidade básica, estados de erro e carregamento, testes, persistência Docker e documentação de operação.

## Evoluções futuras

WhatsApp para compartilhar orçamento, PDF, histórico, clientes, pedidos, visitas agendadas, relatórios, enxovais, pagamentos, IA para simulação e multi-tenancy ficam fora das etapas do MVP. Consulte `ESCOPO.md`.

## Regra de conclusão

Uma etapa só é marcada com `[x]` e texto riscado (`~~assim~~`) após o usuário confirmar sua conclusão. Itens parciais permanecem abertos.
