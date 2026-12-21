# Regras de negócio e precificação

Atualizado em: 2026-12-18

Fonte desta versão: consolidação e respostas posteriores da Tati encaminhadas pelo usuário desde 2026-12-11, incluindo transcrições, capturas e as tabelas manuscritas de trilhos recebidas em 2026-12-16 e 2026-12-18. Os áudios originais e as tabelas anteriores não estão anexados ao repositório; as duas fotografias de trilhos foram preservadas em `docs/`.

**Este é o documento principal para regras comerciais.** A modalidade real agora possui um primeiro motor configurável no backend; o produto demonstrativo anterior mantém sua lógica ilustrativa. A carga explícita `ConfirmedCurtainSettingsSeeder` cadastra somente parâmetros, preços e pontos exatos confirmados para a primeira modalidade em um produto interno inativo. Os limites desse produto e seu preço base de R$ 0,00 são preenchimentos técnicos sem validade comercial; não ativar o produto por causa deles. Não utilizar preços demonstrativos nem itens pendentes como política definitiva da loja. Consulte [PENDENCIAS.md](PENDENCIAS.md), [CASOS_DE_TESTE.md](CASOS_DE_TESTE.md) e [HISTORICO_DE_DECISOES.md](HISTORICO_DE_DECISOES.md).

**Conferência de 2026-12-15:** o usuário informou que Tati leu [o resumo enviado em PDF](resumo-para-tati-varao-simples.pdf) e disse que seu conteúdo está “completamente certo”. A validação cobre somente o que o PDF apresenta: método de tecido até/acima de 2,60 m, multiplicadores e margens, opções de partes nas larguras listadas, exemplo linho + microfibra, oito preços do kit varão cromado 28 mm, seleção exemplificada de varão, quinze preços de instalação por medida exata, referência de R$ 350,00 da tabela original e apresentação pública da instalação como inclusa no total. A fala sobre R$ 10,00 a cada 20 cm e maior dificuldade por volta de 4,50 m continua qualitativa: o PDF não define início, arredondamento, abrangência por largura ou acréscimo posterior. Faixas e medidas não apresentadas permanecem **PARCIALMENTE VALIDADAS/PENDENTES**, sem extrapolação. A cortina com trilho será levantada separadamente quando Tati explicar suas regras; nenhuma fórmula do varão se transfere a ela por esta confirmação.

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

**Status: VALIDADO para os multiplicadores ×2 e ×3 e a margem de 0,40 m em ambos.**

**Origem:** cálculo e parâmetros atribuídos à Tati na consolidação de 2026-12-11; resposta original posterior: “QUALQUER TAMANHO DE VARÃO SÓ MULTIPLICAR POR 2, NÃO TEM SEGREDO. Se o cliente quiser mais franzido multiplica por 3, mas geralmente a maioria só sai o dobro.”

**Aplica-se:** altura final menor ou igual a 2,60 m, nesta modalidade.

A peça, originalmente com aproximadamente 3 m de largura, é invertida: essa largura passa a servir como altura e permite consumo horizontal contínuo. Para o franzimento usual, o multiplicador é **2**; para o extra, **3**. A Tati confirmou **0,40 m de margem em ambos**. Usar sempre a largura original solicitada pelo cliente, inclusive quando o varão comercial tiver outra medida.

```text
consumo_tecido = (largura_varao × multiplicador) + margem
consumo_padrao = (largura_varao × 2) + 0,40 m
valor_cortina = consumo_tecido × preco_metro
```

Para a opção extra, `consumo_extra = (largura_original × 3) + 0,40 m`. A associação com os rótulos anteriores “pouco franzida” e “bem franzida” continua **EM REVISÃO**. **Caso validado sem alteração:** CT-001.

### RN-002 — Cálculo sem inversão do tecido

**Status: VALIDADO para a fórmula e a largura útil por parte; seleção das partes PARCIALMENTE VALIDADA em RN-003.**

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

A Tati confirmou que os **10,80 m** e **13,60 m** informados anteriormente eram erros de multiplicação. Os valores corretos são **11,60 m para quatro partes** e **14,50 m para cinco partes**. A resposta antiga está preservada no histórico como **SUBSTITUÍDA**.

### RN-003 — Determinação da quantidade de partes

**Status: PARCIALMENTE VALIDADO.**

**Origem:** exemplos anteriores e correção direta da Tati encaminhada pelo usuário em 2026-12-11.

A quantidade depende da largura original e do nível de franzimento. **Não** usar como regra definitiva `ceil((largura_varao × 2) / 2,90)`: para varão de 3,00 m ela produziria 3 partes, enquanto Tati confirmou **2 partes** suficientes no exemplo anterior. A escolha deverá ser configurável por faixas de largura e nível de franzimento.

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

Os exemplos anteriores permanecem validados para seus pontos específicos. Para **exatamente 2,00 m**, a Tati confirmou expressamente **1 ou 2 partes conforme o franzimento**.

#### Resposta anterior — SUBSTITUÍDA nos valores de 10,80 m e 13,60 m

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

#### Tabela corrigida para cálculo sem inversão

| Largura original informada | Quantidade de partes confirmada | Observação |
|---|---:|---|
| Até 2,00 m | 1 | Em exatamente 2,00 m, também pode haver 2 partes conforme o franzimento. |
| De 2,00 a 3,00 m | 2 | Em 2,80 m, 2 partes são usuais; 3 partes são possíveis para mais franzimento. |
| 3,50 m | 2 ou 3 | Menor opção = menor franzimento; maior = maior franzimento. |
| 4,00 m | 3 ou 4 | Menor opção = menor franzimento; maior = maior franzimento. |
| 5,00 m | 4 | Outras opções não confirmadas. |
| 6,00 m | 5 | Outras opções não confirmadas. |

Quando houver duas opções, a menor corresponde ao menor franzimento. A Tati confirmou **2 ou 3 partes em 2,80 m**; o uso de 3 é pouco comum. As expressões “até 2 m” e “de 2 m a 3 m” se sobrepõem em 2,00 m, ponto resolvido pelos exemplos específicos de 1 ou 2 partes. **Outras medidas intermediárias, extremos das faixas e disponibilidade de opções adicionais permanecem configuráveis e sujeitos à validação**. Não preencher lacunas por interpolação, nem usar o arredondamento comercial do varão para selecionar partes. O consumo de tecido sempre usa a largura original solicitada.

### RN-004 — Níveis de franzimento

**Status: PARCIALMENTE VALIDADO.**

**Origem:** preferência comercial atribuída à Tati na consolidação de 2026-12-11 e resposta posterior sobre multiplicadores ×2 e ×3.

A consolidação anterior previa **pouco franzida** e **bem franzida**, com “bem franzida” como padrão comercial. Na nova fala, Tati disse que a maioria usa multiplicador **2** e que o cliente pode pedir **mais franzimento com multiplicador 3**. O multiplicador ×2 é o padrão usual **VALIDADO** para o cálculo com inversão; ×3 foi informado para a opção extra. A relação desses números com os rótulos antigos fica **EM REVISÃO**: não renomear silenciosamente uma opção nem tratar “bem franzida” do CT-002 como ×3.

**“Franzimento tradicional” e “franzimento extra” são sugestões de nomenclatura**, ainda não aprovadas pela Tati. Imagens ilustrativas podem explicar as opções. A margem de 0,40 m vale para os dois multiplicadores com inversão. Sem inversão, a opção menor/maior de partes corresponde respectivamente a menor/maior franzimento, mas a disponibilidade de cada opção nas faixas intermediárias ainda depende de configuração e validação. A seleção afeta consumo e valor final, sem critérios inventados.

