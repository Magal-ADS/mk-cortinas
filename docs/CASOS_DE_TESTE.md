# Casos comerciais para validação futura

Atualizado em: 2026-12-11

Origem: exemplos da Tati consolidados pelo usuário, tabela de instalação e três respostas posteriores encaminhadas em 2026-12-11. Os cálculos abaixo são **referências documentais**, não testes automatizados nem indicação de que o código atual os atende. Medidas em metros, consumo em metros lineares e valores em reais. Regras: [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md).

| Caso | Situação do resultado | Valor |
|---|---|---:|
| CT-001 | **VALIDADO**: total final | **R$ 710,00** |
| CT-002 | **VALIDADO**: total final | **R$ 1.070,00** |
| CT-003 | **VALIDADO**: consumo e cortina; total final HIPÓTESE | R$ 450,00 de cortina; R$ 620,00 hipotéticos no total |
| CT-004 | **PARCIALMENTE VALIDADO**: consumo e subtotal sem instalação | R$ 912,50 de subtotal; total final pendente |
| CT-005 | **PARCIALMENTE VALIDADO**: referências de instalação recebidas | Valores da RN-007; limites de faixa e conflito em 3,00 × 3,00 m pendentes |
| CT-006 | **VALIDADO para seleção de varão**: 2,80 m usa tamanho 3,00 m | R$ 100,00 na tabela cromada 28 mm |
| CT-007 | **VALIDADO para seleção de varão**: 3,50 m usa tamanho 4,00 m | R$ 150,00 na tabela cromada 28 mm; seleção física em revisão |
| CT-008 | **VALIDADO para o exemplo de varão**: 5,00 m usa duas barras de 2,50 m | R$ 180,00 na tabela cromada 28 mm |
| CT-009 | **PARCIALMENTE VALIDADO**: tabela corrigida de partes e opção ×3 | Consumo calculável onde a quantidade de partes estiver definida |
| CT-010 | **VALIDADO para consumo**: 2,00 × 2,60 m com inversão ×3 | (2,00 × 3) + 0,40 = 6,40 m; preço depende da combinação selecionada |
| CT-011 | **VALIDADO para seleção e consumo**: 2,80 m usa largura original no tecido | Varão comercial 3,00 m; com inversão ×2: 6,00 m de consumo |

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

**Status: VALIDADO integralmente para este exemplo.** Relacionado a RN-002, RN-003, RN-005, RN-006, RN-007 e RN-008.

| Entrada | Valor |
|---|---:|
| Largura do varão | 2,00 m |
| Altura final | 3,00 m |
| Partes | 2 |
| Largura útil padronizada por parte | 2,90 m |
| Margem por parte | 0,60 m |
| Tecido + forro | R$ 125,00 por metro linear combinado |
| Varão | R$ 80,00 |
| Instalação | R$ 90,00 |

```text
Largura disponível para franzimento = 2 × 2,90 m = 5,80 m
Altura de corte = 3,00 m + 0,60 m = 3,60 m
Consumo = 3,60 m × 2 partes = 7,20 m
Cortina = 7,20 m × R$ 125,00/m = R$ 900,00
Total = R$ 900,00 + R$ 80,00 + R$ 90,00 = R$ 1.070,00
```

**Resultado esperado final: R$ 1.070,00.** Os 5,80 m representam largura disponível para franzimento; **7,20 m** são o consumo faturável de tecido.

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

**Valor confirmado da cortina: R$ 450,00.** Se, **somente como hipótese**, varão e instalação mantiverem os valores do CT-002, o total seria R$ 450,00 + R$ 80,00 + R$ 90,00 = **R$ 620,00**. Tati ainda precisa confirmar se o franzimento influencia a instalação; **R$ 620,00 não é resultado final validado**.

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

| Largura informada | Altura informada | Valor informado | Observação |
|---|---|---:|---|
| 2,00 m | 2,90 m | R$ 80,00 | Ponto informado. |
| 2,00 m | 3,20 m | R$ 90,00 | Ponto informado. |
| 2,00 m | 3,50 m até 4,50 m | R$ 100,00 | Limites e intervalos internos a confirmar. |
| 3,00 m | 2,90 m | R$ 100,00 | Ponto informado. |
| 3,00 m | 3,00 m até 4,00 m | R$ 150,00 | **EM REVISÃO** no ponto 3,00 × 3,00 m: fala anterior citava R$ 100,00. |
| 3,50 m | 3,00 m | R$ 150,00 | Ponto informado. |
| 3,50 m | 4,50 m | R$ 180,00 | Ponto informado. |
| 3,50 m | 6,00 m | R$ 250,00 | Ponto informado. |
| 4,00 m | 3,00 m | R$ 180,00 | Ponto informado. |
| 4,00 m | 5,00 m | R$ 200,00 | Ponto informado. |
| 4,00 m | 6,00 m | R$ 300,00 | Ponto informado. |
| De 5 a 6 m | Até 3,50 m | R$ 350,00 | Largura e altura mínima/limites a confirmar. |
| “acima de 5 e 6m larg” | “acima 4m” | R$ 450,00 | Transcrição ambígua; não há condição operacional definida. |

**Regressão obrigatória:** CT-001 (2,00 × 2,60 m → instalação de R$ 80,00; total de **R$ 710,00**) e CT-002 (2,00 × 3,00 m → instalação de R$ 90,00; total de **R$ 1.070,00**) permanecem validados e não são substituídos pela nova tabela. CT-003 continua com total hipotético e CT-004 continua sem valor final de instalação. Não gerar resultado para 2,00 × 3,10 m, 3,25 × 3,00 m ou outras lacunas por arredondamento automático.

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
| Largura exatamente 2,00 m | 1 ou 2 partes | CT-002/CT-003 permanecem validados. |
| Largura 2,80 m, sem inversão | 2 partes usuais ou 3 para mais franzimento | Altura e preço precisam ser informados para calcular um total. |
| Com inversão e franzimento ×3 | Multiplicador 3 e margem 0,40 m | O consumo é calculável; nome comercial ainda pendente. |

Os valores anteriores de 10,80 m e 13,60 m foram **SUBSTITUÍDOS** após a Tati confirmar erro de multiplicação. Relacionado a RN-001 a RN-004 e P-017 a P-019.

## CT-010 — Limite de altura com franzimento extra

**Status: VALIDADO para o consumo; preço final depende dos itens configurados.** Largura original **2,00 m**, altura **2,60 m**, multiplicador **3**, margem **0,40 m**. Com inversão: `(2,00 × 3) + 0,40 = 6,40 m`. A altura exata de 2,60 m continua no método com inversão. Não atribuir automaticamente o preço final de CT-001 a esta opção.

## CT-011 — Medida original preservada ao precificar varão

**Status: VALIDADO para consumo e seleção do varão.** Largura solicitada **2,80 m**, altura até **2,60 m**, multiplicador padrão **2** e margem **0,40 m**. Consumo de tecido: `(2,80 × 2) + 0,40 = 6,00 m`. Varão comercial: **3,00 m**, com preço de **R$ 100,00** na tabela cromada de 28 mm. Não substituir 2,80 por 3,00 no consumo.

## Próximos casos a obter

Quando P-001 a P-009 e P-014 a P-020 forem respondidos, registrar exemplos da Tati para: partes e opções de franzimento nas demais larguras intermediárias; composição de varões em outras larguras acima de 4,00 m; transição de altura imediatamente acima de 2,60 m; limites aceitos; arredondamento de centavos; instalação entre os pontos da tabela; visita técnica. Não atribuir resultados esperados antes da validação comercial.
