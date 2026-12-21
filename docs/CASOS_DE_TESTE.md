# Casos comerciais para validação futura

Atualizado em: 2026-12-18

Origem: exemplos da Tati consolidados pelo usuário, tabela de instalação, respostas posteriores e fotografias das tabelas de trilhos encaminhadas em 2026-12-16 e 2026-12-18. Os cálculos abaixo são **referências documentais**; os casos da modalidade com varão possuem regressões automatizadas específicas. Medidas em metros, consumo em metros lineares e valores em reais. Regras: [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md).

Em 2026-12-15, o usuário informou que Tati aprovou integralmente o [resumo em PDF](resumo-para-tati-varao-simples.pdf). CT-016 delimita o que essa conferência reforça; não cria resultados para medidas ausentes do PDF.

| Caso | Situação do resultado | Valor |
|---|---|---:|
| CT-001 | **VALIDADO**: total final | **R$ 710,00** |
| CT-002 | **VALIDADO no preço da instalação; total atualizado derivado** | R$ 100,00 de instalação; **R$ 1.080,00** derivado; R$ 1.070,00 histórico SUBSTITUÍDO |
| CT-003 | **VALIDADO**: consumo e cortina; total final HIPÓTESE | R$ 450,00 de cortina; hipótese antiga de R$ 620,00 SUBSTITUÍDA nos seus insumos |
| CT-004 | **PARCIALMENTE VALIDADO**: consumo e subtotal sem instalação | R$ 912,50 de subtotal; total final pendente |
| CT-005 | **PARCIALMENTE VALIDADO**: referências de instalação recebidas | Valores da RN-007; pontos conflitantes resolvidos em CT-013/CT-014, limites de faixa pendentes |
| CT-006 | **VALIDADO para seleção de varão**: 2,80 m usa tamanho 3,00 m | R$ 100,00 na tabela cromada 28 mm |
| CT-007 | **VALIDADO para seleção de varão**: 3,50 m usa tamanho 4,00 m | R$ 150,00 na tabela cromada 28 mm; seleção física em revisão |
| CT-008 | **VALIDADO para o exemplo de varão**: 5,00 m usa duas barras de 2,50 m | R$ 180,00 na tabela cromada 28 mm |
| CT-009 | **PARCIALMENTE VALIDADO**: tabela corrigida de partes e opção ×3 | Consumo calculável onde a quantidade de partes estiver definida |
| CT-010 | **VALIDADO para consumo**: 2,00 × 2,60 m com inversão ×3 | (2,00 × 3) + 0,40 = 6,40 m; preço depende da combinação selecionada |
| CT-011 | **VALIDADO para seleção e consumo**: 2,80 m usa largura original no tecido | Varão comercial 3,00 m; com inversão ×2: 6,00 m de consumo |
| CT-012 | **PARCIALMENTE VALIDADO**: resposta da Tati sobre instalação | 2,00 × 3,10 m = R$ 100,00; 5,00 × 5,00 m = R$ 450,00; dúvida de 2,00 × 3,20 m resolvida em CT-014 |
| CT-013 | **PARCIALMENTE VALIDADO**: resposta complementar sobre instalação | 3,00 × 3,00 m = R$ 100,00; progressão por altura ainda pendente |
| CT-014 | **PARCIALMENTE VALIDADO**: confirmação de dois preços de instalação | 2,00 × 3,20 m = R$ 110,00; 3,00 × 3,50 m = R$ 120,00; regra geral ainda pendente |
| CT-015 | **VALIDADO no preço exato; política por cidade adiada** | 2,00 × 3,00 m = R$ 100,00 após autocorreção; cidades e deslocamento fora do escopo atual |
| CT-016 | **VALIDADO no conteúdo apresentado à Tati** | Resumo do varão simples conferido; faixas intermediárias, trilho e demais pontos omitidos seguem sem resultado esperado |
| CT-017 | **DECISÃO TÉCNICA para a prévia interna** | Administrador calcula CT-001 mesmo com produto inativo; 2,00 × 3,00 m sem regra de partes pede confirmação manual; resumo do cliente oculta o preço individual da instalação |

## CT-001 — Ilhós tradicional, varão simples, com inversão

**Status: VALIDADO integralmente para este exemplo.** Relacionado a RN-001, RN-005, RN-006, RN-007 e RN-008.

| Entrada | Valor |
|---|---:|
| Largura do varão | 2,00 m |
| Altura final | 2,60 m |
| Multiplicador padrão | 2 |
| Margem de inversão | 0,40 m |
| Tecido linho + forro microfibra | R$ 125,00 por metro linear combinado |
| Varão | R$ 80,00 |
| Instalação | R$ 80,00 |

```text
Consumo = (2,00 m × 2) + 0,40 m = 4,40 m
Cortina = 4,40 m × R$ 125,00/m = R$ 550,00
Total = R$ 550,00 + R$ 80,00 + R$ 80,00 = R$ 710,00
```

**Resultado esperado final: R$ 710,00.** A altura de 2,60 m confirma a inclusão do limite no método com inversão. A associação desse padrão ao nome de uma opção de franzimento ainda precisa ser confirmada.

## CT-002 — Ilhós tradicional, varão simples, sem inversão, bem franzida

**Status: VALIDADO no preço exato de instalação após a autocorreção da Tati; total atualizado DERIVADO.** Consumo, cortina e varão permanecem como no exemplo anterior. Relacionado a RN-002, RN-003, RN-005, RN-006, RN-007 e RN-008.

| Entrada | Valor |
|---|---:|
| Largura do varão | 2,00 m |
| Altura final | 3,00 m |
| Partes | 2 |
| Largura útil padronizada por parte | 2,90 m |
| Margem por parte | 0,60 m |
| Tecido + forro | R$ 125,00 por metro linear combinado |
| Varão | R$ 80,00 |
| Instalação | R$ 100,00; anteriormente R$ 90,00 |

```text
Largura disponível para franzimento = 2 × 2,90 m = 5,80 m
Altura de corte = 3,00 m + 0,60 m = 3,60 m
Consumo = 3,60 m × 2 partes = 7,20 m
Cortina = 7,20 m × R$ 125,00/m = R$ 900,00
Total = R$ 900,00 + R$ 80,00 + R$ 100,00 = R$ 1.080,00
```

