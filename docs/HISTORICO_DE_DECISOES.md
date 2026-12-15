# Histórico de decisões comerciais e técnicas

Atualizado em: 2026-12-14. Entradas novas devem ser **acrescentadas**; não apague decisões substituídas. Para cada mudança, informe regra anterior, nova regra, origem, motivo e casos de teste afetados.

## 2026-12-11 — Consolidação inicial das informações da Tati

**Origem comum desta rodada:** documento enviado pelo usuário em 2026-12-11, contendo regras, exemplos e relatos atribuídos à Tati. A ordem abaixo é a ordem de consolidação neste repositório; não representa uma cronologia verificada das mensagens originais da Tati. Tabelas, mensagens e áudios originais poderão ser vinculados quando recebidos.

| ID | Decisão e status | Situação anterior → registro atual | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-001 | `docs/` é a referência comercial oficial; **VALIDADO como decisão de documentação do usuário**. | Regras dispersas entre escopo, demonstração e conversa → regras, pendências, casos e histórico com identificadores estáveis. | Pedido explícito de centralização e preservação para futuras sessões. | Todos. |
| DEC-002 | `ILHOS_TRADICIONAL_VARAO_SIMPLES` é a primeira modalidade em levantamento; **VALIDADO como delimitação**. | Preço genérico por produto na demonstração → fórmula específica por consumo linear para esta modalidade, condicionada pela altura. | Cálculos da Tati consolidados pelo usuário. | RN-001 a RN-009; CT-001 a CT-004. |
| DEC-003 | Inversão até 2,60 m inclusive, com padrão `largura × 2 + 0,40 m`; **VALIDADO para o padrão**. | Método real em aberto → fórmula e limite confirmados; demais níveis de franzimento continuam pendentes. | CT-001 total de R$ 710,00. | RN-001, RN-004; CT-001. |
| DEC-004 | Sem inversão acima de 2,60 m, com largura útil padronizada de 2,90 m por parte e margem de 0,60 m por parte; **PARCIALMENTE VALIDADO**. | Método real em aberto → fórmulas de consumo confirmadas, tabela de partes incompleta. | CT-002 a CT-004 e orientação de padronização atribuída à Tati. | RN-002, RN-003; CT-002 a CT-004. |
| DEC-005 | Regra geral `ceil((largura × 2) / 2,90)` registrada como **HIPÓTESE descartada**, nunca validada. | Arredondamento matemático poderia selecionar 3 partes para varão de 3,00 m → Tati confirmou 2 partes nesse exemplo; tabela por faixa e franzimento é proposta a validar. | Contradição concreta de CT-004. | RN-003; CT-004. |
| DEC-006 | Bem franzida é opção comercial padrão; pouco franzida também será oferecida; **PARCIALMENTE VALIDADO**. | Sem seleção de franzimento na demonstração → duas opções definidas, multiplicadores e faixas ainda pendentes. | Preferência da Tati consolidada pelo usuário. | RN-004; CT-001 a CT-004. |
| DEC-007 | No varão simples, linho + microfibra podem usar preço combinado por metro; exemplo R$ 125,00/m; **VALIDADO para a combinação exemplificada**. | Preço genérico de demonstração → preço por metro de consumo desta combinação. | CT-001 e CT-002. Varão duplo permanece sem fórmula. | RN-005; CT-001 a CT-004. |
| DEC-008 | Tabela do kit varão cromado 28 mm registrada; **PARCIALMENTE VALIDADO**. | Sem tabela real de varões → preços para oito metragens informados; seleção entre tamanhos e demais tipos pendente. | Tabela comercial atribuída à Tati pelo usuário. | RN-006; CT-001, CT-002, CT-004. |
| DEC-009 | Instalação depende de largura e altura; dois valores concretos confirmados; **PARCIALMENTE VALIDADO**. | Preço fixo opcional por produto na demonstração → custo variável, tabela completa prometida pela Tati. | R$ 80,00 para 2,00 × 2,60 m e R$ 90,00 para 2,00 × 3,00 m nos orçamentos validados. | RN-007; CT-001, CT-002; CT-003 e CT-004 pendentes. |
| DEC-010 | Total soma cortina, varão, instalação e outros serviços aplicáveis; **VALIDADO para os exemplos**. | Demonstração somava somente produto e serviços selecionados → composição comercial inclui varão e instalação. | Totais confirmados de CT-001 e CT-002. | RN-008; CT-001 e CT-002. |
| DEC-011 | Ocultar **preço individual da instalação** da vitrine e da API pública; comunicar “Instalação inclusa”; **VALIDADO**. | `ESCOPO.md` propunha linha monetária separada e o simulador demonstrativo a expõe → nova regra comercial substitui essa proposta pública; visão administrativa continua detalhada. | Orientação da Tati transmitida pelo usuário. O serviço compõe o total e não deve ser chamado de gratuito. **Nenhuma alteração funcional foi feita nesta rodada.** | RN-009; apresentação de CT-001 e CT-002; lacuna G-004. |

