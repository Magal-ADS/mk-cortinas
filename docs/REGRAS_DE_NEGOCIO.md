# Regras de negócio e precificação

Atualizado em: 2026-12-11

Fonte desta versão: consolidação enviada pelo usuário em 2026-12-11, atribuindo validações e tabelas comerciais à Tati, responsável pelos orçamentos. Os áudios, mensagens e imagens originais não acompanharam esta consolidação; anexá-los e referenciá-los nas próximas atualizações quando forem fornecidos.

**Este é o documento principal para regras comerciais.** Não utilizar os preços do produto demonstrativo, as fórmulas de exemplo do código atual ou itens com status pendente como política definitiva da loja. Consulte [PENDENCIAS.md](PENDENCIAS.md), [CASOS_DE_TESTE.md](CASOS_DE_TESTE.md) e [HISTORICO_DE_DECISOES.md](HISTORICO_DE_DECISOES.md).

## Status e convenções

- **VALIDADO:** confirmado para o contexto indicado; não significa que a regra foi generalizada para outras modalidades ou medidas.
- **PARCIALMENTE VALIDADO:** há partes confirmadas e partes em aberto, detalhadas na própria regra.
- **PENDENTE:** falta informação ou confirmação comercial.
- **HIPÓTESE:** proposta de análise, sem autorização para uso como regra.
- **EM REVISÃO:** informação existente sob nova análise ou em conflito.
- **SUBSTITUÍDO:** regra anterior preservada no histórico, sem vigência comercial.

Medidas de cálculo são expressas em **metros**: 40 cm = 0,40 m; 60 cm = 0,60 m. Nos exemplos, `largura_varao` é a largura do varão e `altura_cortina` é a altura final desejada. `consumo_tecido` é a metragem **linear** comprada para confeccionar a cortina. `largura_disponivel_franzimento` é outra grandeza e não deve ser faturada como consumo de tecido. Usar representação decimal adequada para metragens e dinheiro; não depender de aritmética financeira de ponto flutuante.

## Modalidade em levantamento

**Identificador:** `ILHOS_TRADICIONAL_VARAO_SIMPLES`

**Descrição:** cortina de ilhós tradicional em um único varão.

**Roteamento por altura:** até **2,60 m**, inclusive, aplica-se RN-001; acima de **2,60 m**, aplica-se RN-002 e a quantidade de partes da RN-003. Não transferir essas fórmulas para varão duplo ou outros modelos sem validação.

### RN-001 — Cálculo com inversão do tecido

**Status: VALIDADO para o cálculo padrão apresentado.**

**Origem:** cálculo e parâmetros atribuídos à Tati na consolidação de 2026-12-11.

**Aplica-se:** altura final menor ou igual a 2,60 m, nesta modalidade.

A peça, originalmente com aproximadamente 3 m de largura, é invertida: essa largura passa a servir como altura e permite consumo horizontal contínuo. Parâmetros confirmados para o padrão: multiplicador de franzimento **2** e margem fixa **0,40 m**.

```text
consumo_tecido = (largura_varao × multiplicador) + margem
consumo_padrao = (largura_varao × 2) + 0,40 m
valor_cortina = consumo_tecido × preco_metro
```

O multiplicador para outros níveis de franzimento não está validado. A associação definitiva do multiplicador 2 ao rótulo comercial “bem franzida” também deve ser confirmada; não generalizar a fórmula padrão para “pouco franzida”. **Caso validado:** CT-001.

### RN-002 — Cálculo sem inversão do tecido

**Status: PARCIALMENTE VALIDADO** — fórmulas e parâmetros abaixo confirmados; seleção da quantidade de partes depende de RN-003.

**Origem:** explicação e padronização atribuídas à Tati na consolidação de 2026-12-11.

**Aplica-se:** altura final superior a 2,60 m, nesta modalidade.

O tecido é cortado em partes verticais. A largura útil **padronizada** para franzimento é **2,90 m por parte**, mesmo quando o tecido oferecer largura maior. A margem de corte é **0,60 m por parte**, incluindo acabamentos como uma barra larga de até 20 cm no exemplo relatado.

```text
altura_corte = altura_cortina + 0,60 m
largura_disponivel_franzimento = quantidade_partes × 2,90 m
consumo_tecido = altura_corte × quantidade_partes
valor_cortina = consumo_tecido × preco_metro
```

| Partes | Largura disponível para franzimento |
|---:|---:|
| 1 | 2,90 m |
| 2 | 5,80 m |
| 3 | 8,70 m |
| 4 | 11,60 m |
| 5 | 14,50 m |
| 6 | 17,40 m |
| 7 | 20,30 m |
| 8 | 23,20 m |

Emendar as partes ou mantê-las separadas é decisão de produção posterior e não altera estas fórmulas de consumo. **Casos:** CT-002, CT-003 e CT-004.

### RN-003 — Determinação da quantidade de partes

**Status: PARCIALMENTE VALIDADO.**

**Origem:** exemplos e correção atribuídos à Tati na consolidação de 2026-12-11.

A quantidade depende da largura do varão e do nível de franzimento. **Não** usar como regra definitiva `ceil((largura_varao × 2) / 2,90)`: para varão de 3,00 m ela produziria 3 partes, enquanto Tati confirmou **2 partes** suficientes no exemplo bem franzido. Uma tabela configurável por faixas de largura e nível de franzimento é **sugestão técnica**, ainda não uma tabela comercial aprovada.