**Prévia interna — HIPÓTESE TÉCNICA AJUSTÁVEL:** para evitar que uma largura confirmada fique sem total apenas por falta de vínculo com os nomes provisórios ×2/×3, a equipe recebe uma sugestão de partes nas larguras **exatas** abaixo, desde que não exista regra ativa de partes para aquela opção. A sugestão de ×2 usa CT-002 em 2,00 m e a menor opção informada nos demais pontos com alternativas; ×3 usa a maior alternativa somente onde ela foi explicitamente informada. Isso **não valida a correspondência comercial dos nomes**. O atendente pode alterar a quantidade antes de usar a prévia; a simulação pública não usa sugestões.

Em 2026-12-15, Tati validou o orçamento específico de **3,00 × 5,50 m** enviado em captura, que usava **2 partes** com a opção provisória ×2. Essa confirmação reforça as 2 partes nesse exemplo; não define automaticamente a correspondência ×2 para outras medidas.

| Largura exata | Sugestão com ×2 | Sugestão com ×3 |
|---:|---:|---:|
| 2,00 m | 2 partes (CT-002) | — |
| 2,80 m | 2 partes | 3 partes |
| 3,00 m | 2 partes | — |
| 3,50 m | 2 partes | 3 partes |
| 4,00 m | 3 partes | 4 partes |
| 5,00 m | 4 partes | — |
| 6,00 m | 5 partes | — |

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

Para **larguras acima de 4,00 m**, Tati confirmou dividir a largura solicitada por dois e precificar **duas barras**, cada uma pelo tamanho comercial adequado. Em **5,00 m**, são duas barras de 2,50 m: `2 × R$ 90,00 = R$ 180,00` na tabela recebida. Exatamente **4,00 m** ainda não foi incluído explicitamente na regra de duas barras. Se não houver tamanho comercial adequado cadastrado, pedir confirmação manual; não presumir preço zero. O arredondamento para o tamanho comercial aplica-se **somente ao varão**: em 2,80 m, o tecido usa 2,80 m e o varão usa o preço de 3,00 m. Continua pendente confirmar se a tabela cromada de 28 mm é a referência padrão mais cara e como precificar outros tipos e varões duplos. **Casos:** CT-006 a CT-008.

### RN-007 — Preço da instalação

**Status: PARCIALMENTE VALIDADO.**

**Origem:** dois orçamentos completos e observações verbais da consolidação inicial; tabela de instalação fornecida diretamente pela Tati e encaminhada pelo usuário em 2026-12-11. Respostas transcritas encaminhadas em 2026-12-14. A redação original da última linha foi preservada abaixo.

A instalação varia com a **largura do varão/cortina** e a **altura da cortina**. Os dois orçamentos completos anteriores registraram os valores abaixo. A correção posterior da Tati substituiu a instalação do segundo exemplo:

| Largura | Altura | Instalação |
|---:|---:|---:|
| 2,00 m | 2,60 m | R$ 80,00 — CT-001 |
| 2,00 m | 3,00 m | R$ 90,00 — CT-002 histórico, SUBSTITUÍDO por R$ 100,00 no ponto exato |

#### Tabela recebida da Tati

As linhas abaixo registram os **valores informados**, sem transformar as expressões “até”, “de 5 a 6” ou “acima” em limites operacionais. A inclusão dos extremos, a largura/altura mínima implícita, as medidas entre linhas e eventuais combinações sobrepostas ainda precisam ser confirmadas.

| Largura informada | Altura informada | Instalação |
|---|---|---:|
| 2,00 m | 2,90 m | R$ 80,00 |
| 2,00 m | 3,20 m | R$ 90,00 — SUBSTITUÍDO no ponto exato por R$ 110,00 após confirmação posterior |
| 2,00 m | 3,50 m até 4,50 m | R$ 100,00 — EM REVISÃO diante dos R$ 110,00 confirmados em 3,20 m e do acréscimo por altura |
| 3,00 m | 2,90 m | R$ 100,00 |
| 3,00 m | 3,00 m até 4,00 m | R$ 150,00 — SUBSTITUÍDO nos pontos exatos 3,00 × 3,00 m e 3,00 × 3,50 m pelas respostas posteriores; restante da faixa EM REVISÃO |
| 3,50 m | 3,00 m | R$ 150,00 |
| 3,50 m | 4,50 m | R$ 180,00 |
| 3,50 m | 6,00 m | R$ 250,00 |
| 4,00 m | 3,00 m | R$ 180,00 |
| 4,00 m | 5,00 m | R$ 200,00 |
| 4,00 m | 6,00 m | R$ 300,00 |
| De 5 a 6 m | Até 3,50 m | R$ 350,00 |

Última linha, **transcrição literal** da mensagem original, com escopo ambíguo: “acima de 5 e 6m larg e acima 4m R$450,00”. A resposta de 2026-12-14 esclareceu que a **largura é de 5,00 a 6,00 m** e confirmou **5,00 × 5,00 m → R$ 450,00**. A inclusão dos extremos da largura e o limite de altura para a faixa inteira ainda não foram definidos; o ponto exato 5,00 × 5,00 m pode ser cadastrado sem generalização.

#### Resposta de áudio transcrita em 2026-12-14

**Origem:** mensagem do usuário com transcrição atribuída diretamente à Tati, recebida em 2026-12-14. A data do áudio original não foi informada.

- **VALIDADO no ponto exato:** para **2,00 × 3,10 m**, instalação de **R$ 100,00**.
- **VALIDADO no ponto exato:** para **5,00 × 5,00 m**, instalação de **R$ 450,00**. A largura geral mencionada para essa faixa é de **5,00 a 6,00 m**, mas a cobertura das demais alturas e dos extremos não foi fechada.
- **EM REVISÃO nesta resposta:** a Tati disse que em **2,00 × 3,20 m** “já pode acrescentar aí dez reais” depois de mencionar R$ 100,00 em 3,10 m. A leitura de **R$ 110,00** era plausível, mas não foi dita como total final e conflitava com **R$ 90,00** da tabela anterior para exatamente 2,00 × 3,20 m. A confirmação posterior está registrada abaixo.
- **PENDENTE:** “cada 20 centímetros” acrescentaria R$ 10,00, mas a passagem de 3,10 m para 3,20 m tem 10 cm. Faltam a medida inicial, os limites inclusivos, a direção do arredondamento e a mudança de preço ao chegar a 4,00 m. Não transformar essa fala em fórmula geral.

#### Resposta complementar transcrita em 2026-12-14

**Origem:** mensagem do usuário com respostas atribuídas à Tati, recebida em 2026-12-14. A data e o arquivo do áudio original não foram informados.

- **VALIDADO no ponto exato:** para **3,00 × 3,00 m**, Tati disse que pode manter **R$ 100,00**. O valor de R$ 150,00 da tabela anterior fica **SUBSTITUÍDO somente nesse ponto**; o restante da linha “3,00 m × 3,00 m até 4,00 m = R$ 150,00” permanece **EM REVISÃO**. A fala anterior de R$ 100,00 ganha confirmação nesse ponto, sem estabelecer uma faixa.
- **PARCIALMENTE VALIDADO nesta resposta:** Tati indicou aumento para alturas maiores, citou **3,00 × 3,50 m** próximo de **R$ 120,00** e uma progressão de **R$ 10,00 a cada 20 cm**, com exemplos de R$ 120,00, R$ 130,00 e R$ 140,00. A expressão transcrita “já entra entre 120” não fixava inequivocamente o preço de 3,00 × 3,50 m; a confirmação posterior do ponto exato está abaixo. A progressão geral continua sem limites definidos.
- **EM REVISÃO nesta resposta:** à pergunta com duas alternativas para **2,00 × 3,20 m**, a resposta foi apenas “sim”. Ela não identificava se confirmou **R$ 90,00** da tabela ou **R$ 110,00** sugeridos pelo acréscimo. A confirmação posterior está registrada abaixo.
- **PENDENTE:** “pode manter a mesma coisa” e o exemplo transcrito como “2 por 3 por 4” não esclarecem de qual altura começa o acréscimo, o que muda em 4,00 m ou o limite superior da faixa de R$ 450,00. O comentário de que a instalação precisa equilibrar o custo do Renato e o preço para o cliente é critério comercial qualitativo, sem valor calculável.