## 2026-12-11 — Nova tabela de instalação da Tati

**Origem desta rodada:** tabela e frase original sobre R$ 450,00 fornecidas diretamente pela Tati e encaminhadas pelo usuário em 2026-12-11. Limites das faixas e medidas intermediárias ainda não foram validados.

| ID | Decisão e status | Situação anterior → registro atual | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-012 | Registrar os valores da nova tabela de instalação; RN-007 segue **PARCIALMENTE VALIDADA**. | Havia dois pontos completos confirmados e observações verbais; agora há mais valores por largura e altura, inclusive expressões de faixa ainda ambíguas. Os pontos anteriores **não foram substituídos**. | Nova tabela direta da Tati. A tabela não informa como cobrir todas as medidas nem se os extremos pertencem às faixas. | RN-007; CT-001 e CT-002 preservados; CT-005 novo. |
| DEC-013 | Divergência em **3,00 × 3,00 m** fica **EM REVISÃO**. | Fala anterior: aparentemente R$ 100,00 para varão de 3,00 m até 3,00 m de altura. Tabela atual: R$ 150,00 para 3,00 m de largura e de 3,00 m até 4,00 m de altura. | A Tati precisa esclarecer se houve correção de preço, outra condição ou interpretação incorreta da fala. Nenhum dos registros foi apagado. | RN-007; P-014; CT-005. |
| DEC-014 | Tabela administrativa por limites mínimos e máximos é **HIPÓTESE técnica**, sem implementação. | Antes não havia estrutura proposta para a instalação variável → sugeridos largura mínima/máxima, altura mínima/máxima, valor e status, com checagem de sobreposições e lacunas. | Pedido explícito do usuário para preparar a modelagem sem decidir faixas ou tratamento de medidas não cobertas. | RN-007; P-004, P-015, P-016; CT-005. |

## 2026-12-11 — Três respostas da Tati sobre franzimento, tecido e varões

**Origem desta rodada:** três respostas originais da Tati transcritas pelo usuário: tabela de larguras disponíveis; multiplicadores “dobro” e “mais franzido ×3”; próximo tamanho comercial do varão e duas barras para 5,00 m. A data aqui é a de incorporação ao repositório, não uma data verificada das mensagens originais.