**Resultado atualizado derivado: R$ 1.080,00.** Os 5,80 m representam largura disponível para franzimento; **7,20 m** são o consumo faturável de tecido. O resultado anterior de **R$ 1.070,00** usava R$ 90,00 de instalação e fica **SUBSTITUÍDO** após a autocorreção final da Tati para R$ 100,00. Ela não afirmou o novo total diretamente; ele resulta da soma dos componentes documentados.

## CT-003 — Sem inversão, pouco franzida, varão de 2,00 m

**Status: PARCIALMENTE VALIDADO.** Consumo e valor da cortina confirmados; o total a seguir é **HIPÓTESE**. Relacionado a RN-002, RN-003, RN-005 e P-004.

| Entrada | Valor |
|---|---:|
| Largura do varão | 2,00 m |
| Altura final | 3,00 m |
| Partes para pouco franzida | 1 |
| Largura útil padronizada | 2,90 m por parte |
| Margem por parte | 0,60 m |
| Tecido + forro | R$ 125,00 por metro linear combinado |

```text
Largura disponível para franzimento = 1 × 2,90 m = 2,90 m
Consumo = (3,00 m + 0,60 m) × 1 parte = 3,60 m
Cortina = 3,60 m × R$ 125,00/m = R$ 450,00
```

**Valor confirmado da cortina: R$ 450,00.** A hipótese anterior usava o varão e a instalação antigos de CT-002: R$ 450,00 + R$ 80,00 + R$ 90,00 = **R$ 620,00**. O insumo de instalação de R$ 90,00 foi **SUBSTITUÍDO** nesse ponto; não promover o total hipotético a orçamento real. Tati ainda precisa confirmar se o franzimento influencia a instalação.

## CT-004 — Sem inversão, bem franzida, varão de 3,00 m

**Status: PARCIALMENTE VALIDADO.** Duas partes foram confirmadas para este exemplo; o subtotal é derivado dos parâmetros informados e o total final depende da instalação. Relacionado a RN-002, RN-003, RN-005, RN-006 e P-004.

| Entrada | Valor |
|---|---:|
| Largura do varão | 3,00 m |
| Altura final | 2,65 m |
| Franzimento | Bem franzida |
| Partes | **2** |
| Largura útil padronizada | 2,90 m por parte |
| Margem por parte | 0,60 m |
| Tecido + forro | R$ 125,00 por metro linear combinado |
| Varão de 3,00 m | R$ 100,00, conforme tabela recebida |
| Instalação | PENDENTE |

```text
Largura disponível para franzimento = 2 × 2,90 m = 5,80 m
Consumo = (2,65 m + 0,60 m) × 2 partes = 6,50 m
Cortina = 6,50 m × R$ 125,00/m = R$ 812,50
Subtotal sem instalação = R$ 812,50 + R$ 100,00 = R$ 912,50
```

**Subtotal documentado: R$ 912,50.** Não fixar um total final até a instalação ser confirmada. Este caso deve impedir que a fórmula rejeitada `ceil((3,00 × 2) / 2,90)` produza incorretamente **3 partes**.

## CT-005 — Matriz de instalação recebida da Tati

**Status: PARCIALMENTE VALIDADO.** Os valores foram fornecidos diretamente pela Tati; a cobertura e os limites entre as linhas não foram definidos. Este caso documenta referências para testes futuros, **sem** selecionar uma faixa para medidas intermediárias. Relacionado a RN-007 e P-004, P-014 a P-016.

O painel administrativo rejeita faixas ativas sobrepostas ao salvar. A decisão do MVP para medidas sem faixa única válida é pedir confirmação manual, sem total público. Isso não amplia a cobertura comercial desta matriz.

Tati esclareceu posteriormente que não há outra tabela de instalação além da já enviada. Esse esclarecimento não altera os resultados esperados deste caso: os pontos exatos confirmados permanecem calculáveis e as medidas sem preço único válido continuam em confirmação manual.

| Largura informada | Altura informada | Valor informado | Observação |
|---|---|---:|---|
| 2,00 m | 2,90 m | R$ 80,00 | Ponto informado. |
| 2,00 m | 3,20 m | R$ 90,00 | **SUBSTITUÍDO** por R$ 110,00 nesse ponto em CT-014. |
| 2,00 m | 3,50 m até 4,50 m | R$ 100,00 | **EM REVISÃO** diante dos R$ 110,00 em 3,20 m e do acréscimo por altura. |
| 3,00 m | 2,90 m | R$ 100,00 | Ponto informado. |
| 3,00 m | 3,00 m até 4,00 m | R$ 150,00 | **SUBSTITUÍDO** nos pontos 3,00 × 3,00 m e 3,00 × 3,50 m; restante da linha **EM REVISÃO**. |
| 3,50 m | 3,00 m | R$ 150,00 | Ponto informado. |
| 3,50 m | 4,50 m | R$ 180,00 | Ponto informado. |
| 3,50 m | 6,00 m | R$ 250,00 | Ponto informado. |
| 4,00 m | 3,00 m | R$ 180,00 | Ponto informado. |
| 4,00 m | 5,00 m | R$ 200,00 | Ponto informado. |
| 4,00 m | 6,00 m | R$ 300,00 | Ponto informado. |
| De 5 a 6 m | Até 3,50 m | R$ 350,00 | Largura e altura mínima/limites a confirmar. |
| “acima de 5 e 6m larg” | “acima 4m” | R$ 450,00 | Largura esclarecida como 5 a 6 m; 5,00 × 5,00 m confirmado. Demais limites pendentes. |

**Regressões comerciais:** CT-001 (2,00 × 2,60 m → instalação de R$ 80,00; total de **R$ 710,00**) e CT-002 (2,00 × 3,00 m → instalação de R$ 100,00; total **derivado** de R$ 1.080,00). O total anterior de CT-002, R$ 1.070,00, está preservado no histórico. CT-003 continua com total hipotético e CT-004 continua sem valor final de instalação. Não gerar resultado para 3,25 × 3,00 m ou outras lacunas por arredondamento automático; 2,00 × 3,10 m foi esclarecido em CT-012.