#### Confirmação posterior transcrita em 2026-12-14

**Origem:** nova resposta atribuída à Tati, transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados.

- **VALIDADO no ponto exato:** **2,00 × 3,20 m → R$ 110,00**. A resposta “pode pôr cento e dez” resolve o “sim” anterior. Os R$ 90,00 da tabela original ficam **SUBSTITUÍDOS nesse ponto**. Não aplicar o valor a outras alturas.
- **VALIDADO no ponto exato:** **3,00 × 3,50 m → R$ 120,00**. A resposta “pode pôr cento e vinte sim” substitui os R$ 150,00 da linha original **nesse ponto**. Os R$ 100,00 em 3,00 × 3,00 m continuam válidos.
- **PARCIALMENTE VALIDADO:** Tati reiterou **R$ 10,00 a cada 20 cm de altura** e disse que, depois de certa altura, o preço deve aumentar mais devido à dificuldade da instalação. A transcrição “até os quatro, cinco metros de altura” pode significar **4,50 m** ou uma referência aproximada entre **4,00 e 5,00 m**. O ponto de partida, o alcance por largura, o tratamento das frações de 20 cm e o acréscimo após esse limite não foram definidos. Os pontos confirmados não determinam uma fórmula única: entre 3,00 e 3,50 m há 50 cm e uma diferença de R$ 20,00. Não gerar faixas automáticas.
- **EM REVISÃO:** a antiga linha de **2,00 m × 3,50 a 4,50 m = R$ 100,00** conflita com os R$ 110,00 confirmados em 3,20 m e com a indicação de aumento por altura. Preservar a linha como fonte histórica, sem cadastro operacional.

No exemplo posterior de **trilho Wave de 2,00 × 4,00 m sem inversão**, Tati voltou a citar **R$ 100,00 de instalação**, perguntou “não é?” e obteve R$ 1.326,00 no total usando esse valor. A fala reforça o preço histórico da faixa de 3,50 a 4,50 m, mas **não resolve a divergência** com R$ 110,00 já confirmados para 2,00 × 3,20 m e sua orientação de considerar o maior valor na dúvida. Registrar R$ 100,00 como o valor **usado nesse exemplo**, sem convertê-lo em preço operacional geral ou exigir nova pergunta sobre esse ponto; o cálculo do tecido fica documentado separadamente em RN-011/CT-023. Ver P-029 e DEC-053/DEC-054.

#### Nova fala sobre 2,00 × 3,00 m e local da instalação — 2026-12-14

**Origem:** resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados.

- **VALIDADO no ponto exato após autocorreção:** Tati começou dizendo “dois por três dá noventa”, repetindo o preço usado em CT-002, mas terminou corrigindo: “Não, dá cem. Dois por três é cem, né? É isso aí.” Em **2,00 × 3,00 m**, usar **R$ 100,00**; os R$ 90,00 do orçamento anterior ficam **SUBSTITUÍDOS nesse ponto**. O total de CT-002 passa a **R$ 1.080,00, derivado** dos componentes já documentados; Tati não afirmou o novo total em voz alta. A fala foi reavaliada após o usuário perguntar, em 2026-12-14, se ainda seria preciso consultá-la sobre esse preço.
- **PARCIALMENTE VALIDADO:** Tati voltou a citar R$ 10,00 a cada 20 cm e disse que por volta de **4,50 m** a instalação passa a custar mais pela dificuldade. O limite parece mais claro do que na fala anterior, mas continua aproximado (“mais ou menos”) e o novo acréscimo não foi informado. Não gerar automaticamente faixas.

#### Orçamento de 3,00 × 5,50 m confirmado — 2026-12-15

**Origem:** captura da prévia administrativa enviada pelo usuário à Tati, seguida de mensagem dela reproduzida em captura em 2026-12-15. Tati repetiu **3,00 × 5,50 m**, linho com forro de microfibra e o total de **R$ 1.875,00**, encerrando com “Sim validado”. A captura mostrava 2 partes, 12,20 m de tecido, **R$ 1.525,00 de cortina + R$ 100,00 de varão + R$ 250,00 de instalação**. O preço de instalação de **R$ 250,00 fica VALIDADO nesse orçamento e ponto exato**, para a modalidade apresentada, e pode ser cadastrado como tal; dificuldades específicas do local continuam sujeitas a ajuste da loja. Não estender o valor a outras larguras ou alturas.

Na resposta, Tati disse “varão comum com 5,80 m larg”, enquanto a captura mostra **varão comercial de 3,00 m** e 2 partes de tecido com **5,80 m de largura útil**. A referência a 5,80 m foi preservada como expressão ambígua; não alterar a medida ou o preço do varão com base nela. O total e os componentes do print foram confirmados no conjunto.

#### Critério conservador para orçamento remoto — 2026-12-15

**Origem:** áudio da Tati transcrito pelo usuário em 2026-12-15, em resposta ao conflito entre 3,50 × 3,00 m = R$ 150,00, 3,50 × 4,50 m = R$ 180,00 e a indicação de R$ 10,00 por 20 cm. **VALIDADO como preferência comercial:** na dúvida, Tati considera o valor maior de instalação, para cobrir possíveis dificuldades do local e preservar o pagamento do instalador; depois pode negociar desconto. Ela reconheceu que a progressão de R$ 10,00 por 20 cm pode contradizer pontos da tabela. A frase “3,00 m de largura × 4,00 m de altura, já cheguei a colocar R$ 200,00” descreve um orçamento praticado em certa situação, **não um preço fixo validado para toda instalação nessa medida**.

**PARCIALMENTE VALIDADO para automação:** a orientação de preferir o maior não especifica quais valores devem ser comparados, a base da progressão, o limite após aproximadamente 4,50 m nem um adicional numérico pela dificuldade do acesso ou da parede. Uma sugestão calculada no painel deve ser identificada como estimativa ajustável pela loja; pontos exatos confirmados continuam prioritários. Não apresentar um valor sugerido como preço confirmado pela Tati. A escolha de partes do tecido permanece uma decisão independente da instalação.

**Critério técnico para a prévia interna, solicitado pelo usuário:** quando não houver preço exato, mas houver dois pontos confirmados de instalação na **mesma largura**, um abaixo e outro acima da altura pedida, sugerir o maior entre (a) o preço do ponto superior e (b) o preço do ponto inferior acrescido de R$ 10,00 por cada bloco iniciado de 20 cm até a altura pedida. A equipe pode substituir a sugestão por outro valor no orçamento. Esse cálculo é uma **HIPÓTESE TÉCNICA AJUSTÁVEL**, não uma fórmula geral atribuída à Tati; não se aplica à simulação pública nem cria faixas confirmadas no cadastro. Sem dois pontos que delimitem a altura na mesma largura, o preço fica para preenchimento pela equipe. Para 3,50 × 4,00 m, a sugestão é R$ 200,00 (maior entre R$ 180,00 e R$ 150,00 + 5 × R$ 10,00). A quantidade de partes precisa ser escolhida ou estar configurada antes de fechar o total.

Como Tati indicou aumento mais acentuado após aproximadamente 4,50 m, a prévia **não** usa um ponto superior acima de 4,50 m para sugerir preços intermediários. Esse limite é uma proteção técnica da sugestão, **não** um limite comercial fechado pela Tati. O preço exato de 3,00 × 5,50 m continua disponível; em 3,00 × 4,00 m, a nova referência de 5,50 m não gera uma sugestão de R$ 250,00.

#### Divergência e limites em aberto

A fala anterior indicava **R$ 100,00 para varão de 3,00 m**, aparentemente até 3,00 m de altura. A tabela posterior indicava **R$ 150,00 no ponto 3,00 × 3,00 m**. A resposta complementar confirmou R$ 100,00 **apenas nesse ponto**, substituindo o valor conflitante da tabela nele. A cobertura de outras alturas da linha permanece **EM REVISÃO**.