| ID | Decisão e status | Situação anterior → registro atual | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-015 | `×2` é o multiplicador usual com inversão; `×3` foi informado para mais franzimento; **VALIDADO para os multiplicadores, PARCIALMENTE VALIDADO para a fórmula extra**. | Antes `×2 + 0,40 m` estava validado apenas no exemplo e outros multiplicadores eram pendentes → Tati afirmou que o dobro vale para qualquer tamanho de varão e que mais franzimento usa triplo. A margem de `×3` continua pendente. | Resposta 2 da Tati. Não generalizar a fórmula com inversão para o método por partes. CT-001 permanece integralmente validado. | RN-001, RN-004; P-002, P-019; CT-001, CT-009. |
| DEC-016 | Relação entre “pouco/bem franzida” e `×2/×3` fica **EM REVISÃO**; “tradicional/extra” é **HIPÓTESE de nomenclatura**. | DEC-006 registrava “bem franzida” como padrão comercial → nova fala diz que a maioria usa o dobro, mas não associa expressamente os nomes antigos aos multiplicadores. | Resposta 2 da Tati e sugestão técnica do usuário. Os casos CT-002 a CT-004 mantêm seus nomes e resultados anteriores, sem reclassificação. | RN-004; P-002, P-019; CT-002 a CT-004, CT-009. |
| DEC-017 | Nova tabela de larguras disponíveis registrada literalmente; correspondência com partes e franzimento **EM REVISÃO**. | Havia poucos pontos confirmados e múltiplos padronizados de 2,90 m → Tati enviou larguras de 2,90, 5,80, 8,70, 10,80 e 13,60 m em diferentes medidas. Os últimos dois valores não são múltiplos de 2,90 m; quatro/cinco partes dariam 11,60/14,50 m. A tabela também sobrepõe exatamente 2,00 m. | Resposta 1 da Tati, sem correção ou extrapolação. CT-002 a CT-004 permanecem válidos para seus exemplos. | RN-002, RN-003; P-001, P-017, P-018; CT-002 a CT-004, CT-009. |
| DEC-018 | Medidas intermediárias de **varão** usam o próximo tamanho comercial maior; **VALIDADO para os exemplos informados**. | RN-006 mantinha 2,80 m sem critério de seleção → Tati confirmou 2,80 → 3,00 m e 3,50 → 4,00 m. A linha existente de 3,50 m tem o mesmo preço da de 4,00 m, mas a escolha física/comercial ainda precisa de explicação. | Resposta 3 da Tati. Não transferir o critério ao tecido ou à instalação. | RN-006; P-003, P-020; CT-006, CT-007. |
| DEC-019 | Para varão de 5,00 m, duas barras de 2,50 m totalizam **R$ 180,00** na tabela cromada 28 mm; **VALIDADO para este exemplo**. | Larguras acima de 4,00 m não tinham composição confirmada → Tati informou duas barras para 5,00 m; `2 × R$ 90,00 = R$ 180,00`. “A partir de 4 m vai dobrar o valor” não define precisamente o ponto 4,00 m nem a divisão de outras larguras. | Resposta 3 da Tati e preço de 2,50 m da tabela anterior. A tabela cromada ainda não foi confirmada como referência padrão mais cara. | RN-006; P-003, P-020; CT-008. |

As respostas desta rodada **não esclarecem RN-007**: P-004 e P-014 a P-016 permanecem abertas. Nenhum caso previamente validado foi substituído e nenhuma funcionalidade foi implementada.

## 2026-12-11 — Correções finais da Tati e autorização do MVP

**Origem:** novas respostas da Tati encaminhadas pelo usuário, acompanhadas da autorização explícita para iniciar o desenvolvimento incremental do MVP.