A carga de dados confirmados registra pontos exatos de instalação sem ampliar as faixas. CT-001 já é calculável com os registros carregados. CT-002 segue testado com duas partes configuradas explicitamente; a carga padrão não associa “bem franzida” aos multiplicadores ×2/×3 enquanto RN-004 estiver em revisão.

## CT-006 — Medida intermediária de varão: 2,80 m

**Status: VALIDADO para a escolha do tamanho comercial; preço derivado da tabela cromada 28 mm.** Tati confirmou explicitamente **2,80 m → varão de 3,00 m**. A tabela da RN-006 informa **R$ 100,00** para 3,00 m. Este é apenas um caso do **varão**; não define o cálculo do tecido, a instalação ou o total de um orçamento. Relacionado a RN-006 e P-003, P-020.

## CT-007 — Medida de 3,50 m de varão

**Status: VALIDADO para a escolha informada; critério comercial em revisão.** Tati confirmou explicitamente **3,50 m → varão de 4,00 m**, cujo preço na tabela cromada 28 mm é **R$ 150,00**. A mesma tabela também contém uma linha para varão de **3,50 m por R$ 150,00**; o preço coincide, mas a escolha do tamanho comercial requer esclarecimento. Não inferir preço de tecido ou instalação. Relacionado a RN-006 e P-020.

## CT-008 — Varão de 5,00 m com duas barras

**Status: VALIDADO para o exemplo informado; sem regra geral para outras larguras.** Tati especificou **duas barras de 2,50 m** para 5,00 m. A tabela cromada 28 mm informa **R$ 90,00** por barra de 2,50 m; portanto, **2 × R$ 90,00 = R$ 180,00** para o conjunto do exemplo. Não concluir que exatamente 4,00 m ou qualquer outra largura usa a mesma decomposição. Relacionado a RN-006 e P-003, P-020.

## CT-009 — Cenários ainda sem resultado comercial fechado

**Status: PARCIALMENTE VALIDADO.** A Tati corrigiu a multiplicação anterior. Os cenários abaixo registram o que já se pode calcular e o que ainda depende de configuração:

| Entrada ou cenário | Registro recebido | Por que não há resultado esperado definitivo |
|---|---|---|
| Largura 4,00 m, sem inversão | 3 ou 4 partes = 8,70 ou 11,60 m para franzimento | Menor opção = menos franzimento; maior = mais. |
| Largura 5,00 m, sem inversão | 4 partes = 11,60 m para franzimento | Outras opções não confirmadas. |
| Largura 6,00 m, sem inversão | 5 partes = 14,50 m para franzimento | Outras opções não confirmadas. |
| Largura exatamente 2,00 m | 1 ou 2 partes | A quantidade de partes de CT-002/CT-003 permanece validada; CT-002 usa o preço corrigido da instalação. |
| Largura 2,80 m, sem inversão | 2 partes usuais ou 3 para mais franzimento | Altura e preço precisam ser informados para calcular um total. |
| Com inversão e franzimento ×3 | Multiplicador 3 e margem 0,40 m | O consumo é calculável; nome comercial ainda pendente. |

Os valores anteriores de 10,80 m e 13,60 m foram **SUBSTITUÍDOS** após a Tati confirmar erro de multiplicação. Relacionado a RN-001 a RN-004 e P-017 a P-019.

## CT-010 — Limite de altura com franzimento extra

**Status: VALIDADO para o consumo; preço final depende dos itens configurados.** Largura original **2,00 m**, altura **2,60 m**, multiplicador **3**, margem **0,40 m**. Com inversão: `(2,00 × 3) + 0,40 = 6,40 m`. A altura exata de 2,60 m continua no método com inversão. Não atribuir automaticamente o preço final de CT-001 a esta opção.

## CT-011 — Medida original preservada ao precificar varão

**Status: VALIDADO para consumo e seleção do varão.** Largura solicitada **2,80 m**, altura até **2,60 m**, multiplicador padrão **2** e margem **0,40 m**. Consumo de tecido: `(2,80 × 2) + 0,40 = 6,00 m`. Varão comercial: **3,00 m**, com preço de **R$ 100,00** na tabela cromada de 28 mm. Não substituir 2,80 por 3,00 no consumo.

## CT-012 — Resposta sobre instalação em 2,00 m e 5,00 m de largura

**Origem:** transcrição da resposta de áudio da Tati enviada pelo usuário em 2026-12-14. A data do áudio original não foi informada. Relacionado a RN-007, P-004, P-015 e P-021.

| Largura | Altura | Instalação | Status |
|---:|---:|---:|---|
| 2,00 m | 3,10 m | R$ 100,00 | **VALIDADO no ponto exato**. |
| 2,00 m | 3,20 m | R$ 90,00 na tabela anterior; acréscimo de R$ 10,00 sobre R$ 100,00 sugeriria R$ 110,00 | **EM REVISÃO nesta resposta**; resolvido em CT-014. |
| 5,00 m | 5,00 m | R$ 450,00 | **VALIDADO no ponto exato**. |

A fala sobre acréscimo de R$ 10,00 a cada 20 cm não define a medida inicial nem a mudança ao atingir 4,00 m. Os valores acima não autorizam interpolação nem uma faixa para todas as larguras de 5 a 6 m.

## CT-013 — Resposta complementar sobre instalação

**Origem:** mensagem do usuário de 2026-12-14 com respostas atribuídas à Tati; data e arquivo do áudio original não informados. Relacionado a RN-007, P-004, P-014, P-015 e P-021.

