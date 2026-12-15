# Regras de negócio e precificação

Atualizado em: 2026-12-15

Fonte desta versão: consolidação e respostas posteriores da Tati encaminhadas pelo usuário em 2026-12-11; transcrição de nova resposta de áudio enviada pelo usuário em 2026-12-14. Os arquivos originais de áudio e imagem não acompanharam as transcrições; anexá-los e referenciá-los quando forem fornecidos.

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

#### Nova fala sobre 2,00 × 3,00 m e local da instalação — 2026-12-14

**Origem:** resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados.

- **VALIDADO no ponto exato após autocorreção:** Tati começou dizendo “dois por três dá noventa”, repetindo o preço usado em CT-002, mas terminou corrigindo: “Não, dá cem. Dois por três é cem, né? É isso aí.” Em **2,00 × 3,00 m**, usar **R$ 100,00**; os R$ 90,00 do orçamento anterior ficam **SUBSTITUÍDOS nesse ponto**. O total de CT-002 passa a **R$ 1.080,00, derivado** dos componentes já documentados; Tati não afirmou o novo total em voz alta. A fala foi reavaliada após o usuário perguntar, em 2026-12-14, se ainda seria preciso consultá-la sobre esse preço.
- **PARCIALMENTE VALIDADO:** Tati voltou a citar R$ 10,00 a cada 20 cm e disse que por volta de **4,50 m** a instalação passa a custar mais pela dificuldade. O limite parece mais claro do que na fala anterior, mas continua aproximado (“mais ou menos”) e o novo acréscimo não foi informado. Não gerar automaticamente faixas.

#### Divergência e limites em aberto

A fala anterior indicava **R$ 100,00 para varão de 3,00 m**, aparentemente até 3,00 m de altura. A tabela posterior indicava **R$ 150,00 no ponto 3,00 × 3,00 m**. A resposta complementar confirmou R$ 100,00 **apenas nesse ponto**, substituindo o valor conflitante da tabela nele. A cobertura de outras alturas da linha permanece **EM REVISÃO**.

Não arredondar automaticamente largura ou altura para a próxima linha. Os pontos 2,00 × 3,00 m, 2,00 × 3,10 m, 2,00 × 3,20 m, 3,00 × 3,00 m, 3,00 × 3,50 m e 5,00 × 5,00 m possuem valores exatos; medidas como 3,25 × 3,00 m ainda não têm preço definido. **RN-007 permanece PARCIALMENTE VALIDADA**; CT-001 mantém seu total final validado e CT-002 tem total atualizado derivado. CT-003 e CT-004 continuam sem instalação final confirmada. Ver [P-004, P-014, P-015 e P-021](PENDENCIAS.md).

Em resposta posterior, Tati esclareceu que as duas tabelas já enviadas, de varão e instalação, são o material disponível; os demais critérios de preço estão na experiência dela. Essa informação não acrescenta limites ou preços às linhas recebidas e não autoriza criar uma tabela nova por inferência.

Quando a combinação não tiver uma regra de instalação **válida e sem conflito**, a simulação pública deve pedir **confirmação manual da loja**, sem apresentar total numérico como orçamento fechado. Ausência de configuração não equivale a valor zero. Somente uma regra explicitamente configurada com R$ 0,00 pode representar instalação sem cobrança.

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