| ID | Decisão e status | Situação anterior → registro atual | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-020 | Largura útil por parte e tabela corrigida; **VALIDADO nos pontos informados**. | Os 10,80 m e 13,60 m de DEC-017 estavam EM REVISÃO → Tati confirmou erro de multiplicação: 4 partes = 11,60 m; 5 = 14,50 m. A tabela de 1 a 5 partes e seus pontos de largura foi corrigida; antigos números ficam **SUBSTITUÍDOS**. | Resposta direta da Tati. Preservar CT-001 a CT-004; atualizar CT-009. | RN-002, RN-003; P-017; CT-002 a CT-004, CT-009. |
| DEC-021 | Exatamente 2,00 m pode ter 1 ou 2 partes; 2,80 m pode ter 2 ou 3; **VALIDADO nesses pontos**. | Sobreposição em 2,00 m e opções em intermediárias estavam pendentes → Tati confirmou as duas opções e que, quando há duas quantidades, a maior produz maior franzimento. Demais faixas continuam configuráveis e sob validação. | Resposta direta da Tati; 3 partes em 2,80 m são pouco comuns. | RN-003, RN-004; P-001, P-018; CT-002, CT-003, CT-009. |
| DEC-022 | Margem de **0,40 m** vale para ×2 e ×3 com inversão; **VALIDADO**. | A margem de ×3 em DEC-015 estava pendente → Tati confirmou a mesma margem para ambos os multiplicadores. Nomes comerciais permanecem pendentes. | Resposta direta da Tati. CT-001 preservado; CT-010 acrescentado. | RN-001, RN-004; P-002, P-019; CT-001, CT-010. |
| DEC-023 | Acima de 4,00 m, dividir a largura por dois e precificar duas barras comerciais; **VALIDADO nesse intervalo**. | DEC-019 validava apenas 5,00 m → a Tati confirmou o princípio geral acima de 4,00 m. Exatamente 4,00 m ainda não foi explicitado. | Resposta direta da Tati; exemplo 5,00 m = 2 × 2,50 m. | RN-006; P-003, P-020; CT-008. |
| DEC-024 | Arredondamento comercial aplica-se apenas ao varão; **VALIDADO**. | A largura usada no tecido era pendente → Tati confirmou que o tecido usa a largura original solicitada, mesmo quando o varão usa tamanho comercial maior. | Exemplo 2,80 m de tecido e varão comercial 3,00 m. | RN-001, RN-003, RN-006; P-020; CT-006, CT-011. |
| DEC-025 | Para lacuna ou conflito de instalação, pedir confirmação manual; **VALIDADO como comportamento do MVP**. | RN-007 não tinha política operacional para medidas sem regra válida → não apresentar total público numérico nem tratar ausência como R$ 0,00. | Diretriz explícita do usuário para iniciar o MVP sem criar orçamentos incorretos. | RN-007, RN-009; P-004, P-016; CT-005. |

O desenvolvimento está autorizado. Cada etapa concluída deve registrar implementação, verificações e pendências sem promover faixas comerciais ainda não validadas.

## 2026-12-14 — Painel das tabelas comerciais do MVP

**Origem:** autorização do usuário em 2026-12-14 para desenvolver o painel com as respostas já recebidas da Tati e retomar as perguntas comerciais depois. Nenhuma nova fórmula ou faixa comercial foi informada nesta rodada.

| ID | Decisão e status | Situação anterior → registro atual | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-026 | Cadastro administrativo das tabelas já usadas pelo motor; **VALIDADO como decisão técnica do MVP**, sem nova validação comercial. | Tabelas acessíveis apenas por código/testes → painel protegido para perfis, materiais, franzimento, partes, varões e instalação. Novas faixas ativas sobrepostas são rejeitadas; lacunas e conflitos já existentes continuam pedindo confirmação manual. | Pedido do usuário e regressões automatizadas do cadastro até CT-001. Nenhuma linha ambígua da tabela da Tati foi inserida automaticamente. | RN-001 a RN-009; CT-001 e CT-005; P-004, P-014 a P-016. |

## 2026-12-14 — Carga dos pontos comerciais confirmados

**Origem:** pergunta do usuário em 2026-12-14 sobre as configurações já estarem cadastradas. Foi preparado um produto interno inativo para vincular os dados sem publicar um catálogo incompleto. Nenhuma nova resposta da Tati foi recebida nesta rodada.

| ID | Decisão e status | Situação anterior → registro atual | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-027 | Carga explícita e repetível apenas dos pontos confirmados; **VALIDADO como decisão técnica de cadastro**, sem alterar regras comerciais. | Tabelas vazias no banco local → produto interno inativo, linho + microfibra a R$ 125,00/m, multiplicadores ×2/×3 com nomes provisórios, tabela de varão cromado 28 mm e pontos exatos de instalação sem conflito. Faixas de partes sem relação segura com esses nomes não foram carregadas. | Valores de RN-001, RN-002, RN-005 a RN-007; CT-001 e CT-002. O produto fica inativo, sem cores ou fotos, e a carga não sobrescreve edições administrativas. | RN-001 a RN-007; CT-001, CT-002 e CT-005; P-001, P-002, P-004, P-007, P-014 e P-019. |