| Largura | Altura | Registro recebido | Resultado para o MVP |
|---:|---:|---|---|
| 3,00 m | 3,00 m | “pode manter ainda 100 reais” | **VALIDADO no ponto exato:** instalação de R$ 100,00. Substitui os R$ 150,00 da tabela somente neste ponto. |
| 3,00 m | 3,50 m | “já entra entre 120”; depois “120, 130, 140” com R$ 10,00 a cada 20 cm | **PARCIALMENTE VALIDADO nesta resposta:** preço exato confirmado depois em CT-014. |
| 2,00 m | 3,20 m | “sim” à pergunta “R$ 90,00 ou R$ 110,00?” | **EM REVISÃO nesta resposta:** preço exato confirmado depois em CT-014. |
| 5,00 a 6,00 m | Limite de altura indefinido | “pode manter a mesma coisa” e exemplo transcrito como “2 por 3 por 4” | **PENDENTE:** não define início nem limite superior da faixa de R$ 450,00; não gerar faixa automática. |

CT-001 e CT-002 continuam sendo regressões obrigatórias. O novo ponto de 3,00 × 3,00 m não valida o restante da linha de R$ 150,00 nem uma fórmula de acréscimos. A resposta posterior para os pontos 2,00 × 3,20 m e 3,00 × 3,50 m está em CT-014.

## CT-014 — Dois preços de instalação confirmados

**Origem:** resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados. Relacionado a RN-007, P-004, P-014 e P-021.

| Largura | Altura | Instalação | Situação anterior |
|---:|---:|---:|---|
| 2,00 m | 3,20 m | **R$ 110,00 — VALIDADO no ponto exato** | R$ 90,00 da tabela original **SUBSTITUÍDO** nesse ponto; dúvida de CT-012/CT-013 resolvida. |
| 3,00 m | 3,50 m | **R$ 120,00 — VALIDADO no ponto exato** | R$ 150,00 da linha original **SUBSTITUÍDO** nesse ponto; dúvida de CT-013 resolvida. |

Tati reiterou R$ 10,00 a cada 20 cm de altura e um aumento maior depois de “quatro, cinco metros”. O limite pode significar 4,50 m ou uma referência aproximada entre 4,00 e 5,00 m. Sem ponto de partida, abrangência por largura e tratamento das frações de 20 cm, não há resultado esperado para outras medidas. A faixa de R$ 450,00 também segue sem limite superior confirmado.

## CT-015 — Nova fala sobre 2,00 × 3,00 m e cidades

**Origem:** resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados. Relacionado a RN-007, RN-009, RN-010, P-022 e P-023.

| Situação | Informação recebida | Estado atual |
|---|---|---|
| Instalação em 2,00 × 3,00 m | Primeiro “dá noventa”, depois “dois por três é cem, né? É isso aí” | **VALIDADO no ponto exato após autocorreção:** R$ 100,00. CT-002 usa total derivado de R$ 1.080,00; R$ 90,00 e R$ 1.070,00 são históricos SUBSTITUÍDOS. |
| 2,00 × 3,20 m | A fala repete R$ 110,00 antes da autocorreção sobre 2,00 × 3,00 m | **VALIDADO no ponto exato em CT-014**; a nova fala não fornece substituição inequívoca. |
| Cidades mencionadas | “Rio Preto”, Mirassol e “Badivacite” com “instalação cortesia” | **PENDENTE e ADIADO pelo usuário.** A fala fica registrada sem afetar o fluxo atual. |
| Demais cidades | Cedral e Catanduva como exemplos; consultar tabela de deslocamento | **PENDENTE e ADIADO pelo usuário.** Não calcular deslocamento. |

A autocorreção final para R$ 100,00 resolve o ponto 2,00 × 3,00 m. A decisão anterior de pedir confirmação manual foi temporária e está preservada em DEC-031; o novo total é derivado, sem fórmula geral para outras medidas.

## CT-016 — Conferência do resumo da modalidade com varão simples

**Origem:** relato do usuário em 2026-12-15 de que Tati considerou “completamente certo” o PDF de duas páginas em primeira pessoa. A confirmação reforça RN-001 a RN-007 e RN-009 somente no conteúdo apresentado: fórmulas e margens de tecido, quantidades de partes nas larguras listadas, exemplo de material, tabela do kit cromado 28 mm, exemplo de duas barras para 5,00 m, quinze preços de instalação por medida exata, referência de R$ 350,00 para largura de 5 a 6 m e altura até 3,50 m, e texto “instalação inclusa”. CT-001 e CT-002 mantêm seus resultados. Não há resultado novo para larguras/alturas intermediárias, nem fórmula de instalação acima de aproximadamente 4,50 m. O trilho permanece sem caso numérico até a explicação da Tati.

## CT-017 — Montagem de orçamento no painel

**Origem:** usuário observou em 2026-12-15 que o painel permite cadastrar preços, mas não montar o orçamento de um cliente. Para a modalidade real, a tela administrativa deve permitir escolher o produto interno inativo, a combinação de tecido/forro, o franzimento, o varão e as medidas, sem exigir publicação na vitrine ou cor ainda não cadastrada. Com os dados confirmados de CT-001 (2,00 × 2,60 m), o resultado interno é R$ 550,00 de cortina + R$ 80,00 de varão + R$ 80,00 de instalação = **R$ 710,00**, com o valor individual da instalação visível apenas ao administrador. O resumo para o cliente mostra o total e “Instalação inclusa”, sem o preço individual. Em 2,00 × 3,00 m, enquanto a faixa de partes estiver ausente, a tela pede confirmação manual e não exibe total. O acesso é restrito a administradores; não há histórico persistido.

**Correção de clareza:** no exemplo de **3,50 × 4,00 m**, com franzimento ×2, a prévia administrativa deve explicar que faltam **a regra de quantidade de partes** para essa largura e franzimento e **o preço da instalação** para a medida. Nenhum total é exibido. A resposta pública continua genérica e não revela os motivos internos.

## CT-018 — Preferência pelo maior valor em orçamento remoto

