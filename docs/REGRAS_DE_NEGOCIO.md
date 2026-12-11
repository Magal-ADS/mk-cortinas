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

**Status: VALIDADO para o padrão ×2; PARCIALMENTE VALIDADO para o franzimento ×3, cuja margem ainda não foi confirmada.**

**Origem:** cálculo e parâmetros atribuídos à Tati na consolidação de 2026-12-11; resposta original posterior: “QUALQUER TAMANHO DE VARÃO SÓ MULTIPLICAR POR 2, NÃO TEM SEGREDO. Se o cliente quiser mais franzido multiplica por 3, mas geralmente a maioria só sai o dobro.”

**Aplica-se:** altura final menor ou igual a 2,60 m, nesta modalidade.

A peça, originalmente com aproximadamente 3 m de largura, é invertida: essa largura passa a servir como altura e permite consumo horizontal contínuo. Para o franzimento usual, a Tati confirmou multiplicador **2** para qualquer largura de varão, dentro das medidas aceitas para esta modalidade. A margem fixa de **0,40 m** está validada para esse cálculo padrão. Se o cliente quiser mais franzimento, a Tati informou multiplicador **3**; ainda falta confirmar se os **0,40 m** permanecem iguais nessa opção.

```text
consumo_tecido = (largura_varao × multiplicador) + margem
consumo_padrao = (largura_varao × 2) + 0,40 m
valor_cortina = consumo_tecido × preco_metro
```

Para a opção extra, apenas `multiplicador = 3` está confirmado; `consumo_extra = (largura_varao × 3) + margem_extra`, com `margem_extra` **PENDENTE**. A resposta foi dada em termos amplos, mas aqui está registrada para a situação **com inversão**; não aplicá-la automaticamente ao cálculo por partes sem inversão. A associação com os rótulos anteriores “pouco franzida” e “bem franzida” continua **EM REVISÃO**. **Caso validado sem alteração:** CT-001.

### RN-002 — Cálculo sem inversão do tecido

**Status: PARCIALMENTE VALIDADO** — fórmulas e parâmetros abaixo confirmados; seleção da quantidade de partes depende de RN-003.

**Origem:** explicação e padronização atribuídas à Tati na consolidação de 2026-12-11; nova tabela de larguras enviada em resposta posterior.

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

A nova resposta cita **10,80 m** e **13,60 m** de largura disponível em algumas medidas. Esses valores não são múltiplos de 2,90 m: quatro partes padronizadas seriam **11,60 m** e cinco seriam **14,50 m**. A divergência fica **EM REVISÃO**. Não alterar a tabela de múltiplos acima, corrigir a resposta da Tati por conta própria ou converter 10,80 m/13,60 m em quantidade de partes antes do esclarecimento. A transcrição integral está na RN-003.

### RN-003 — Determinação da quantidade de partes

**Status: PARCIALMENTE VALIDADO.**

**Origem:** exemplos e correção atribuídos à Tati na consolidação de 2026-12-11; nova resposta original sobre larguras disponíveis reproduzida abaixo.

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

#### Nova tabela recebida — transcrição sem interpretação

> até 2m = 2,90m larg
>
> de 2m a 3m = 5,80m larg
>
> 3,50m = 5,80 e 8,70m larg
>
> 4,00m = 8,70 e 10,80m larg
>
> 5m = 10,80m larg
>
> 6m = 13,60m larg

Esses são valores de **largura disponível para franzimento informados pela Tati**, não valores de consumo linear de tecido nem uma tabela completa de partes. Não está indicado a qual nível de franzimento correspondem as alternativas de 3,50 m e 4,00 m; tampouco se as larguras com uma só metragem possuem outra opção. As expressões “até 2 m” e “de 2 m a 3 m” se sobrepõem em **exatamente 2,00 m**. O tratamento de 2,25 m, 3,25 m, 4,50 m e outras medidas intermediárias para **tecido/partes** não foi confirmado. A regra de tamanho comercial superior para **varões** (RN-006) não resolve automaticamente esta tabela de tecido.

