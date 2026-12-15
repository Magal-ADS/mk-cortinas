# Casos comerciais para validação futura

Atualizado em: 2026-12-15

Origem: exemplos da Tati consolidados pelo usuário, tabela de instalação e respostas encaminhadas em 2026-12-11 e 2026-12-14. Os cálculos abaixo são **referências documentais**; CT-001 e o total atualizado de CT-002 também têm regressões automatizadas no motor real. Medidas em metros, consumo em metros lineares e valores em reais. Regras: [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md).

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

## Próximos casos a obter

Quando P-001 a P-009 e P-014 a P-021 forem respondidos, registrar exemplos da Tati para: partes e opções de franzimento nas demais larguras intermediárias; composição de varões em outras larguras acima de 4,00 m; transição de altura imediatamente acima de 2,60 m; limites aceitos; arredondamento de centavos; instalação entre os pontos da tabela; visita técnica. Não atribuir resultados esperados antes da validação comercial.