**Status: VALIDADO para o critério qualitativo; PARCIALMENTE VALIDADO para uma fórmula automática.** Origem: áudio da Tati transcrito pelo usuário em 2026-12-15. Tati prefere o valor maior de instalação quando há dúvida, pois acesso, esforço e dificuldade da parede só podem ser avaliados no local. Ela reconheceu que R$ 10,00 por 20 cm pode conflitar com a tabela. Para 3,50 m de largura, a tabela traz R$ 150,00 em 3,00 m de altura e R$ 180,00 em 4,50 m; aplicar R$ 10,00 a cada 20 cm desde 3,00 m produziria R$ 200,00 em 4,00 m. O valor de R$ 200,00 para 3,00 × 4,00 m foi citado como preço já cobrado em determinada situação, sem virar preço fixo desse ponto. Uma sugestão administrativa deve ser ajustável e identificada como estimativa; preço exato confirmado prevalece. A seleção de partes de CT-017 continua separada.

**Comportamento técnico da prévia:** em 3,50 × 4,00 m, a instalação sugerida é R$ 200,00; com 3,50 × 4,50 m, o preço exato de R$ 180,00 prevalece. Em 3,00 × 4,00 m, sem ponto superior utilizável até aproximadamente 4,50 m na mesma largura, a equipe informa o valor; não promover o exemplo de R$ 200,00 a regra. A equipe pode ajustar a instalação e escolher a quantidade de partes para obter um total interno. O cálculo público continua exigindo configuração confirmada.

Com o novo ponto exato de 3,00 × 5,50 m, a prévia continua sem sugestão de instalação para **3,00 × 4,00 m**: um ponto superior acima de aproximadamente 4,50 m não deve ser usado para preencher automaticamente alturas menores. Essa proteção técnica evita levar os R$ 250,00 do exemplo alto para uma altura não validada.

## CT-019 — Prévia interna de 3,50 × 4,00 m sem preenchimento manual

**Status: HIPÓTESE TÉCNICA AJUSTÁVEL, derivada de pontos confirmados.** Origem: captura do usuário em 2026-12-15 mostrando que o painel sugeriu R$ 200,00 de instalação, mas não fechou o orçamento porque deixou as partes em branco. Com franzimento provisório ×2, a prévia interna sugere **2 partes** para 3,50 m e **R$ 200,00** de instalação. Consumo: (4,00 + 0,60) × 2 = **9,20 m**; linho + microfibra: **R$ 1.150,00**; varão cromado comercial de 4,00 m: **R$ 150,00**; total interno estimado: **R$ 1.500,00**. A equipe pode ajustar partes e instalação. O total não valida o preço de R$ 200,00 nem a associação ×2→2 partes como regra definitiva da Tati. O cálculo público mantém confirmação manual.

## CT-020 — Orçamento interno de 3,00 × 5,50 m confirmado pela Tati

**Status: VALIDADO para o orçamento exato apresentado.** Origem: captura do painel enviada pelo usuário à Tati e resposta dela reproduzida em captura em 2026-12-15. Com linho + microfibra, opção provisória ×2 e **3,00 × 5,50 m**, a prévia sugeriu **2 partes**. O usuário informou manualmente **R$ 250,00 de instalação**; o sistema mostrou 12,20 m de consumo, cortina de **R$ 1.525,00**, varão comercial de **3,00 m por R$ 100,00** e total de **R$ 1.875,00**. Tati repetiu as dimensões, materiais e total e respondeu “Sim validado”. O preço de instalação pode ser cadastrado no ponto exato; a prévia interna deve reproduzir o total sem preenchimento manual da instalação, mantendo a possibilidade de ajuste conforme o local.

Tati usou a expressão “varão comum com 5,80 m larg”, diferente do varão de 3,00 m exibido na captura. **5,80 m** também é a largura útil de **2 partes de 2,90 m**; não há confirmação explícita de que ela se referia a essa largura. Preservar a expressão sem convertê-la em regra de varão, nem estender este orçamento a outras medidas ou condições.

## CT-021 — Trilho suíço simples de teto com inversão, 2,00 × 2,60 m

**Status: VALIDADO para os componentes do ponto exato; total derivado ainda não afirmado pela Tati.** Origem: mensagens da Tati em captura e áudio transcrito pelo usuário em 2026-12-15, complementados por confirmação e fotografia da tabela em 2026-12-16. Na opção de **menor franzimento**, a largura inicial de tecido é **2,00 × 2,10 = 4,20 m**. Com inversão, acrescentar **0,40 m**, chegando a **4,60 m faturáveis**. Para linho + forro de microfibra em **prega Wave**, usar **R$ 130,00/m**: **4,60 × R$ 130,00 = R$ 598,00**. Tati acrescentou **R$ 30,00 pelo trilho suíço simples de teto completo de 2,00 m** e **R$ 80,00 de instalação**. A soma aritmética é **R$ 708,00**, ainda não afirmada por ela como total final. A opção de 2,60 m por metro de trilho ainda não tem exemplo completo.

Tati esclareceu depois que chama a referência de **2,10 m por metro de trilho** de tecido “em dobro” e a de **2,60 m** de mais que o dobro, com franzimento maior. O nome visual da primeira opção não altera o cálculo deste caso: o fator é **2,10**, não 2,00. A foto ilustrativa mencionada por ela não acompanha a transcrição encaminhada ao projeto.

## CT-022 — Espaço de sanca e escolha da prega

**Status: PARCIALMENTE VALIDADO; sem preço numérico.** Origem: áudios transcritos, mensagens e fotografia de uma sanca encaminhados pelo usuário em 2026-12-15. Para prega **Wave** e mais tecido, Tati recomenda **15 a 20 cm** de espaço. A onda foi descrita como cerca de **7,5 cm à frente** e **7 cm atrás** do trilho; numa sanca de **10 cm**, pode esfregar e amassar. Num vão de **8 cm**, um trilho simples de aproximadamente **3 cm** ainda pode ser instalado, mas a Wave não cabe adequadamente. Pode-se reduzir tecido ou usar outro tipo de prega, como **prega macho** ou **franzidor**. A fotografia ilustra o vão, mas não fornece escala para atribuir centímetros à obra mostrada. A seleção e o preço dessas alternativas continuam pendentes.

## CT-023 — Trilho de 2,00 m com altura de 4,00 m