| Largura do varão | Pouco franzida | Bem franzida |
|---:|---:|---:|
| 1,50 m | Pendente | Pendente |
| 1,75 m | Pendente | Pendente |
| 2,00 m | **1 parte** | **2 partes** |
| 2,25 m | Pendente | Pendente |
| 2,50 m | Pendente | **2 partes** |
| 3,00 m | Pendente | **2 partes** |
| 3,50 m | Pendente | Pendente |
| 4,00 m | Pendente | Pendente |
| 5,00 m | Pendente | Pendente |
| 6,00 m | Pendente | Pendente |

Não interpolar, arredondar ou extrapolar entradas pendentes. Falta a tabela definitiva da Tati, inclusive o comportamento entre as larguras listadas.

### RN-004 — Níveis de franzimento

**Status: PARCIALMENTE VALIDADO.**

**Origem:** preferência comercial atribuída à Tati na consolidação de 2026-12-11.

O cliente poderá escolher **pouco franzida** ou **bem franzida**. Bem franzida é a apresentação comercial padrão, por priorizar mais tecido e acabamento encorpado. Imagens ilustrativas podem explicar as opções. A escolha pode afetar consumo, multiplicador com inversão, quantidade de partes sem inversão e preço final. Multiplicadores e faixas completas estão pendentes; a seleção não pode usar valores inventados.

### RN-005 — Preço combinado de tecido e forro

**Status: VALIDADO para a modalidade exemplificada.**

**Origem:** combinação comercial atribuída à Tati na consolidação de 2026-12-11.

No varão simples, tecido e forro **podem** ter um preço **combinado por metro linear de consumo**. Exemplo cadastrado pela loja: linho + forro de microfibra = **R$ 125,00/m**, incluindo os dois materiais. O número é exemplo de uma combinação, não constante global ou preço de todo linho.

Para varão duplo, tecido e forro deverão ser calculados separadamente; faltam as fórmulas e tabelas dessa modalidade.

### RN-006 — Preço dos varões

**Status: PARCIALMENTE VALIDADO.**

**Origem:** tabela comercial do kit varão cromado de 28 mm transmitida pelo usuário na consolidação de 2026-12-11; imagem original ainda não anexada neste repositório.

O preço depende de metragem, modelo e características. A Tati informou que a loja costuma orçar pelo varão adequado mais caro como referência, podendo oferecer desconto se o cliente escolher opção mais econômica. A confirmação de que **esta tabela** é a referência mais cara para todas as metragens ainda está pendente. Todos os valores deverão ser administráveis.

| Metragem | Kit varão cromado 28 mm |
|---:|---:|
| 1,50 m | R$ 60,00 |
| 1,75 m | R$ 70,00 |
| 2,00 m | R$ 80,00 |
| 2,25 m | R$ 90,00 |
| 2,50 m | R$ 90,00 |
| 3,00 m | R$ 100,00 |
| 3,50 m | R$ 150,00 |
| 4,00 m | R$ 150,00 |

Medidas intermediárias (inclusive 2,80 m), medidas acima de 4,00 m, outros tipos e varões duplos ainda não possuem regra validada. Não supor arredondamento para a próxima metragem.

### RN-007 — Preço da instalação

**Status: PARCIALMENTE VALIDADO.**

**Origem:** dois orçamentos completos e observações verbais atribuídos à Tati na consolidação de 2026-12-11.

A instalação varia com a **largura do varão/cortina** e a **altura da cortina**. Valores confirmados nos exemplos:

| Largura | Altura | Instalação |
|---:|---:|---:|
| 2,00 m | 2,60 m | R$ 80,00 |
| 2,00 m | 3,00 m | R$ 90,00 |

Tati mencionou verbalmente R$ 100,00 para varão de 3,00 m (aparentemente até 3,00 m de altura), acréscimos de R$ 10,00 conforme aumentem as dimensões e alturas de 3,10 m e 3,20 m como exemplos. Essas falas **não** compõem uma fórmula completa. Aguardar a tabela específica de instalação prometida pela Tati antes de automatizar a regra definitiva. **Casos confirmados:** CT-001 e CT-002.

### RN-008 — Composição do total

**Status: VALIDADO para os exemplos apresentados.**

**Origem:** orçamentos atribuídos à Tati na consolidação de 2026-12-11.

```text
valor_total = valor_cortina + valor_varao + valor_instalacao + outros_servicos_aplicaveis
```

A visita técnica pode ter valor configurável ou não gerar cobrança, conforme decisão administrativa futura. Sua aplicabilidade e política ainda não estão validadas. **Casos finais validados:** CT-001 e CT-002.

### RN-009 — Visibilidade dos valores

**Status: VALIDADO.**

**Origem:** orientação comercial atribuída à Tati na consolidação de 2026-12-11.

**Visão administrativa:** apresentar consumo de tecido, quantidade de partes, multiplicadores, preço do tecido/forro, preço do varão, preço da instalação, outros serviços e total.

**Visão pública:** a instalação integra o total, mas seu **valor monetário individual não é exibido**. Comunicar **“Instalação inclusa”**; evitar chamá-la de gratuita, pois o custo está incorporado. Os detalhes internos não podem ser enviados na API pública, HTML, atributos, scripts ou outros mecanismos acessíveis ao cliente. A forma de mostrar os demais componentes ainda será refinada.

Exemplo de comunicação pública, sem abertura dos custos internos:

```text
Cortina sob medida
Tecido de linho
Forro de microfibra
Varão incluso
Instalação inclusa
Valor total: R$ 710,00
```

Esta regra substitui **somente a proposta anterior de expor a instalação como linha monetária ao cliente** em `ESCOPO.md` e no simulador demonstrativo. A composição interna detalhada permanece. A implementação atual ainda diverge; consulte [PENDENCIAS.md](PENDENCIAS.md) e o [histórico](HISTORICO_DE_DECISOES.md). Nenhuma alteração funcional foi feita nesta etapa.