## 2026-12-14 — Nova resposta da Tati sobre instalação

**Origem:** transcrição de resposta de áudio atribuída diretamente à Tati e enviada pelo usuário em 2026-12-14. A data e o arquivo do áudio original não foram fornecidos.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-028 | Dois pontos exatos de instalação **VALIDADOS**; faixa de R$ 450,00 **PARCIALMENTE VALIDADA**; 2,00 × 3,20 m **EM REVISÃO**. | Antes, 2,00 × 3,10 m não tinha preço, 5,00 × 5,00 m pertencia a uma frase ambígua, e a tabela indicava R$ 90,00 em 2,00 × 3,20 m. Agora Tati informou R$ 100,00 em 2,00 × 3,10 m, R$ 450,00 em 5,00 × 5,00 m e largura de 5 a 6 m para a faixa de R$ 450,00. Ela também falou em acréscimo de R$ 10,00 aos 3,20 m e a cada 20 cm, o que sugere R$ 110,00 em 2,00 × 3,20 m, em conflito com a tabela e sem definir fórmula geral. O ponto anterior é preservado e suspenso do cálculo automático até esclarecimento. | Resposta transcrita pelo usuário; a passagem de 3,10 m a 3,20 m tem 10 cm e a mudança a partir de 4,00 m não foi quantificada. CT-001 e CT-002 não são alterados. | RN-007; CT-001, CT-002, CT-005 e CT-012; P-004, P-015 e P-021. |

## 2026-12-14 — Resposta complementar da Tati sobre instalação

**Origem:** respostas atribuídas à Tati e transcritas pelo usuário em 2026-12-14. A data e o arquivo do áudio original não foram informados.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-029 | **3,00 × 3,00 m = R$ 100,00 VALIDADO no ponto exato**; progressão de altura **PARCIALMENTE VALIDADA**; demais dúvidas **EM REVISÃO/PENDENTES**. | A tabela indicava R$ 150,00 de 3,00 a 4,00 m de altura para 3,00 m de largura, enquanto uma fala anterior sugeria R$ 100,00 no início. Tati confirmou “3 por 3 você pode manter ainda 100 reais”: os R$ 150,00 ficam **SUBSTITUÍDOS somente em 3,00 × 3,00 m**. Indicou valor próximo de R$ 120,00 em 3,00 × 3,50 m e acréscimos de R$ 10,00 a cada 20 cm, sem fixar início, degraus ou limites. O “sim” à escolha entre R$ 90,00 e R$ 110,00 para 2,00 × 3,20 m não seleciona um valor; “pode manter a mesma coisa” não define o teto da faixa de R$ 450,00. | Transcrição enviada pelo usuário. Tati também explicou que equilibra o pagamento do Renato e o preço ao cliente, sem fornecer parâmetro numérico. Preservar a tabela anterior e CT-001/CT-002; não extrapolar preços. | RN-007; P-004, P-014, P-015, P-021; CT-005, CT-012, CT-013. |

## 2026-12-14 — Confirmação posterior de dois preços de instalação

**Origem:** resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-030 | **2,00 × 3,20 m = R$ 110,00** e **3,00 × 3,50 m = R$ 120,00 VALIDADO nos pontos exatos**; cadência por altura **PARCIALMENTE VALIDADA**. | Em 2,00 × 3,20 m, a tabela antiga indicava R$ 90,00 e DEC-028/DEC-029 mantinham o ponto EM REVISÃO; Tati disse “pode pôr cento e dez”, tornando os R$ 90,00 **SUBSTITUÍDOS nesse ponto**. Em 3,00 × 3,50 m, a linha antiga indicava R$ 150,00 e DEC-029 não fixava o preço; Tati disse “pode pôr cento e vinte sim”, tornando os R$ 150,00 **SUBSTITUÍDOS nesse ponto**. Reiterou R$ 10,00 por 20 cm até “quatro, cinco metros”, depois aumento maior. | A fala não define se o limite significa 4,50 m ou uma aproximação entre 4,00 e 5,00 m, nem ponto inicial, largura abrangida, frações de 20 cm ou valor do aumento posterior. A linha antiga de 2,00 × 3,50 a 4,50 m por R$ 100,00 fica EM REVISÃO por possível conflito. Nenhuma faixa automática é criada; CT-001/CT-002 permanecem válidos. | RN-007; P-004, P-014, P-015, P-021; CT-005, CT-012 a CT-014. |