**Status: VALIDADO para a escolha de partes, consumo e cortina neste exemplo; total narrado registrado, instalação geral EM REVISÃO.** Origem: explicação inicial da Tati em 2026-12-15 e áudio complementar transcrito pelo usuário em 2026-12-16. Para **2,00 m de largura × 4,00 m de altura, fita Wave, sem inversão**, o tecido vem em partes de 2,90 m de largura. Uma parte não supera o dobro da largura do trilho (4,00 m); **duas partes oferecem 5,80 m de largura de tecido para franzir**. Cada parte consome **4,00 + 0,60 = 4,60 m** para altura e acabamento; **4,60 × 2 = 9,20 m faturáveis**. Com linho + microfibra Wave a R$ 130,00/m, a cortina custa **R$ 1.196,00**. Os **5,80 m** explicam a largura disponível para franzir, e os **9,20 m** são a metragem faturável neste caso.

Tati acrescentou **R$ 30,00 por um trilho chamado de “teflon”** e usou **R$ 100,00 de instalação**, somando **R$ 1.326,00**. Esse é o **resultado do exemplo que ela narrou**; a conta confere. Ela formulou o valor da instalação como pergunta (“não é?”), enquanto 2,00 × 3,20 m já foi confirmado por R$ 110,00. Os R$ 30,00 coincidem com a linha do trilho suíço simples de teto de 2,00 m, sem confirmação de equivalência entre os nomes. Não generalizar os R$ 100,00 para toda instalação de 2,00 × 4,00 m; a equipe pode ajustar o orçamento concreto. Não abrir nova rodada de perguntas sobre esse preço isolado. Relacionado a RN-007/RN-011 e P-024/P-025/P-029.

Em resposta posterior, Tati confirmou que **o mesmo raciocínio vale para Wave sem inversão em outras medidas**: escolher partes de 2,90 m para franzir, usar **0,60 m de acabamento em cada parte**, calcular `(altura + 0,60 m) × partes × preço por metro` e somar trilho e instalação. Ela ressaltou que, diferentemente do ilhós no varão, a Wave não deve ficar apenas com o dobro da largura do trilho quando isso não dá tecido suficiente; em 2,00 m, usam-se os 5,80 m das duas partes. O esclarecimento seguinte chamou **2,10 m por metro de trilho** de tecido “em dobro” e **2,60 m** de opção mais cheia; isso não muda as duas partes deste caso. Não atribuir ainda número esperado de partes a outras larguras nem uma escolha automática entre os níveis de franzimento; ver P-024.

## CT-024 — Tabela manuscrita de trilhos e varão suíço

**Status: VALIDADO nos preços listados; uso do varão suíço em uma modalidade ainda pendente.** Origem: [fotografia enviada pela Tati em 2026-12-16](tabela-trilhos-tati-2026-12-16.png) e confirmações textuais do preço do trilho de teto de 2,00 m e do varão suíço de 3,50 m. A tabela completa está em RN-014: teto branco de 2,00/2,50/3,00/3,50/4,00/6,00 m custa R$ 30/38/45/53/60/90; parede branca com suportes nos mesmos comprimentos custa R$ 80/90/110/130/160/210; varão suíço prata de parede custa R$ 195/245/270/**330**/450/500. Os **R$ 80,00 do trilho de parede de 2,00 m** são preço da ferragem, diferentes dos **R$ 80,00 de instalação** do CT-021. Para 7,00 m, Tati exemplificou duas barras de 3,50 m; o preço final do conjunto ainda está pendente. Não usar a tabela de varão suíço para substituir o kit cromado de 28 mm.

## CT-025 — Escolha da barra para comprimento intermediário

**Status: VALIDADO para seleção do tamanho comercial.** Origem: resposta da Tati encaminhada pelo usuário em 2026-12-16: “Isso mesmo sempre arredonda pra cima”, referindo-se a uma medida intermediária de **2,80 m** e à linha de **3,00 m** da tabela. Para o **trilho suíço simples de teto**, selecionar a barra comercial de **3,00 m por R$ 45,00**. O arredondamento escolhe a linha da ferragem; o tecido continua usando a largura solicitada de 2,80 m. Não usar este exemplo para arredondar altura, metragem de tecido ou instalação. Relacionado a RN-012/RN-014 e P-025.

## CT-026 — Duas ferragens de parede com inversão, 2,00 × 2,60 m

**Status: VALIDADO para as opções e os preços de ferragem; consumo específico descrito de forma aproximada na nova fala.** Origem: áudio da Tati transcrito pelo usuário em 2026-12-17. Para cortina Wave com **2,00 m de comprimento e altura até 2,60 m**, Tati disse que a inversão e os 0,40 m de margem seguem o mesmo raciocínio do trilho de teto. A pessoa pode escolher **trilho suíço simples de parede com suportes, R$ 80,00 em 2,00 m**, ou **varão suíço prata de parede, R$ 195,00 em 2,00 m**. As opções diferem em aparência e resistência; o preço da instalação é item separado. Na explicação, Tati chamou a menor largura de tecido de “4 metros, o dobro”, enquanto CT-021 usa explicitamente **2,10 × 2,00 = 4,20 m antes da margem**. Como ela disse que o método é o mesmo, este caso não substitui o fator 2,10 nem afirma um total novo. Relacionado a RN-011/RN-014/RN-015, P-024 e P-028.

## CT-027 — Trilho simples de parede sem inversão, 2,00 × 4,00 m

**Status: VALIDADO para consumo e preço da ferragem; total não afirmado nesta fala.** Tati repetiu que o mesmo exemplo sem inversão usa **9,20 m faturáveis de tecido** e acrescenta o preço do **trilho simples de parede de 2,00 m, R$ 80,00**, mais instalação conforme o caso. Para a combinação de linho + microfibra Wave a R$ 130,00/m do CT-023, a cortina permanece em **R$ 1.196,00**. Não reutilizar automaticamente os R$ 100,00 de instalação citados no exemplo anterior de trilho de teto nem tratar o R$ 80,00 da ferragem como mão de obra. Relacionado a RN-011/RN-014/RN-015 e P-029.

## CT-028 — Disponibilidade do trilho de parede em cortina alta ou pesada