Em **4,00 m e 5,00 m**, 10,80 m diverge do múltiplo padronizado de 2,90 m; em **6,00 m**, 13,60 m também diverge. Esses pontos estão **EM REVISÃO** e não devem gerar uma quantidade de partes por arredondamento. Os valores de 2,90 m, 5,80 m e 8,70 m podem ser relacionados aritmeticamente a 1, 2 e 3 partes, mas a correspondência comercial entre cada linha, o franzimento e o número de partes ainda precisa da confirmação da Tati. Os pontos anteriores usados em CT-002, CT-003 e CT-004 permanecem validados para seus exemplos específicos.

### RN-004 — Níveis de franzimento

**Status: PARCIALMENTE VALIDADO.**

**Origem:** preferência comercial atribuída à Tati na consolidação de 2026-12-11 e resposta posterior sobre multiplicadores ×2 e ×3.

A consolidação anterior previa **pouco franzida** e **bem franzida**, com “bem franzida” como padrão comercial. Na nova fala, Tati disse que a maioria usa multiplicador **2** e que o cliente pode pedir **mais franzimento com multiplicador 3**. O multiplicador ×2 é o padrão usual **VALIDADO** para o cálculo com inversão; ×3 foi informado para a opção extra. A relação desses números com os rótulos antigos fica **EM REVISÃO**: não renomear silenciosamente uma opção nem tratar “bem franzida” do CT-002 como ×3.

**“Franzimento tradicional” e “franzimento extra” são sugestões de nomenclatura**, ainda não aprovadas pela Tati. Imagens ilustrativas podem explicar as opções. A margem da opção ×3, a relação das larguras da nova tabela com cada nível e as regras de partes sem inversão continuam pendentes. A seleção poderá afetar consumo e valor final, mas não deve usar critérios inventados.

### RN-005 — Preço combinado de tecido e forro

**Status: VALIDADO para a modalidade exemplificada.**

**Origem:** combinação comercial atribuída à Tati na consolidação de 2026-12-11.

No varão simples, tecido e forro **podem** ter um preço **combinado por metro linear de consumo**. Exemplo cadastrado pela loja: linho + forro de microfibra = **R$ 125,00/m**, incluindo os dois materiais. O número é exemplo de uma combinação, não constante global ou preço de todo linho.

Para varão duplo, tecido e forro deverão ser calculados separadamente; faltam as fórmulas e tabelas dessa modalidade.

### RN-006 — Preço dos varões

**Status: PARCIALMENTE VALIDADO.**

**Origem:** tabela comercial do kit varão cromado de 28 mm transmitida pelo usuário na consolidação de 2026-12-11; resposta posterior da Tati sobre medidas intermediárias e duas barras. A imagem original da tabela ainda não foi anexada neste repositório.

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

Para **medidas intermediárias de varão**, a Tati confirmou usar o **próximo tamanho comercial maior**. Exemplos explícitos: largura solicitada de **2,80 m → varão de 3,00 m** (R$ 100,00 na tabela acima) e **3,50 m → varão de 4,00 m** (R$ 150,00). A tabela existente também lista 3,50 m a R$ 150,00; o preço coincide, mas a instrução de usar o tamanho 4,00 m deve ser esclarecida como critério de seleção física/comercial. Não aplicar esse arredondamento ao tecido, às partes ou à instalação.

Para **5,00 m**, Tati confirmou **duas barras de 2,50 m**. Pela tabela recebida, `2 × R$ 90,00 = R$ 180,00` para esse exemplo. A frase “a partir de 4 m vai dobrar o valor” foi preservada, mas ainda não determina se **exatamente 4,00 m** usa duas barras, como dividir outras larguras ou qual barra/preço usar em cada combinação. A largura usada para calcular o tecido — solicitada pelo cliente ou tamanho comercial escolhido — também está pendente. Continua pendente confirmar se a tabela cromada de 28 mm é a referência padrão mais cara e como precificar outros tipos e varões duplos. **Casos novos:** CT-006 a CT-008.