## 2026-12-14 — Nova fala da Tati sobre 2,00 × 3,00 m e cidades

**Origem:** resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados. “Badivacite” é a transcrição disponível; a grafia da cidade precisa ser confirmada com a loja.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-031 | **2,00 × 3,00 m EM REVISÃO**; CT-002 preservado como orçamento histórico. | CT-002 usava R$ 90,00 de instalação e R$ 1.070,00 no total. Tati disse primeiro “dois por três dá noventa” e depois se corrigiu para “dois por três é cem, né? É isso aí”. R$ 100,00 parece ser a última intenção, mas a nova fala contém ambos os valores e não confirma o total final do orçamento. | Há contradição com um exemplo completo anteriormente validado; preservar seus números e suspender o ponto da carga operacional até reconfirmação. A fala manteve 2,00 × 3,20 m em R$ 110,00 e citou aumento maior por volta de 4,50 m, sem quantificá-lo. | RN-007, RN-008; P-021, P-022; CT-002, CT-003, CT-015. |
| DEC-032 | **Instalação por cidade PARCIALMENTE VALIDADA; sentido de “cortesia” EM REVISÃO.** | RN-009 orientava dizer “Instalação inclusa” e não chamá-la de gratuita, pois o preço individual integra o total. Tati agora pediu “instalação cortesia” para “Rio Preto”, Mirassol e “Badivacite”, e consulta a uma tabela de deslocamento para outras cidades, como Cedral e Catanduva. | A fala não distingue mão de obra, deslocamento e comunicação ao cliente. A tabela e a grafia da terceira cidade não foram fornecidas. Não alterar total, zerar instalação, prometer cortesia ou cobrar deslocamento automaticamente. | RN-007 a RN-010; P-006, P-023; CT-015. |

## 2026-12-14 — Revisão da fala e adiamento das cidades

**Origem:** mensagem do usuário em 2026-12-14 pedindo para ignorar a política por cidades por enquanto e avaliar se a autocorreção da Tati já esclarecia o preço.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-033 | **2,00 × 3,00 m = R$ 100,00 VALIDADO no ponto exato**; novo total de CT-002 **DERIVADO**. | DEC-031 havia suspendido o ponto porque a fala contém R$ 90,00 antes da autocorreção. A formulação final da Tati é “dois por três é cem, né? É isso aí”. Os R$ 90,00 de instalação e R$ 1.070,00 no total de CT-002 ficam **SUBSTITUÍDOS**; com R$ 900,00 de cortina e R$ 80,00 de varão, o novo total é R$ 1.080,00. | A correção final se refere explicitamente ao ponto 2,00 × 3,00 m; a aritmética do novo total usa componentes já documentados. Não extrapolar para outras alturas. | RN-007, RN-008; P-022; CT-002, CT-003, CT-015. |
| DEC-034 | **Política por cidades ADIADA**, sem efeito comercial ou técnico nesta etapa. | DEC-032 registrou a fala sobre “instalação cortesia” e deslocamento, ainda sem interpretação operacional. O usuário pediu “ignora isso das cidades por hora”; manter a informação como pendência futura, sem perguntar à Tati agora nem alterar preço ou apresentação pública. | Direção explícita do usuário em 2026-12-14. O escopo atual continua nas regras de instalação por medida. | RN-009, RN-010; P-006, P-023; CT-015. |

## 2026-12-14 — Forma de concluir o levantamento

**Origem:** correção direta do usuário em 2026-12-14 à proposta de perguntar preços avulsos de instalação à Tati.

