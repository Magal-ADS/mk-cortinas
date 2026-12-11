# Pendências comerciais e divergências conhecidas

Atualizado em: 2026-12-11

Origem: consolidação do usuário com informações da Tati em 2026-12-11. Consulte as regras por identificador em [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md). **Não preencher lacunas por interpolação ou suposição.**

## Prioridade atual: fechar `ILHOS_TRADICIONAL_VARAO_SIMPLES`

| ID | Questão ou material a obter da loja | Regras / casos afetados | Situação |
|---|---|---|---|
| P-001 | Qual a tabela completa de **quantidade de partes** por faixa de largura do varão e por nível de franzimento, incluindo larguras intermediárias, pouco franzida e bem franzida? | RN-002, RN-003, RN-004; CT-002 a CT-004 | PENDENTE. Confirmados apenas os pontos 2,00 m (1/2 partes), 2,50 m bem franzida (2) e 3,00 m bem franzida (2). |
| P-002 | Com inversão, qual multiplicador corresponde a **pouco franzida**? O multiplicador padrão 2 corresponde formalmente a **bem franzida**? A margem de 0,40 m muda entre níveis? | RN-001, RN-004; CT-001 | PENDENTE para a variação; o padrão `×2 + 0,40 m` de CT-001 está VALIDADO. |
| P-003 | A tabela do kit varão cromado 28 mm representa a referência mais cara adequada em todas as metragens listadas? Como escolher/preçar **medidas intermediárias** como 2,80 m, medidas **acima de 4,00 m** e outros modelos? | RN-006; CT-004 | PARCIALMENTE VALIDADO. Não arredondar 2,80 m para 3,00 m sem resposta. |
| P-004 | Qual a **tabela completa de instalação** por largura e altura? Quais incrementos, faixas e limites? O franzimento altera o serviço? | RN-007, RN-008, RN-009; CT-001 a CT-004 | PARCIALMENTE VALIDADO. R$ 80,00 em 2,00 × 2,60 m e R$ 90,00 em 2,00 × 3,00 m confirmados; demais falas não formam fórmula. |
| P-005 | Visita técnica será cobrada, inclusa, opcional ou apenas informativa? Quando se aplica e como o valor é definido? | RN-008, RN-009 | PENDENTE. |
| P-006 | Como a vitrine apresentará **tecido, forro, varão e outros serviços** sem revelar custos internos? A instalação será sempre comunicada como “inclusa” nesta modalidade? | RN-009 | PARCIALMENTE VALIDADO: ocultar o preço individual da instalação já está VALIDADO; detalhamento dos demais itens está PENDENTE. |
| P-007 | Quais são os limites mínimos e máximos de largura e altura aceitos e as medidas possíveis de varão? Existe arredondamento ou intervalo para medidas informadas pelo cliente? | RN-001 a RN-007 | PENDENTE. |
| P-008 | Quais combinações reais de tecido, forro, cor e modelo serão oferecidas? Como cada combinação recebe seu preço por metro e há acréscimos por acabamento? | RN-005 e catálogo | PENDENTE além do exemplo linho + microfibra a R$ 125,00/m. |
| P-009 | Qual a precisão e o arredondamento comerciais para metragens de consumo e valores monetários em casos não inteiros? | Convenções; RN-001, RN-002, RN-008 | PENDENTE. Usar precisão decimal, sem escolher um arredondamento final por conta própria. |
| P-010 | Qual canal, contato e texto comercial encerra a simulação pública? | Jornada da vitrine | PENDENTE. |
| P-011 | Obter a imagem original da tabela de varões e, quando disponíveis, as próximas mensagens, transcrições ou imagens da Tati para rastrear a origem direta de cada informação. | Proveniência de RN-006 e atualizações futuras | PENDENTE de material; esta versão foi consolidada pelo usuário. |

### Modalidades posteriores

| ID | Informação necessária | Situação |
|---|---|---|
| P-012 | Fórmulas do ilhós tradicional com **varão duplo**, incluindo preços separados de tecido e forro, varão duplo e instalação. | PENDENTE; tratar após a modalidade simples. |
| P-013 | Regras dos demais modelos de cortina, estratégias de franzimento e sistemas de instalação. | PENDENTE; levantamento futuro. |

## Diferenças entre a regra documentada e o recorte demonstrativo existente

Estas são **lacunas de implementação futuras**, não novas fórmulas. A tarefa de 2026-12-11 foi apenas documental.

| ID | Estado demonstrativo existente | Regra comercial de referência / ação futura |
|---|---|---|
| G-001 | O simulador de exemplo usa preço fixo, por m² ou por metro linear de largura. | RN-001 e RN-002 calculam **consumo linear de tecido**, depois multiplicam pelo preço por metro para a modalidade em levantamento. Não tratar os modos de demonstração como regra da Tati. |
| G-002 | Não há seleção/cálculo de partes, franzimento, tecido/forro combinado nem varão no orçamento demonstrativo. | Modelar somente após resolver P-001 a P-003 e P-008; validar com CT-001 a CT-004. |
| G-003 | Instalação tem preço opcional estático por produto e pode ser desmarcada pelo cliente. | RN-007 exige cálculo por largura e altura; obrigatoriedade/escolha ainda precisa de validação. |
| G-004 | A resposta pública e a interface demonstrativa expõem a instalação como linha monetária. | RN-009 exige incluir o custo no total **sem revelar seu valor individual**, inclusive na API. Corrigir antes de publicar orçamento real. A proposta anterior em `ESCOPO.md` foi substituída neste ponto. |
| G-005 | Visita técnica também é opção com preço por produto. | Manter como demonstração até P-005 definir sua aplicabilidade e apresentação. |

## Última mensagem encaminhada à Tati, aguardando resposta

A consolidação do usuário informa que a conversa estava neste ponto:

> Entendi, Tati! Gostei bastante da ideia de deixar o cliente escolher entre pouco franzida e bem franzida. Consigo colocar essa opção no sistema, inclusive com imagens para facilitar a escolha.
>
> Vamos padronizar os múltiplos de 2,90 m também, conforme você falou.
>
> Só vou precisar que você me ajude a definir mais uma tabelinha, com a quantidade de partes necessárias para cada largura de varão, tanto para pouco franzida quanto para bem franzida, quando a altura ultrapassa 2,60 m.
>
> Por exemplo:
>
> Varão de 2 m: pouco franzida: 1 parte; bem franzida: 2 partes.
>
> Varão de 3 m: pouco franzida: ?; bem franzida: 2 partes.
>
> E assim por diante, para as demais larguras.
>
> Quando utilizamos a inversão, até 2,60 m de altura, qual seria o multiplicador para uma cortina pouco franzida? Para bem franzida continuamos utilizando o dobro?
>
> Sobre os varões, quando a medida for intermediária, por exemplo, 2,80 m, consideramos o valor do varão de 3 m?
>
> Com isso e a tabelinha de instalação que você vai montar, acredito que conseguimos finalizar essa primeira modalidade de cortina.

As respostas devem atualizar as regras, os casos de teste e o [histórico](HISTORICO_DE_DECISOES.md) antes de qualquer implementação correspondente.