Não arredondar automaticamente largura ou altura para a próxima linha. Os pontos 2,00 × 3,00 m, 2,00 × 3,10 m, 2,00 × 3,20 m, 3,00 × 3,00 m, 3,00 × 3,50 m, 3,00 × 5,50 m e 5,00 × 5,00 m possuem valores exatos; medidas como 3,25 × 3,00 m ainda não têm preço definido. **RN-007 permanece PARCIALMENTE VALIDADA**; CT-001 mantém seu total final validado, CT-002 tem total atualizado derivado e CT-020 foi confirmado pela Tati no exemplo enviado. CT-003 e CT-004 continuam sem instalação final confirmada. Ver [P-004, P-014, P-015 e P-021](PENDENCIAS.md).

Em resposta posterior, Tati esclareceu que as duas tabelas já enviadas, de varão e instalação, são o material disponível; os demais critérios de preço estão na experiência dela. Essa informação não acrescenta limites ou preços às linhas recebidas e não autoriza criar uma tabela nova por inferência.

Quando a combinação não tiver uma regra de instalação **válida e sem conflito**, a simulação pública deve pedir **confirmação manual da loja**, sem apresentar total numérico como orçamento fechado. Ausência de configuração não equivale a valor zero. Somente uma regra explicitamente configurada com R$ 0,00 pode representar instalação sem cobrança.

Na prévia administrativa, a confirmação manual deve identificar quais configurações faltam ou estão em conflito para a medida escolhida, como partes e instalação. Essa explicação interna não define preço novo e não deve ser incluída na resposta pública.

**Implementação técnica do MVP:** a tabela administrativa de instalação possui limites mínimos e máximos inclusivos de largura e altura, valor e estado ativo. O painel rejeita faixas ativas sobrepostas no mesmo perfil. Esses campos permitem cadastrar somente intervalos confirmados; não transformam os limites ambíguos da tabela da Tati em regras validadas. Sem uma única faixa válida, o motor pede confirmação manual, sem inventar preço ou selecionar automaticamente outra faixa.

### RN-008 — Composição do total

**Status: VALIDADO para os exemplos apresentados.**

**Origem:** orçamentos atribuídos à Tati na consolidação de 2026-12-11.

```text
valor_total = valor_cortina + valor_varao + valor_instalacao + outros_servicos_aplicaveis
```

A visita técnica pode ter valor configurável ou não gerar cobrança, conforme decisão administrativa futura. Sua aplicabilidade e política ainda não estão validadas. **CT-001** mantém o total final validado diretamente; o total atualizado de **CT-002 (R$ 1.080,00)** é derivado da nova instalação de R$ 100,00 e dos demais componentes antes confirmados.

### RN-009 — Visibilidade dos valores

**Status: VALIDADO para a ocultação do preço individual; política por cidade adiada pelo usuário.**

**Origem:** orientação comercial atribuída à Tati na consolidação de 2026-12-11.

**Visão administrativa:** apresentar consumo de tecido, quantidade de partes, multiplicadores, preço do tecido/forro, preço do varão, preço da instalação, outros serviços e total.

Por solicitação do usuário em 2026-12-15, o painel possui uma tela para montar uma prévia interna de orçamento com os produtos sob medida já cadastrados, inclusive os que ainda não aparecem na vitrine. Ela usa o mesmo cálculo comercial, mostra o detalhamento apenas ao administrador e pode usar quantidade de partes informada pela equipe e valor de instalação sugerido ou ajustado para essa prévia. O resumo destinado ao cliente segue a regra pública abaixo. Essa prévia não salva histórico nem cadastra os valores sugeridos como preços confirmados.

**Visão pública:** a instalação integra o total, mas seu **valor monetário individual não é exibido**. Comunicar **“Instalação inclusa”**; evitar chamá-la de gratuita, pois o custo está incorporado. A fala posterior sobre “instalação cortesia” por cidade está registrada em RN-010 para análise futura, sem efeito no fluxo atual por orientação do usuário. Os detalhes internos não podem ser enviados na API pública, HTML, atributos, scripts ou outros mecanismos acessíveis ao cliente. A forma de mostrar os demais componentes ainda será refinada.

Exemplo de comunicação pública, sem abertura dos custos internos:

```text
Cortina sob medida
Tecido de linho
Forro de microfibra
Varão incluso
Instalação inclusa
Valor total: R$ 710,00
```

Esta regra substitui **somente a proposta anterior de expor a instalação como linha monetária ao cliente** em `ESCOPO.md` e no simulador demonstrativo. A composição interna detalhada permanece. A modalidade real já oculta o valor individual na resposta pública; o produto demonstrativo antigo ainda diverge. Consulte [PENDENCIAS.md](PENDENCIAS.md) e o [histórico](HISTORICO_DE_DECISOES.md).

### RN-010 — Instalação por cidade e deslocamento

**Status: PENDENTE para implementação; levantamento adiado pelo usuário em 2026-12-14.**

**Origem:** nova resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14.

Tati pediu a expressão **“instalação cortesia”** para **“Rio Preto”, Mirassol e “Badivacite”**, conforme a transcrição. “Rio Preto” parece referir-se a São José do Rio Preto e “Badivacite” pode ser Bady Bassitt; confirmar os nomes exatos antes de cadastrar cidades. Para **demais cidades**, incluindo Cedral e Catanduva citadas como exemplos, a orientação é **consultar uma tabela de preço de deslocamento**. A tabela não foi fornecida.

Ainda falta esclarecer se “cortesia” significa mão de obra sem cobrança, deslocamento sem cobrança, ou apenas a forma de comunicar uma instalação incluída no total. Não alterar RN-007, RN-008 ou o texto público com base nessa interpretação. Não calcular deslocamento nem prometer cortesia para uma cidade não confirmada. Ver [P-023](PENDENCIAS.md).

### RN-011 — Trilho suíço simples de teto e consumo com inversão

**Status: PARCIALMENTE VALIDADO para o exemplo com inversão; demais combinações PENDENTES.**

**Origem:** áudios da Tati transcritos pelo usuário, captura de mensagens e fotografia de sanca encaminhadas em 2026-12-15. O áudio original não está anexado ao repositório. Esta regra trata da nova modalidade com **trilho de teto**, separada do varão simples.

Tati informou duas referências de franzimento: **2,10 m** ou **2,60 m de largura de tecido para cada 1,00 m de trilho**, declarando que valem tanto com inversão como sem inversão. No exemplo do **menor franzimento, com inversão e altura de 2,60 m**, um trilho de 2,00 m usa **4,20 m de tecido na largura**; aplica-se a margem de **0,40 m**, resultando em **4,60 m de consumo faturável**. O exemplo confirma a margem nesse caso, sem fechar o cálculo sem inversão nem os limites das demais opções.

**Esclarecimento de 2026-12-16 sobre as duas referências — VALIDADO como descrição do franzimento:** Tati chama **2,10 m por 1,00 m de trilho** de opção com tecido aproximadamente **em dobro**, e **2,60 m por 1,00 m de trilho** de opção **mais cheia que o dobro**. “Dobro” é a forma visual como ela descreve a primeira opção; o fator numérico informado continua sendo **2,10**, não 2,00. A resposta esclarece a diferença entre as opções, sem acrescentar uma regra de escolha automática conforme altura, sanca ou preferência do cliente. Ela mencionou uma foto ilustrativa na conversa com o usuário; essa foto específica dos franzimentos não foi encaminhada neste registro. Ver P-024 e DEC-056.

Em 2026-12-18, Tati confirmou que **as mesmas referências 2,10 e 2,60 também orientam o tecido franzido da frente no trilho duplo**. O exemplo inicial do duplo havia usado 2,00 de forma simplificada; para o franzimento que prefere, ela corrigiu **2,00 m de trilho × 2,10 = 4,20 m de largura de tecido**, antes da margem de inversão. Ver RN-016 e DEC-064.

