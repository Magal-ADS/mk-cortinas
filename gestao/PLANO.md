# Plano de atualizações

Fonte dos requisitos: [`ESCOPO.md`](../ESCOPO.md). A ordem abaixo permite entregas pequenas e verificáveis. Novas necessidades entram na etapa apropriada com sua origem registrada.

As regras comerciais levantadas após o escopo inicial estão em [`docs/REGRAS_DE_NEGOCIO.md`](../docs/REGRAS_DE_NEGOCIO.md). O desenvolvimento incremental do MVP foi autorizado em 2026-12-11. O primeiro motor da modalidade real já calcula apenas combinações cobertas por configurações válidas; lacunas pedem confirmação manual. CT-001 e CT-002 são regressões obrigatórias.

## Etapas

- [x] ~~**01. Fundação Laravel e rotina de agentes** — Iniciar o projeto em Laravel, organizar o fluxo MVC, instalar o Laravel Boost e adaptar a rotina de `Vaga.io` para acompanhamento de etapas.~~ [Registro](atualizacoes/001-fundacao-laravel.md).
- [x] ~~**02. Escopo, arquitetura e ambiente Docker** — Documentar MVP, decisões abertas e arquitetura; configurar PHP, Nginx, PostgreSQL e volumes persistentes; aplicar a marca oficial à página inicial.~~ [Registro](atualizacoes/002-escopo-e-ambiente.md).
- [ ] **03. Modelagem e regras de preço** — Fórmulas reais, tabelas configuráveis e testes de CT-001/CT-002 iniciados; faltam cadastro administrativo, cobertura completa das configurações e refinamento dos arredondamentos comerciais pendentes. O recorte demonstrativo anterior permanece separado. [Registro](atualizacoes/003-catalogo-e-calculo.md).
- [x] ~~**04. Acesso administrativo** — Implementar login, proteção das rotas, criação inicial de administradores e testes de acesso.~~ [Registro](atualizacoes/004-acesso-administrativo.md).
- [x] ~~**05. Catálogo no painel** — Gerenciar modelos, produtos, disponibilidade, descrições, cores, medidas e imagens persistentes com validação.~~ [Registro](atualizacoes/005-catalogo-no-painel.md).
- [ ] **06. Configurações comerciais** — As tabelas do motor real existem no banco; criar as telas administrativas para alterar materiais, preços, multiplicadores, margens, partes, varões e instalação, com detecção de faixas sobrepostas. A visita técnica ainda depende da loja. [Registro](atualizacoes/006-configuracoes-comerciais.md).
- [ ] **07. Vitrine pública** — Mostrar catálogo ativo e imagens em ambiente decorado com identidade visual responsiva.
- [ ] **08. Personalização e orçamento** — Configuração curta no celular, recálculo automático no backend, discriminação dos valores, aviso de simulação e caminho de contato.
- [ ] **09. Revisão do MVP** — Verificar fluxos completos, acessibilidade básica, estados de erro e carregamento, testes, persistência Docker e documentação de operação.

## Evoluções futuras

WhatsApp para compartilhar orçamento, PDF, histórico, clientes, pedidos, visitas agendadas, relatórios, enxovais, pagamentos, IA para simulação e multi-tenancy ficam fora das etapas do MVP. Consulte `ESCOPO.md`.

## Regra de conclusão

Uma etapa só é marcada com `[x]` e texto riscado (`~~assim~~`) após o usuário confirmar sua conclusão. Itens parciais permanecem abertos.