**Status: PARCIALMENTE VALIDADO para sugerir contato com a loja; gatilho automático pendente.** Para cortina de parede alta, especialmente com **blackout** ou muito tecido franzido, Tati considera o **varão suíço** mais resistente. Ela inicialmente cogitou ocultar o **trilho simples de parede** acima de aproximadamente **4,00 a 4,50 m**, mas relatou depois uma instalação bem-sucedida a cerca de **4,30 m** com cortina leve, fina e sem forro, reforçada por Renato com mais suportes. Assim, uma cortina de 4,30 m **não deve ser rejeitada só pela altura**; a resposta apropriada é sugerir contato com a loja para avaliar tecido, fixação e suportes. Não calcular quantidade de suportes nem garantir viabilidade sem avaliação; o limiar exato do aviso continua em P-030. Relacionado a RN-015 e P-030.

## CT-029 — Trilho duplo com inversão, 2,00 m de largura e até 2,60 m de altura

**Status: VALIDADO para o fator preferido e o consumo com inversão; totais corrigidos DERIVADOS.** Tati montou **2,00 × 2,60 m**, com **blackout 70% reto e separado atrás** e **linho franzido na frente**. Blackout pronto com **2,20 m** para evitar frestas; consumo **2,20 + 0,40 = 2,60 m**, a **R$ 90,00/m**, totalizando **R$ 234,00**. Na primeira conta, usou **4,00 + 0,40 = 4,40 m de linho** a R$ 85,00/m (**R$ 374,00**), materiais de **R$ 608,00**. Depois corrigiu a referência preferida para **2,00 × 2,10 + 0,40 = 4,60 m de linho**, que a R$ 85,00/m dá **R$ 391,00** e materiais de **R$ 625,00**. Disse que os 4,00 m também funcionariam, mas que prefere 2,10 por metro de trilho. A descrição da cortina acabada com cerca de 2,10–2,20 m não cria margem adicional nesta conta. A escrita “0,40cm” na mensagem inicial é tratada como **0,40 m = 40 cm**. A alternativa de linho com microfibra continua sem composição completa. Relacionado a RN-016, P-031 e DEC-060 a DEC-064.

| Ferragem dupla de 2,00 m | Total inicial com 4,40 m de linho, afirmado pela Tati | Total com 4,60 m de linho, derivado |
|---|---:|---:|
| Trilho suíço espaçado de teto, R$ 70,00 | R$ 758,00 | R$ 775,00 |
| Trilho suíço espaçado de parede com suportes, R$ 95,00 | R$ 783,00 | R$ 800,00 |
| Varão suíço duplo, R$ 290,00 | R$ 978,00 | R$ 995,00 |

Os **R$ 80,00 de instalação** são o valor residual dos três totais iniciais, não preço de instalação declarado em separado nesta mensagem. A coluna corrigida mantém esse valor apenas para comparar os métodos; **Tati não afirmou os novos totais**. Não estender o preço de instalação a outras dimensões ou condições do local. A conta do duplo sem inversão ainda será explicada.

## CT-030 — Tabela de ferragens duplas

**Status: VALIDADO para as linhas recebidas em foto; aplicação intermediária pendente.** A [imagem da Tati](tabela-trilhos-duplos-tati-2026-12-18.png) lista três ferragens duplas em **2,00, 2,50, 3,00, 3,50, 4,00 e 6,00 m**, transcritas em RN-017. No comprimento de **2,00 m**, selecionar **R$ 70,00 no teto, R$ 95,00 na parede com suportes ou R$ 290,00 no varão suíço duplo**; esses valores reproduzem CT-029. Para **6,00 m de varão suíço duplo**, usar **R$ 750,00**, leitura confirmada diretamente pelo usuário. Não inferir preço de tamanho intermediário ou acima de 6,00 m antes de validar o critério em P-032. Relacionado a RN-017, P-032 e DEC-062.

## CT-031 — Trilho duplo de teto sem inversão, 2,00 × 4,00 m

**Status: VALIDADO no exemplo para consumo, preços de material e total; instalação DEDUZIDA.** Origem: mensagem da Tati encaminhada pelo usuário em 2026-12-18. A montagem usa **blackout reto atrás** e **linho franzido na frente**. A associação ao **blackout 70%** vem do exemplo anterior com o mesmo preço de R$ 90,00/m; a porcentagem não foi repetida nesta mensagem. O blackout precisa ficar pronto com **2,20 m de largura**, mas o tecido vem em **uma peça de 2,90 m de largura**: os 0,70 m restantes são descartados, e a cobrança considera o comprimento inteiro da peça. Consumo: **4,00 + 0,60 = 4,60 m lineares × R$ 90,00/m = R$ 414,00**. Não cobrar somente 2,20/2,90 do comprimento nem aplicar a perda a outros tecidos sem regra.

O linho da frente usa **duas partes de 2,90 m**, com **5,80 m de largura disponível para franzir**. Cada parte consome **4,00 + 0,60 = 4,60 m** de comprimento; **4,60 × 2 = 9,20 m lineares × R$ 85,00/m = R$ 782,00**. Materiais somam **R$ 1.196,00**. O trilho suíço duplo espaçado de teto de 2,00 m custa **R$ 70,00** conforme RN-017. O **total de R$ 1.366,00 informado pela Tati** implica **R$ 100,00 de instalação por diferença**, sem tornar esse valor regra geral: R$ 414,00 + R$ 782,00 + R$ 70,00 + R$ 100,00 = **R$ 1.366,00**. A escrita “0,60cm” na mensagem representa **0,60 m = 60 cm**, pois ela calculou 4,60 m. Relacionado a RN-017/RN-018, P-031 e DEC-065.

## CT-032 — Trilho duplo sem inversão, 3,00 × 5,00 m

**Status: VALIDADO para partes e consumo no exemplo; preços e total não afirmados.** Origem: áudio da Tati transcrito pelo usuário em 2026-12-18. O **blackout reto atrás** precisa cobrir os 3,00 m com folga; uma peça de **2,90 m de largura** não basta. Orçar **duas peças inteiras**, mesmo com sobra grande ou eventual ajuste da confecção: **(5,00 + 0,60) × 2 = 11,20 m lineares faturáveis**. A largura pronta exata do blackout e o aproveitamento da sobra não foram informados. O **linho franzido da frente**, para este pé direito alto, usa **três peças de 2,90 m**, largura disponível de **8,70 m** e consumo **(5,00 + 0,60) × 3 = 16,80 m lineares**. Não transferir automaticamente a escolha de três peças para toda cortina de 3,00 m.