Para **linho com forro de microfibra no sistema Wave**, Tati usou **R$ 130,00 por metro**, R$ 5,00 a mais do que a combinação de R$ 125,00/m do exemplo com varão. **4,60 × R$ 130,00 = R$ 598,00** de tecido e forro no exemplo. O acréscimo de R$ 5,00/m para outras combinações ou outros tipos de prega ainda não foi confirmado. Tati também citou **R$ 30,00 pelo trilho suíço simples de teto de 2,00 m** e **R$ 80,00 de instalação** nessa simulação. Em resposta posterior de 2026-12-16, ela confirmou expressamente que **R$ 30,00 é o preço do trilho completo de 2,00 m**, conforme a tabela manuscrita. A soma **R$ 598,00 + R$ 30,00 + R$ 80,00 = R$ 708,00** é derivada dos componentes, mas Tati ainda não afirmou o total diretamente. Ver CT-021 e P-024/P-025.

Tati afirmou que **o critério de instalação não muda** em relação ao varão; o ponto **2,00 × 2,60 m = R$ 80,00** foi repetido no exemplo com trilho. Isso não resolve as lacunas já registradas em RN-007 e não define eventual acréscimo por acesso difícil ou sanca apertada.

**Exemplo sem inversão — VALIDADO para tecido e preço da cortina, instalação EM REVISÃO.** Em áudio transcrito e encaminhado pelo usuário em 2026-12-16, Tati explicou o caso de **2,00 m de largura × 4,00 m de altura, em fita Wave**. O tecido vem em partes de **2,90 m de largura**. Uma parte não atende ao franzimento mínimo superior ao dobro da largura do trilho (2 × 2,00 = 4,00 m); ela escolhe **duas partes, totalizando 5,80 m de largura de tecido**. Sem inversão, o consumo faturável é **(4,00 m de altura + 0,60 m para acabamento) × 2 partes = 9,20 m**. Para a combinação de linho com forro de microfibra em Wave, **9,20 × R$ 130,00/m = R$ 1.196,00** de cortina. A escolha de duas partes está confirmada **neste exemplo**; os critérios para outras larguras e opções de franzimento são tratados abaixo.

**Confirmação posterior do método, em 2026-12-16:** ao ser perguntada se, para outras medidas Wave sem inversão, deve somar partes de 2,90 m até haver tecido suficiente para franzir e aplicar os 0,60 m de acabamento em cada parte, Tati respondeu que **segue o mesmo raciocínio**. Ela distinguiu o trilho Wave do varão de ilhós: no varão ainda aceita menos tecido, com a cortina mais aberta; na Wave, apenas dobrar a largura do trilho pode ser insuficiente. Repetiu que, em **2,00 m de trilho e 4,00 m de altura**, precisa de **5,80 m de largura de tecido**, e que o consumo é **(4,00 + 0,60) × 2 partes**, multiplicado pelo preço por metro; ao total somam-se trilho e instalação. Assim, a **estrutura do cálculo sem inversão está VALIDADA para Wave**: definir partes de 2,90 m para o franzimento, calcular `(altura + 0,60 m) × partes`, multiplicar pelo preço por metro e acrescentar ferragem e instalação. As duas referências de franzimento são explicadas acima. Ainda não foi definido se a escolha entre elas é do cliente ou da loja nem como o espaço da sanca afeta essa escolha; **não automatizar uma decisão de franzimento em larguras não exemplificadas**. Ver P-024 e DEC-055/DEC-056.

Tati acrescentou **R$ 30,00 por um trilho que chamou de “teflon”** e **R$ 100,00 de instalação**, chegando a **R$ 1.326,00** por soma aritmética. O preço de R$ 30,00 coincide com o trilho suíço simples de teto de 2,00 m da tabela, mas a nomenclatura “teflon” ainda não foi equiparada expressamente a ele. Os R$ 100,00 de instalação foram ditos como pergunta e divergem do ponto confirmado de 2,00 × 3,20 m por R$ 110,00. O total de R$ 1.326,00 permanece como **resultado do exemplo narrado**, sem virar preço fixo para toda instalação de 2,00 × 4,00 m nem motivar uma consulta de preço ponto a ponto; a equipe poderá ajustar a instalação no orçamento conforme o local. Ver CT-023, P-025/P-029 e DEC-052 a DEC-054.

### RN-012 — Tamanho das barras de trilho

**Status: PARCIALMENTE VALIDADO; preços e seleção do próximo tamanho comercial recebidos em 2026-12-16.**

**Origem:** áudio da Tati transcrito pelo usuário em 2026-12-15.

Tati informou que o trilho pode usar **barra inteira até 6,00 m de largura**. Acima de 6,00 m, a largura é dividida entre duas barras; deu **7,00 m → duas barras de 3,50 m** como exemplo. A tabela manuscrita com tamanhos e preços foi recebida em 2026-12-16 e está em RN-014. Em resposta posterior, confirmou que, para uma medida entre os comprimentos listados, **sempre se usa a próxima linha maior da tabela**: para 2,80 m, a referência de trilho de teto é a barra de 3,00 m por R$ 45,00. Isso seleciona o tamanho comercial da ferragem; não altera a largura informada para calcular o tecido nem arredonda a instalação. Ainda falta confirmar se a soma de duas barras acima de 6,00 m cobre todos os acessórios e condições de montagem. Ver P-025 e CT-025.

### RN-013 — Sanca, cortineiro e tipos de prega no trilho

**Status: PARCIALMENTE VALIDADO; limites e alternativas de cálculo PENDENTES.**

**Origem:** áudios da Tati transcritos pelo usuário, mensagens e fotografia da sanca encaminhadas em 2026-12-15. A fotografia ilustra um vão no teto, sem escala ou medida que permita inferir sua largura útil.

Na explicação da Tati, **sanca** é o vão deixado no forro de gesso para o trilho; **cortineiro** é a moldura de gesso formada depois do forro. Em ambos, a largura disponível interfere na cortina e no espaço de trabalho do instalador. Ela observou que pé direito alto, especialmente com forro blackout mais grosso, pode exigir mais tecido para um bom caimento; não informou uma fórmula adicional para esse efeito.

Para **prega Wave e maior volume de tecido**, Tati recomenda espaço de **15 a 20 cm** na sanca ou no cortineiro. Ela citou ondas que avançam cerca de **7,5 cm à frente** e **7 cm atrás** do trilho; numa sanca de **10 cm**, a cortina poderia esfregar e amassar. O espaço precisa considerar também a entrada do trilho e o acesso da mão/furadeira para instalar. O valor de 15–20 cm é uma orientação para essa configuração, **não um bloqueio geral de qualquer trilho**.

No exemplo de **sanca com 8 cm**, Tati disse que um trilho simples com cerca de **3 cm de espessura** pode ser instalado, mas a prega Wave não cabe adequadamente. As alternativas mencionadas foram **reduzir a quantidade de tecido** ou **usar outro tipo de prega**, como prega macho ou franzidor do trilho antigo. Essas alternativas podem ser preferência do cliente; ainda faltam os critérios para escolher, calcular e precificar cada uma. Não inferir um mínimo exato para toda sanca, nem cadastrar uma prega alternativa como Wave. Ver P-026 e CT-022.

### RN-014 — Tabelas manuscritas de trilhos e varão suíço

**Status: VALIDADO para os preços nos tamanhos listados e a seleção do próximo tamanho comercial.**

**Origem:** [fotografia da tabela manuscrita enviada pela Tati](tabela-trilhos-tati-2026-12-16.png) e mensagens complementares de 2026-12-16: “O valor do trilho de 2m e 30,00 ok”; para o varão suíço de 3,50 m, **R$ 330,00**; e, sobre a escolha do próximo tamanho quando a medida fica entre linhas, “Isso mesmo sempre arredonda pra cima”. Os preços são por **barra do comprimento indicado** no exemplo confirmado de 2,00 m; não converter automaticamente em preço por metro.

