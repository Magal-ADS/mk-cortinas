# Casos comerciais para validação futura

Atualizado em: 2026-12-11

Origem: exemplos da Tati consolidados pelo usuário em 2026-12-11. Os cálculos abaixo são **referências documentais**, não testes automatizados nem indicação de que o código atual os atende. Medidas em metros, consumo em metros lineares e valores em reais. Regras: [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md).

| Caso | Situação do resultado | Valor |
|---|---|---:|
| CT-001 | **VALIDADO**: total final | **R$ 710,00** |
| CT-002 | **VALIDADO**: total final | **R$ 1.070,00** |
| CT-003 | **VALIDADO**: consumo e cortina; total final HIPÓTESE | R$ 450,00 de cortina; R$ 620,00 hipotéticos no total |
| CT-004 | **PARCIALMENTE VALIDADO**: consumo e subtotal sem instalação | R$ 912,50 de subtotal; total final pendente |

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

## Próximos casos a obter

Quando P-001 a P-009 forem respondidos, registrar exemplos da Tati para: pouco franzida com inversão; medidas intermediárias de varão; larguras acima de 4,00 m; transição de altura imediatamente acima de 2,60 m; limites aceitos; arredondamento de centavos; instalação por outras larguras e alturas; visita técnica. Não atribuir resultados esperados antes da validação comercial.