Para montagem **na parede**, Tati sugeriu **varão suíço duplo**; a linha de **3,00 m custa R$ 410,00** na RN-017. A instalação é estimada conforme a tabela e o local, sem preço afirmado neste áudio. Se forem mantidos **R$ 90,00/m de blackout** e **R$ 85,00/m de linho** dos exemplos anteriores, os materiais seriam **R$ 1.008,00 + R$ 1.428,00 = R$ 2.436,00 por derivação**; com a ferragem de parede, **R$ 2.846,00 antes da instalação**. Não apresentar esse subtotal como orçamento final validado. Relacionado a RN-019, P-031/P-032 e DEC-066.

## CT-033 — Trilho duplo com microfibra separada atrás

**Status: VALIDADO para o franzido leve atrás, o dobro exato, o exemplo de partes sem inversão e o preço por metro; margem com inversão e total PENDENTES.** Tati descreveu a opção menos frequente de **voil liso ou linho na frente com microfibra separada atrás**. A microfibra de trás precisa de **franzido leve em pequenas pregas**, calculado pelo **dobro exato da largura (×2)**. Ela pode usar deslizante Wave, mas **não forma a onda Wave e não usa o fator 2,10** dessa prega. Não usar o método do blackout reto de CT-031/CT-032 para essa camada. A frente pode ser em dobro ou mais cheia e, no exemplo com linho, continua Wave. A tabela posterior RN-021 confirma **R$ 45,00/m para microfibra no sistema de trilho**.

**Sem inversão:** as partes de microfibra têm **2,90 m de largura cada**. Uma, duas ou três partes oferecem **2,90/5,80/8,70 m** de largura disponível; cada parte consome **altura + 0,60 m**, portanto o consumo linear total é **`(altura + 0,60 m) × partes`**. A escolha das partes em outras larguras continua dependente da medida e do franzimento; não afirmar um orçamento completo sem a frente escolhida.

**Exemplo 2,20 × 3,00 m sem inversão, confirmado nas partes:** o dobro exato da largura seria **4,40 m**. Tati escolheu **duas partes de 2,90 m = 5,80 m de largura de microfibra**, aproveitadas no franzido atrás, sem descartar a diferença como se fosse blackout reto. Pela margem já confirmada de 0,60 m por parte, o consumo linear **derivado** é **`(3,00 + 0,60) × 2 = 7,20 m`**; com R$ 45,00/m da RN-021, o subtotal **derivado** da microfibra é **R$ 324,00**. Ela não afirmou esse subtotal, e não há total sem a frente, a ferragem e a instalação.

**Com inversão:** a microfibra de trás segue **×2, não ×2,10**, para o franzido leve, e o linho da frente usa **Wave**. Tati não explicitou se os **0,40 m de margem** entram na microfibra com inversão; não fechar seu consumo por analogia. Relacionado a RN-020/RN-021, P-031 e DEC-067/DEC-070.

## CT-034 — Seleção do preço por metro conforme a montagem

**Status: VALIDADO para os preços da foto e confirmação posterior da linha rasurada.** Origem: [tabela de tecidos enviada pela Tati em 2026-12-18](tabela-tecidos-tati-2026-12-18.png) e explicação de que a coluna esquerda vale para varão de ilhós e a direita para trilho/varão suíço. Para **linho com microfibra**, selecionar **R$ 125,00/m no ilhós** e **R$ 130,00/m no trilho**. Para **blackout 70%**, selecionar **R$ 85,00/m no ilhós** e **R$ 90,00/m no trilho**. Para **linho com blackout 100%**, selecionar **R$ 200,00/m no ilhós** e **R$ 210,00/m no trilho**; a diferença não é sempre R$ 5,00/m. O preço do tecido não inclui a ferragem nem a instalação. Tati confirmou verbalmente **R$ 115,00/m para blackout 100% isolado no ilhós** e **R$ 120,00/m no trilho**. Os exemplos anteriores de “linho” a R$ 85,00/m continuam com o nome genérico até Tati confirmar se é a linha Linho Flame. Relacionado a RN-005/RN-021, P-027/P-033 e DEC-069/DEC-071.

## CT-035 — Cadastrar tecido novo e reajustar preço pela loja

**Status: VALIDADO como necessidade de operação; comportamento existente verificado para varão simples, trilhos PENDENTES.** Origem: áudio da Tati transcrito pelo usuário em 2026-12-18 após a conferência do PDF. Uma administradora entra em **Configurações comerciais → Tecidos**, cadastra um tecido novo e o ativa; depois o associa a um perfil em **Preços de tecido e forro**, com preço por metro. Ao alterar esse preço no painel, os próximos cálculos da modalidade de **varão simples já implementada** usam a configuração atual, se as demais regras necessárias estiverem válidas. É possível desativar o tecido sem apagar seu cadastro. O painel não pede quantidade em estoque nem registra entradas ou saídas. O teste de cadastro e atualização existente em `tests/Feature/AdminCommercialSettingsTest.php` cobre o fluxo básico de tecidos e materiais; a extensão aos trilhos deve ser verificada quando sua modalidade for desenvolvida. Não adicionar automaticamente os tecidos de baixo estoque que Tati prefere avaliar no ano seguinte. Relacionado a RN-022, P-008/P-034 e DEC-074.

## Próximos casos a obter

Quando P-001 a P-009 e P-014 a P-021 forem respondidos, registrar exemplos da Tati para: partes e opções de franzimento nas demais larguras intermediárias; composição de varões em outras larguras acima de 4,00 m; transição de altura imediatamente acima de 2,60 m; limites aceitos; arredondamento de centavos; instalação entre os pontos da tabela; visita técnica. Não atribuir resultados esperados antes da validação comercial.