| Comprimento | Trilho suíço simples de teto, branco | Trilho suíço simples de parede com suportes, branco | Varão suíço de parede, prata |
|---:|---:|---:|---:|
| 2,00 m | R$ 30,00 | R$ 80,00 | R$ 195,00 |
| 2,50 m | R$ 38,00 | R$ 90,00 | R$ 245,00 |
| 3,00 m | R$ 45,00 | R$ 110,00 | R$ 270,00 |
| 3,50 m | R$ 53,00 | R$ 130,00 | R$ 330,00 — confirmado por mensagem posterior |
| 4,00 m | R$ 60,00 | R$ 160,00 | R$ 450,00 |
| 6,00 m | R$ 90,00 | R$ 210,00 | R$ 500,00 |

O **varão suíço prata de parede** é um produto diferente do kit de varão cromado de 28 mm em RN-006; esta foto não substitui a tabela anterior. Quando a medida fica entre as linhas, escolher o **próximo comprimento comercial maior** da tabela correspondente, sem inventar preço intermediário: para trilho de teto de 2,80 m, usar a linha de 3,00 m por R$ 45,00; para 5,00 m, usar a linha de 6,00 m. O título “parede (suportes)” identifica suportes no trilho de parede, mas a lista de peças inclusas e eventuais custos adicionais ainda precisam ser confirmados. Não extrapolar para medidas menores que 2,00 m nem precificar automaticamente conjuntos divididos acima de 6,00 m. Ver P-025 e P-028.

### RN-015 — Trilho simples de parede e varão suíço de parede na cortina Wave

**Status: VALIDADO para as duas opções de ferragem, a estrutura de cálculo e a orientação de consultar a loja em casos que exigem avaliação; limite automático por altura/peso não definido.**

**Origem:** áudio da Tati transcrito pelo usuário em 2026-12-17, após os exemplos Wave com trilho de teto. Ela apresentou **trilho suíço simples de parede com suportes**, mais fino e discreto, e **varão suíço prata de parede**, redondo, como duas escolhas de aparência e resistência para esse tipo de cortina. São as duas colunas de parede da tabela RN-014, distintas do kit de ilhós com varão cromado da RN-006.

Segundo Tati, **o método de tecido com e sem inversão, o preço por metro da combinação escolhida e o critério de instalação continuam os mesmos da Wave já explicada**; muda o preço da ferragem selecionada. Com inversão até **2,60 m de altura**, acrescenta-se **0,40 m** à largura calculada para o franzimento. Sem inversão, mantém-se o cálculo por partes de **2,90 m de largura**, com **0,60 m de acabamento por parte**. Em ambos os casos, somam-se cortina, ferragem da tabela e instalação ajustada conforme o caso. Para **2,00 m de comprimento**, a tabela traz **R$ 80,00** para o trilho simples de parede e **R$ 195,00** para o varão suíço; R$ 80,00 do trilho é preço da ferragem, não da instalação. No exemplo de **2,00 × 4,00 m**, Tati repetiu **9,20 m de consumo** para o trilho de parede, mais seu preço de R$ 80,00 e a instalação, sem afirmar um total novo. Ver CT-026/CT-027.

Na fala sobre **2,00 × 2,60 m**, Tati usou informalmente “4 metros de tecido, mínimo o dobro” antes de mencionar os 0,40 m; a referência anterior para o menor franzimento Wave é **2,10 × 2,00 = 4,20 m**, mais 0,40 m = 4,60 m faturáveis (RN-011/CT-021). Como ela disse que o método é o mesmo, **não substituir automaticamente o fator 2,10 por 2,00** nem fixar um novo total para a montagem de parede a partir dessa frase. Registrar a diferença de linguagem em P-024.

**Avaliação de cortinas altas ou pesadas:** na primeira fala, Tati cogitou retirar o trilho simples de parede acima de aproximadamente **4,00 a 4,50 m**, sobretudo com blackout ou muito tecido, e considerou o varão suíço mais resistente. Na resposta seguinte, esclareceu que **já instalou trilho de parede a cerca de 4,30 m de altura**: a cortina era leve, fina e sem forro, e Renato reforçou a fixação com mais suportes. Portanto, **4,00 m não é um limite físico ou comercial absoluto**. Tati orientou que o sistema **sugira contato com a loja** quando a combinação exigir avaliação, pois peso, suportes e condições do local mudam a solução. A quantidade de suportes, a capacidade de carga e um gatilho numérico exato não foram definidos; não ocultar automaticamente o trilho simples nem prometer instalação acima de determinada altura sem análise. Ver P-030, CT-028 e DEC-058/DEC-059.

### RN-016 — Início do levantamento do trilho duplo com camadas separadas

**Status: VALIDADO para o fator preferido 2,10/2,60 e o exemplo de 2,00 × 2,60 m com inversão; totais com 2,00 de fator preservados como alternativa narrada. O exemplo sem inversão está em RN-018.**

**Origem:** dois áudios da Tati transcritos pelo usuário em 2026-12-17, seguidos da tabela manuscrita, da mensagem de orçamento e da correção do franzimento encaminhadas em 2026-12-18. A foto está preservada em [tabela-trilhos-duplos-tati-2026-12-18.png](tabela-trilhos-duplos-tati-2026-12-18.png).

No **trilho duplo**, as camadas ficam **separadas**, diferentemente dos trilhos simples descritos antes, nos quais tecido e forro são costurados juntos. Tati disse que a montagem mais comum deixa o **blackout reto atrás** e o **tecido da frente franzido**. Ela também mencionou a possibilidade de **linho com forro de microfibra** nessa modalidade, sem detalhar nessa fala a composição de cada camada nessa alternativa. Não transferir automaticamente o preço do trilho simples nem tratar as camadas separadas como uma única peça costurada.

No exemplo de **trilho de 2,00 m de largura e altura de 2,60 m, com inversão**, Tati explicou que o **blackout 70% reto atrás deve ficar pronto com 2,20 m de largura**: são **0,20 m além do trilho** para evitar frestas de luz. Ela confirmou expressamente que o **consumo do blackout é 2,60 m**, calculado como **2,20 + 0,40 m de margem da inversão**. A dúvida anterior sobre essa soma foi **SUBSTITUÍDA** pela confirmação; **2,20 m é a largura pronta, 2,60 m é o consumo**.

Para a **camada da frente em linho franzido no Wave**, a mensagem inicial usou o “dobro” como **4,00 m de largura para o trilho de 2,00 m**, mais **0,40 m de margem da inversão**, resultando em **4,40 m de consumo**. Na resposta seguinte, Tati **corrigiu o fator preferido**: usar **2,10 m de tecido por 1,00 m de trilho**, como no trilho simples, ou **2,60 m** para mais franzimento. Assim, na opção que ela prefere para este exemplo, a frente usa **2,00 × 2,10 = 4,20 m de largura** e **4,20 + 0,40 = 4,60 m de consumo**. Ela disse que **4,00 m também funcionariam**, mas prefere a pequena folga do fator 2,10. Os **4,40 m e os totais da primeira mensagem permanecem como exemplo possível com menos tecido**, **SUBSTITUÍDOS como referência preferida**, sem criar automaticamente uma terceira opção na interface.

Os preços por metro informados **para esta composição** são blackout 70% a **R$ 90,00/m** e linho a **R$ 85,00/m**. Com o fator preferido, a camada de trás custa **2,60 × R$ 90,00 = R$ 234,00** e a da frente **4,60 × R$ 85,00 = R$ 391,00**; materiais somam **R$ 625,00**, valor **derivado** da correção. Na primeira mensagem, “0,40cm” aparece como unidade escrita, mas a soma, o exemplo anterior e os totais indicam **0,40 m = 40 cm**; não interpretar como quatro milímetros.