### RN-007 — Preço da instalação

**Status: PARCIALMENTE VALIDADO.**

**Origem:** dois orçamentos completos e observações verbais da consolidação inicial; tabela de instalação fornecida diretamente pela Tati e encaminhada pelo usuário em 2026-12-11. A redação original da última linha foi preservada abaixo.

A instalação varia com a **largura do varão/cortina** e a **altura da cortina**. Os dois valores dos orçamentos completos anteriores permanecem validados para seus pontos exatos:

| Largura | Altura | Instalação |
|---:|---:|---:|
| 2,00 m | 2,60 m | R$ 80,00 — CT-001 |
| 2,00 m | 3,00 m | R$ 90,00 — CT-002 |

#### Tabela recebida da Tati

As linhas abaixo registram os **valores informados**, sem transformar as expressões “até”, “de 5 a 6” ou “acima” em limites operacionais. A inclusão dos extremos, a largura/altura mínima implícita, as medidas entre linhas e eventuais combinações sobrepostas ainda precisam ser confirmadas.

| Largura informada | Altura informada | Instalação |
|---|---|---:|
| 2,00 m | 2,90 m | R$ 80,00 |
| 2,00 m | 3,20 m | R$ 90,00 |
| 2,00 m | 3,50 m até 4,50 m | R$ 100,00 |
| 3,00 m | 2,90 m | R$ 100,00 |
| 3,00 m | 3,00 m até 4,00 m | R$ 150,00 |
| 3,50 m | 3,00 m | R$ 150,00 |
| 3,50 m | 4,50 m | R$ 180,00 |
| 3,50 m | 6,00 m | R$ 250,00 |
| 4,00 m | 3,00 m | R$ 180,00 |
| 4,00 m | 5,00 m | R$ 200,00 |
| 4,00 m | 6,00 m | R$ 300,00 |
| De 5 a 6 m | Até 3,50 m | R$ 350,00 |

Última linha, **transcrição literal** da mensagem original, com escopo ambíguo: “acima de 5 e 6m larg e acima 4m R$450,00”. O valor informado é **R$ 450,00**, mas ainda não está definido se a largura começa acima de 5 m, acima de 6 m, ou outra condição. Não criar uma faixa a partir dessa frase sem esclarecimento.

#### Divergência e limites em aberto

A fala anterior indicava **R$ 100,00 para varão de 3,00 m**, aparentemente até 3,00 m de altura. A tabela nova indica **R$ 150,00 no ponto 3,00 × 3,00 m**. A fala anterior fica **EM REVISÃO**, sem ser apagada ou tratada como substituída, até a Tati esclarecer a diferença. Os comentários verbais sobre acréscimos de R$ 10,00, 3,10 m e 3,20 m também não definem fórmula geral.

Não arredondar automaticamente largura ou altura para a próxima linha. Nem a tabela nova nem os dois casos antigos definem como precificar, por exemplo, 2,00 × 3,10 m, 3,25 × 3,00 m ou medidas fora das referências. **RN-007 permanece PARCIALMENTE VALIDADA**; CT-001 e CT-002 mantêm seus totais finais validados. CT-003 e CT-004 continuam sem instalação final confirmada. Ver [P-004 e P-014 a P-016](PENDENCIAS.md).

**Sugestão técnica, ainda não aprovada como regra comercial:** uma tabela administrativa de instalação com `largura_minima`, `largura_maxima`, `altura_minima`, `altura_maxima`, `valor_instalacao` e `status`. Antes de implementá-la, definir a semântica dos limites e validar contra faixas conflitantes ou sobrepostas. Quando nenhuma faixa cobrir a medida, o sistema deverá ter um tratamento explícito a ser decidido com a loja; não inventar preço ou seleção automática de faixa.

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
