# Visão geral do MK Cortinas

Atualizado em: 2026-12-11

Origem: escopo inicial do projeto e consolidação comercial enviada pelo usuário em 2026-12-11, com informações atribuídas à Tati.

> Este documento descreve o produto. Para fórmulas, parâmetros e apresentação dos valores, a fonte oficial é [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md). O código e o simulador atuais contêm um recorte demonstrativo; não representam automaticamente a regra comercial definitiva.

## Objetivo e jornada

O MK Cortinas é um sistema SaaS Web para uma loja de cortinas e enxovais. A loja envia um link; o cliente acessa a vitrine sem cadastro, escolhe uma cortina sob medida, personaliza suas características e recebe uma estimativa. A simulação depende da confirmação das medidas e condições pela loja.

A experiência deve ser visual, curta, intuitiva, responsiva e prioritariamente móvel. Fotografias de produtos em ambientes decorados são cadastradas pela equipe; a primeira versão não gera imagens por IA nem simula a cortina na foto da casa do cliente.

## Ambientes

### Vitrine pública

- Acesso por link, inicialmente sem autenticação.
- Catálogo de modelos disponíveis, informações e fotografias.
- Seleção de tecido, forro quando aplicável, cor, largura e altura.
- Seleção de nível de franzimento e características adicionais quando a modalidade permitir.
- Atualização dinâmica do orçamento calculado no backend.
- Apresentação dos itens inclusos e do total, respeitando [RN-009](REGRAS_DE_NEGOCIO.md#rn-009--visibilidade-dos-valores): o custo individual da instalação é interno.
- Caminho simples para continuar a negociação com a loja; canal e texto finais ainda precisam ser definidos.

### Painel administrativo

- Acesso autenticado e restrito à equipe da loja.
- Gestão de modelos, produtos, tecidos, forros, cores, imagens, varões e disponibilidade, conforme cada modalidade for especificada.
- Configuração de preços, parâmetros de cálculo, instalação e eventual visita técnica.
- Visão detalhada do consumo, critérios, componentes e total dos orçamentos.
- Mudança de informações comerciais sem editar código, sempre que a regra estiver suficientemente validada.

## Tecnologia e arquitetura

Laravel e PHP na aplicação, PostgreSQL para dados, Dockerfile e Docker Compose para execução, Git para versionamento. Migrations controlam o esquema; variáveis de ambiente guardam configurações sensíveis; volumes persistem banco e imagens.

O cálculo deve ficar centralizado no backend. Modalidades diferentes poderão exigir estratégias de precificação diferentes; a estrutura definitiva dessas estratégias será decidida após o amadurecimento das regras. A direção atual é um monólito modular, separando regras comerciais, apresentação e persistência, sem complexidade antecipada para múltiplas lojas.

O MVP atende inicialmente uma loja. Enxovais e outras categorias, múltiplas empresas, pagamentos, pedidos, PDF, histórico, agendamentos, relatórios e simulação por IA são possibilidades futuras, não regras da modalidade em levantamento.

## Identidade visual

Vermelho nos destaques e ações, branco como base e preto pontual para texto e contraste. A logomarca oficial da pasta do projeto deve ser usada. A vitrine deve parecer um catálogo comercial moderno, não um ERP.

## Estado do levantamento

A primeira modalidade documentada é **`ILHOS_TRADICIONAL_VARAO_SIMPLES`**, com inversão de tecido até 2,60 m de altura e sem inversão acima desse limite. Há dois resultados finais validados pela Tati: [CT-001 e CT-002](CASOS_DE_TESTE.md). Novas respostas confirmam multiplicadores ×2 usual e ×3 para mais franzimento, o próximo tamanho comercial de varão para medidas intermediárias e duas barras de 2,50 m no exemplo de 5,00 m. A tabela de larguras para tecido ainda contém divergências com a padronização de 2,90 m por parte. A [RN-007](REGRAS_DE_NEGOCIO.md#rn-007--preço-da-instalação) registra a tabela de instalação recebida; seus limites e medidas intermediárias continuam em [PENDENCIAS.md](PENDENCIAS.md). Nenhuma dessas novas regras foi implementada nesta etapa de documentação.

## Outros registros do repositório

[`ESCOPO.md`](../ESCOPO.md), [`ARQUITETURA.md`](../ARQUITETURA.md) e [`gestao/`](../gestao/STATUS.md) registram a origem e o andamento técnico. Quando uma proposta antiga divergir de uma regra comercial validada aqui, prevalece `docs/REGRAS_DE_NEGOCIO.md`; registre a divergência antes de alterar código.