Tati havia informado **R$ 758,00 com trilho duplo de teto**, **R$ 783,00 com trilho duplo de parede com suportes** e **R$ 978,00 com varão suíço duplo** para a conta inicial com **4,40 m de linho**. A tabela de 2,00 m em RN-017 traz respectivamente **R$ 70,00**, **R$ 95,00** e **R$ 290,00** de ferragem. Em todos os três casos, a diferença entre o total narrado e os materiais mais ferragem é **R$ 80,00 de instalação, valor derivado da conta**, não um preço de instalação dito isoladamente nessa mensagem. **Se** essa instalação e os demais preços forem mantidos na versão corrigida com **4,60 m de linho**, os totais passam por cálculo a **R$ 775,00, R$ 800,00 e R$ 995,00**, respectivamente; **Tati não afirmou esses três novos totais**. Ela explicou ainda que, em um trilho de 2,00 m, costuma deixar a cortina **acabada com cerca de 2,10 m, no máximo 2,20 m**, para evitar abertura que pareça uma fresta ao fechar. Esta é uma orientação de caimento/acabamento; **não somar outra margem de 0,10 ou 0,20 m ao consumo já calculado** sem explicação adicional. Não transferir os preços por metro desta composição para outros tecidos. A regra do duplo sem inversão é a próxima explicação anunciada. Ver P-031/P-032, CT-029 e DEC-060 a DEC-064.

### RN-017 — Tabela de ferragens para trilho duplo

**Status: VALIDADO para os preços listados na foto, com 6,00 m do varão suíço duplo confirmado também pelo usuário; composição acima de 6,00 m e seleção intermediária PENDENTES.**

**Origem:** [foto da tabela manuscrita](tabela-trilhos-duplos-tati-2026-12-18.png) encaminhada pelo usuário em 2026-12-18. O usuário esclareceu expressamente que o último preço, do **varão suíço duplo de 6,00 m**, é **R$ 750,00**.

| Comprimento | Trilho suíço duplo espaçado de teto | Trilho suíço duplo espaçado com suportes | Varão suíço duplo |
|---:|---:|---:|---:|
| 2,00 m | R$ 70,00 | R$ 95,00 | R$ 290,00 |
| 2,50 m | R$ 89,00 | R$ 120,00 | R$ 365,00 |
| 3,00 m | R$ 105,00 | R$ 140,00 | R$ 410,00 |
| 3,50 m | R$ 125,00 | R$ 175,00 | R$ 485,00 |
| 4,00 m | R$ 140,00 | R$ 200,00 | R$ 530,00 |
| 6,00 m | R$ 210,00 | R$ 295,00 | R$ 750,00 |

Esta é uma **tabela própria da montagem dupla**, separada das ferragens simples de RN-014. Os preços de 2,00 m foram usados nos três totais de RN-016. A foto não define se o arredondamento para a próxima barra maior e a montagem com duas barras acima de 6,00 m seguem integralmente a regra das ferragens simples, nem informa acessórios extras para o duplo. Ver P-032 e CT-030.

### RN-018 — Trilho duplo sem inversão com blackout reto atrás

**Status: VALIDADO para o exemplo de 2,00 × 4,00 m com blackout 70% e linho; outras larguras, materiais e instalação geral PENDENTES.**

**Origem:** mensagem da Tati encaminhada pelo usuário em 2026-12-18, depois da correção do exemplo com inversão. Ela informou diretamente o total de **R$ 1.366,00** para a montagem com trilho duplo de teto.

A mensagem chama o material apenas de “blackout”; a identificação como **70%** vem da composição imediatamente anterior com o mesmo preço de **R$ 90,00/m**. Essa porcentagem não foi repetida expressamente no novo exemplo.

Para o **trilho de 2,00 m de largura** e a **cortina de 4,00 m de altura**, o blackout reto de trás precisa de **2,20 m de largura pronta** para cobrir a janela, como na RN-016. Neste exemplo, o blackout vem em peça de **2,90 m de largura**: a confecção usa os 2,20 m necessários, descarta a sobra e **cobra o comprimento inteiro de uma peça**, sem reduzir proporcionalmente o preço pela sobra de largura. Sem inversão, o consumo faturável do blackout é **4,00 m de altura + 0,60 m para acabamento = 4,60 m lineares**; a **R$ 90,00/m**, custa **R$ 414,00**. A regra de descarte foi explicada para este tecido de 2,90 m; não presumir o mesmo rendimento para outras larguras de tecido.

O **linho franzido da frente** usa **duas partes de 2,90 m**, totalizando **5,80 m de largura disponível para franzir**. Cada parte consome **4,00 + 0,60 = 4,60 m** de comprimento; **4,60 × 2 = 9,20 m lineares faturáveis**. Ao preço informado de **R$ 85,00/m**, o linho custa **R$ 782,00**. Materiais somam **R$ 414,00 + R$ 782,00 = R$ 1.196,00**. Na mensagem, “0,60cm” aparece como unidade escrita, mas o resultado informado **4,60 m** confirma **0,60 m = 60 cm**.

O **trilho suíço duplo espaçado de teto de 2,00 m** custa **R$ 70,00** pela RN-017. Para chegar ao **total de R$ 1.366,00 afirmado pela Tati**, resta **R$ 100,00 de instalação, valor deduzido**: R$ 1.196,00 de materiais + R$ 70,00 de ferragem + R$ 100,00 = R$ 1.366,00. Isso não estabelece uma faixa geral de instalação nem confirma automaticamente o preço de outras ferragens para esta medida. Ver P-031/P-032, CT-031 e DEC-065.

### RN-019 — Trilho duplo sem inversão em 3,00 × 5,00 m

**Status: VALIDADO para a quantidade de partes e o consumo no exemplo; valor total e regra geral de escolha por altura PENDENTES.**

**Origem:** áudio da Tati transcrito pelo usuário em 2026-12-18, após o exemplo de 2,00 × 4,00 m. Tati manteve **blackout reto atrás** e **linho franzido na frente**, agora com **3,00 m de largura e 5,00 m de altura**.

Uma parte de blackout de **2,90 m de largura** não cobre adequadamente a largura de 3,00 m com a pequena folga desejada; Tati mencionou falta de cerca de **10 a 20 cm**. Para **orçar**, usa **duas partes inteiras de blackout**, embora isso gere grande sobra de tecido. A produção pode depois decidir por outra emenda ou franzimento em conversa com o cliente, sem reduzir automaticamente a quantidade cobrada nesta prévia. Sem inversão, cada parte consome **5,00 + 0,60 = 5,60 m** de comprimento; **5,60 × 2 = 11,20 m lineares faturáveis de blackout**. A fala não fixou a largura pronta exata do blackout de 3,00 m nem uma regra de aproveitamento da sobra.

Para o **linho franzido da frente**, Tati escolheu **três partes de 2,90 m**, somando **8,70 m de largura de tecido** para o pé direito de 5,00 m. O consumo é **(5,00 + 0,60) × 3 = 16,80 m lineares**. A escolha de 8,70 m foi dada para **este exemplo alto**; não fixar automaticamente três partes em todas as cortinas de 3,00 m nem transformar 5,00 m em limiar universal.

Tati indicou que, para essa altura **com fixação na parede**, pode-se considerar o **varão suíço duplo** da RN-017, mais apropriado ao caso segundo sua orientação; isso não proíbe outras ferragens em todas as condições. A tabela traz **R$ 410,00 para o varão suíço duplo de 3,00 m**. A instalação deve ser **estimada conforme o caso e a tabela aplicável**; ela não informou preço nem total neste exemplo. Se os preços por metro da composição anterior permanecerem **R$ 90,00 para blackout** e **R$ 85,00 para linho**, os materiais seriam **R$ 1.008,00 + R$ 1.428,00 = R$ 2.436,00, valores derivados**, ainda sem orçamento final. Não importar os R$ 100,00 de instalação de 2,00 × 4,00 m nem os R$ 250,00 de uma modalidade diferente em 3,00 × 5,50 m. Ver P-031/P-032, CT-032 e DEC-066.