| ID | Decisão e status | Situação anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-035 | **Não levantar preços medida por medida; VALIDADO como direção de trabalho.** | A proposta anterior de perguntar novos valores isolados fica **SUBSTITUÍDA**. Manter os pontos confirmados e a confirmação manual para lacunas conforme DEC-025. Para ampliar a cobertura, pedir uma tabela consolidada de instalação e outra de partes somente se a loja já as tiver; sem tabela, não criar faixas por dedução. | O usuário rejeitou explicitamente a sequência de perguntas sobre cada medida. Isso evita transformar a complexidade admitida pela Tati em uma lista interminável de exceções. | RN-003, RN-007; P-001, P-004, P-014, P-015, P-018, P-021; CT-005, CT-009, CT-012 a CT-015. |

## 2026-12-14 — Esclarecimento da Tati sobre as tabelas disponíveis

**Origem:** fala exata da Tati encaminhada pelo usuário em 2026-12-14; data e formato da mensagem original não informados.

| ID | Decisão e status | Situação anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-036 | **Nenhuma tabela adicional disponível; VALIDADO quanto ao material existente.** | DEC-035 sugeria pedir tabelas consolidadas apenas caso já existissem. Tati esclareceu que os critérios adicionais estão “na cachola” e apontou as duas tabelas já enviadas, de varão e instalação. A sugestão de solicitar outra tabela fica **SUBSTITUÍDA**. Os preços e limites dessas tabelas mantêm seus status anteriores, sem nova validação numérica. | A pergunta anterior pareceu pedir que Tati preparasse outra tabela; ela perguntou se as duas já enviadas não estavam nítidas. Usar os pontos confirmados e a confirmação manual para lacunas, sem exigir novo material dela. | RN-003, RN-006, RN-007; P-001, P-004, P-011; CT-005, CT-009. |

## 2026-12-15 — Tati conferiu o resumo; trilho será o próximo levantamento

**Origem:** relato do usuário em 2026-12-15 de que Tati considerou “completamente certo” o conteúdo de `docs/resumo-para-tati-varao-simples.pdf` e anunciou uma explicação posterior sobre trilho, modalidade diferente de varão. A mensagem original da Tati não foi anexada.

| ID | Decisão e status | Situação anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-037 | **Conteúdo do PDF VALIDADO no escopo apresentado; trilho PENDENTE.** | DEC-036 registrava as duas tabelas como material disponível, com pontos confirmados e lacunas. Agora Tati conferiu sem correções o resumo de duas páginas: métodos de tecido, opções de partes listadas, exemplo de material, tabela e exemplos do kit de varão, quinze valores de instalação por medidas exatas, referência de R$ 350,00 e apresentação da instalação ao cliente. A orientação de acréscimo por altura continua sem limites operacionais; a confirmação não amplia o PDF para medidas omitidas. | A validação permite seguir para o relato da Tati sobre trilho sem repetir perguntas sobre cada preço do varão. Não transferir fórmulas nem preços do varão ao trilho. | RN-001 a RN-007, RN-009; P-001, P-003, P-004, P-013 a P-015, P-018 a P-021; CT-001, CT-002, CT-005, CT-009, CT-016. |

## Como registrar uma próxima resposta

1. Identifique a origem direta: mensagem, áudio transcrito, imagem de tabela ou decisão técnica, com data ou referência disponível.
2. Compare a resposta com a regra e a pendência existentes. Separe fato confirmado, interpretação e hipótese.
3. Atualize [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md), [PENDENCIAS.md](PENDENCIAS.md) e [CASOS_DE_TESTE.md](CASOS_DE_TESTE.md) conforme o impacto.
4. Acrescente uma entrada `DEC-038` em diante aqui. Se houver mudança, registre expressamente o texto ou comportamento anterior, o novo, o motivo e os casos afetados. Marque a regra antiga como **SUBSTITUÍDO** ou **EM REVISÃO** sem removê-la silenciosamente.
5. Resuma ao usuário o que mudou, o que continua aberto e, se útil, proponha uma mensagem curta para validar dúvidas restantes com a Tati.