### RN-020 — Forro de microfibra separado no trilho duplo

**Status: VALIDADO para o franzimento simples da microfibra, a seleção de partes no exemplo sem inversão e o preço por metro em RN-021; margem de acabamento com inversão e total PENDENTES.**

**Origem:** áudio da Tati e resposta posterior transcritos pelo usuário em 2026-12-18. Ela descreveu como menos frequente o pedido de **voil liso ou linho na frente com forro de microfibra separado atrás**.

Quando a **microfibra fica separada atrás**, Tati disse que **não pode ficar reta como o blackout do exemplo anterior**: precisa de um **franzido leve**, formado por pequenas pregas. Ela esclareceu depois que **não é a onda Wave** da camada da frente: o deslizante pode ser Wave, mas **não se aplica o fator 2,10 da prega Wave à microfibra de trás**. Para essa camada, a referência é **o dobro exato da largura do trilho (×2)** antes de selecionar o tecido disponível. A camada da frente pode ter franzimento em dobro ou mais cheio, conforme a escolha do orçamento; no exemplo com linho, a frente permanece Wave. Ver DEC-070.

**Sem inversão**, Tati confirmou que a microfibra segue o método de partes de tecido de **2,90 m de largura cada**: uma, duas, três partes oferecem **2,90 m, 5,80 m, 8,70 m** de largura disponível, e assim por diante. Para cada parte selecionada, acrescenta-se **0,60 m à altura** antes de somar o consumo linear; estruturalmente, o consumo é **`(altura + 0,60 m) × número de partes`**. A fala não escolheu o número de partes para uma largura específica de microfibra; os valores de 2,90/5,80/8,70 m são **larguras de tecido**, não metros lineares faturáveis por si só. A tabela posterior RN-021 trouxe **R$ 45,00 por metro de microfibra no sistema de trilho**, sem definir sozinha o consumo de uma medida não exemplificada.

**Novo exemplo sem inversão, 2,20 m de trilho × 3,00 m de altura:** a referência do franzido leve seria **2,20 × 2 = 4,40 m de largura**. Como as partes têm 2,90 m, Tati orientou usar **duas partes inteiras, total de 5,80 m de largura de microfibra**, que de fato será franzida atrás. **Não descartar nem cobrar como perda a diferença de 1,40 m**; ela comparou com o blackout reto, cuja sobra pode ser cortada e descartada. Aplicando a margem de altura sem inversão já confirmada, o consumo linear **derivado** é **`(3,00 + 0,60) × 2 = 7,20 m`**; a R$ 45,00/m da RN-021, o subtotal **derivado** da microfibra seria **R$ 324,00**, sem tecido da frente, ferragem ou instalação. Tati não afirmou esse subtotal nem um total do orçamento. Ver CT-033.

**Com inversão**, Tati orientou colocar a microfibra de trás no **dobro exato (×2)** para um franzido leve, e o **linho no sistema Wave à frente**. A nova resposta exclui explicitamente o fator **2,10** da microfibra traseira, que era apenas uma pergunta no resumo; o fator **2,10 ou 2,60** continua válido para a frente Wave. **A margem de acabamento da microfibra com inversão não foi explicitada**: a resposta não disse se acrescenta 0,40 m ao dobro. Não fechar esse consumo ou o total da montagem com inversão por analogia. A RN-021 confirma **R$ 45,00/m de microfibra no trilho**; não transferir para ela os R$ 90,00/m do blackout nem o preço da combinação de linho e microfibra costurados juntos. Ver P-031, CT-033 e DEC-067 a DEC-070.

### RN-021 — Preços de tecidos para ilhós e sistema de trilho

**Status: VALIDADO para as duas colunas e todos os preços, incluindo confirmação posterior da linha rasurada.**

**Origem:** [fotografia manuscrita dos preços de tecidos](tabela-tecidos-tati-2026-12-18.png) e áudio da Tati encaminhados pelo usuário em 2026-12-18. Tati explicou que a coluna da esquerda é o orçamento do **varão de ilhós** e a da direita vale para o **sistema de trilho suíço**, incluindo trilho simples ou duplo, de teto ou parede, e varão suíço. São **preços de tecido por metro de consumo**, separados do preço da ferragem e da instalação. A aplicação a camadas costuradas juntas ou separadas segue as regras de consumo da montagem escolhida; não somar preços de materiais individuais a uma combinação já precificada.

| Tecido ou combinação | Varão de ilhós | Sistema de trilho/varão suíço |
|---|---:|---:|
| Microfibra | R$ 40,00/m | R$ 45,00/m |
| Voil liso | R$ 40,00/m | R$ 45,00/m |
| Linho Flame | R$ 80,00/m | R$ 85,00/m |
| Blackout 70% | R$ 85,00/m | R$ 90,00/m |
| Blackout 100% | R$ 115,00/m | R$ 120,00/m |
| Voil liso com microfibra | R$ 70,00/m | R$ 75,00/m |
| Linho com microfibra | R$ 125,00/m | R$ 130,00/m |
| Linho com blackout 70% | R$ 160,00/m | R$ 165,00/m |
| Linho com blackout 100% | R$ 200,00/m | R$ 210,00/m |
| Linho Ônix | R$ 125,00/m | R$ 130,00/m |
| Linho Ônix com microfibra | R$ 165,00/m | R$ 170,00/m |
| Linho Ônix com blackout 70% | R$ 210,00/m | R$ 215,00/m |

Em resposta posterior ao PDF, Tati confirmou que **rasurou o preço do blackout 100% porque corrigiu a escrita**: são **R$ 115,00/m para varão de ilhós** e **R$ 120,00/m no sistema de trilho**. A leitura incerta da foto foi **SUBSTITUÍDA** pela confirmação verbal. Os **R$ 125,00/m** do linho com microfibra em ilhós (RN-005), os **R$ 130,00/m** da mesma combinação no trilho simples (RN-011) e os **R$ 90,00/m de blackout 70% e R$ 85,00/m de linho no trilho duplo** (RN-016/RN-018) coincidem com esta tabela. **R$ 85,00/m de linho dos exemplos foi associado à linha “Linho Flame” por interpretação do material genérico “linho”; Tati ainda não nomeou expressamente o tipo nesses exemplos.** Não trocar retroativamente o material de pedidos anteriores nem tratar todos os linhos como Flame. Ver P-033, CT-034 e DEC-071.

### RN-022 — Manutenção de tecidos e preços pela loja

**Status: VALIDADO como necessidade da Tati; disponível hoje apenas no painel da modalidade de varão simples, extensão aos trilhos PENDENTE.**

**Origem:** áudio da Tati transcrito pelo usuário em 2026-12-18, após ela ler com calma o [resumo de varão e trilhos](resumo-para-tati-varao-e-trilhos.pdf) e dizer que estava tudo certo. Ela mencionou que existem outros tecidos, mas prefere adiar os que têm baixo estoque para o ano seguinte. Perguntou se poderá **cadastrar um tecido novo e alterar seus preços por conta própria depois de o sistema estar pronto**, sem depender de João. Esclareceu que **não pediu controle de estoque**.

O painel administrativo existente possui seções **Tecidos**, **Forros** e **Preços de tecido e forro**. Com acesso de administrador, a loja já pode cadastrar um nome de tecido ou forro, criar a combinação de materiais para um perfil de cálculo e informar seu **preço por metro**, além de editar o preço posteriormente e ativar/desativar itens. As mudanças alimentam o cálculo da **modalidade de varão simples que já foi implementada**, conforme as configurações válidas desse perfil. O painel não controla quantidade física, entradas, saídas ou saldos de estoque. O motor e a configuração comercial dos **trilhos ainda não foram implementados**; a mesma autonomia de manutenção para essas modalidades é requisito para sua futura etapa, sem afirmar que já funciona hoje. Não cadastrar agora os tecidos de baixo estoque apenas por constarem da tabela. Ver P-034, CT-035 e DEC-074.
