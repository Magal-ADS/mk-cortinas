# Histórico de decisões comerciais e técnicas

Atualizado em: 2026-12-18. Entradas novas devem ser **acrescentadas**; não apague decisões substituídas. Para cada mudança, informe regra anterior, nova regra, origem, motivo e casos de teste afetados.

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

## 2026-12-15 — Montagem de orçamento pela equipe no painel

**Origem:** pergunta do usuário ao testar o painel administrativo em 2026-12-15: os cadastros estão visíveis, mas falta o lugar onde a equipe monta o orçamento de um cliente.

| ID | Decisão e status | Situação anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-038 | **Prévia interna de orçamento autorizada como fluxo do painel; nenhuma regra comercial nova.** | O cálculo estava acessível pela vitrine e por testes, enquanto o painel só cadastrava dados. Acrescentar uma tela protegida para calcular com o produto sob medida cadastrado, inclusive inativo, e mostrar valores detalhados ao administrador e um resumo seguro para o cliente. Lacunas continuam em confirmação manual; a prévia não salva orçamento nem cadastra cliente. | Pedido direto do usuário. Reutilizar o motor comercial evita resultados diferentes entre painel e vitrine e preserva RN-009. | RN-007 a RN-009; G-007; CT-001, CT-017. |

## 2026-12-15 — Esclarecer por que o orçamento pede confirmação manual

**Origem:** captura da prévia administrativa enviada pelo usuário, mostrando 3,50 m de largura, 4,00 m de altura, franzimento ×2 e a mensagem genérica de confirmação manual.

| ID | Decisão e status | Situação anterior → nova informação | Motivo / evidência | Regras e casos |
|---|---|---|---|---|
| DEC-039 | **Mostrar os motivos da revisão no painel; decisão técnica, sem regra comercial nova.** | A prévia interna dizia apenas que a combinação precisava de confirmação manual. Para 3,50 × 4,00 m, o cadastro atual não contém quantidade de partes vinculada ao franzimento ×2 nem preço de instalação no ponto exato. A tela administrativa deve apontar cada lacuna, mantendo o total vazio; a resposta pública permanece genérica. | A mensagem anterior não ajudava o atendente a saber o que faltava. Não inferir o preço entre 3,50 × 3,00 m e 3,50 × 4,50 m nem associar automaticamente 2 ou 3 partes aos rótulos provisórios. | RN-003, RN-007, RN-009; G-008; CT-017. |

## 2026-12-15 — Preferência da Tati pelo maior valor plausível

**Origem:** áudio da Tati transcrito pelo usuário em 2026-12-15, após pergunta sobre 3,50 × 4,00 m. O usuário havia pedido que o sistema sugerisse valores para medidas intermediárias com liberdade de ajuste pela equipe.

| ID | Decisão e status | Regra anterior → nova regra | Motivo / casos afetados |
|---|---|---|---|
| DEC-040 | **Preferir o maior valor plausível em orçamento remoto — VALIDADO como critério qualitativo; automação PARCIALMENTE VALIDADA.** | Antes, a falta de ponto exato levava sempre à confirmação manual. Tati agora orienta considerar o maior valor na dúvida e negociar eventual desconto após avaliar o local. Ela reconhece que a progressão de R$ 10,00 por 20 cm pode contradizer a tabela. Não forneceu base, limite ou adicional que produza uma fórmula geral. O exemplo de R$ 200,00 em 3,00 × 4,00 m é histórico de uma cobrança, não preço tabelado. | Dificuldade física, acesso e tipo de fixação podem elevar o custo do Renato. Impacta RN-007, P-004/P-021, CT-017/CT-018. Uma sugestão técnica ajustável não deve ser apresentada como preço confirmado. |
| DEC-041 | **Sugestão ajustável no orçamento interno — decisão técnica solicitada pelo usuário, HIPÓTESE para medidas intermediárias.** | A prévia antes bloqueava toda medida sem preço exato. Agora, quando dois pontos exatos da mesma largura delimitarem a altura, sugerir o maior entre o ponto superior e a progressão de R$ 10,00 por 20 cm iniciados desde o ponto inferior. A equipe pode substituir o valor e escolher as partes. Pontos exatos confirmados prevalecem; a API pública continua exigindo regra configurada. | Pedido do usuário de automatizar o padrão com liberdade de alteração e orientação qualitativa da Tati pelo valor maior. Em 3,50 × 4,00 m, sugere R$ 200,00. O método é uma opção técnica visível, não uma fórmula validada pela Tati; impacta RN-007/RN-009 e CT-017/CT-018. |

## 2026-12-15 — Completar a prévia interna com sugestão de partes

**Origem:** nova captura do usuário mostrando 3,50 × 4,00 m com instalação sugerida em R$ 200,00 e sem total, pois o campo de partes ficou vazio.

| ID | Decisão e status | Regra anterior → nova regra | Motivo / casos afetados |
|---|---|---|---|
| DEC-042 | **Sugerir partes nos pontos confirmados para a prévia interna — HIPÓTESE TÉCNICA AJUSTÁVEL.** | Antes, a equipe precisava preencher partes manualmente mesmo em larguras com quantidades documentadas. A prévia agora sugere partes somente nas larguras exatas da RN-003, associando provisoriamente ×2 à opção usual/menor e ×3 à maior quando informada; em 2,00 m ×2 usa as 2 partes de CT-002. Regras ativas cadastradas mantêm prioridade; a equipe pode alterar a sugestão. | Corrige o bloqueio observado pelo usuário em 3,50 × 4,00 m, cujo total interno estimado passa a R$ 1.500,00 (CT-019). Não promove a associação dos rótulos a regra definitiva nem altera a simulação pública. |

## 2026-12-15 — Validação pela Tati do orçamento de 3,00 × 5,50 m

**Origem:** print da prévia administrativa de 3,00 × 5,50 m enviado pelo usuário à Tati e captura da resposta dela, recebida em 2026-12-15.

| ID | Decisão e status | Regra anterior → nova regra | Motivo / casos afetados |
|---|---|---|---|
| DEC-043 | **R$ 1.875,00 para o orçamento exato de 3,00 × 5,50 m — VALIDADO; instalação de R$ 250,00 no ponto.** | CT-020 antes era hipótese com R$ 250,00 digitados manualmente. Tati repetiu dimensões, linho com microfibra e total, encerrando com “Sim validado”. O print enviado mostrava 2 partes, 12,20 m de consumo, R$ 1.525,00 de cortina, R$ 100,00 de varão de 3,00 m e R$ 250,00 de instalação. Cadastrar o último valor apenas no ponto exato e preservar ajustes por dificuldade local. | Confirmação direta atribuída à Tati. A expressão dela “varão comum com 5,80 m larg” não coincide literalmente com o varão de 3,00 m do print e fica registrada sem nova regra física de varão. Impacta RN-003, RN-007, CT-020 e P-004. |
| DEC-044 | **Restringir sugestões intermediárias antes da altura alta — decisão técnica.** | DEC-041 sugeria entre quaisquer dois pontos da mesma largura. O novo ponto de 3,00 × 5,50 m poderia induzir R$ 250,00 em 3,00 × 4,00 m. A prévia agora só usa a sugestão quando o ponto superior é até 4,50 m; pontos exatos acima disso continuam válidos. | Tati indicou dificuldade e aumento mais forte após aproximadamente 4,50 m, sem fórmula. O limite protege CT-018/CT-020, mas não é regra comercial definitiva. |

## 2026-12-15 — Início do levantamento do trilho de teto

**Origem:** áudios da Tati transcritos pelo usuário, captura das mensagens e fotografia ilustrativa de uma sanca recebidos em 2026-12-15. O usuário pediu levantamento, esclarecimento e documentação antes de desenvolver a modalidade. Nenhuma regra de trilho foi implementada.

| ID | Decisão e status | Regra anterior → nova regra | Motivo / casos afetados |
|---|---|---|---|
| DEC-045 | **Cálculo com inversão no trilho Wave — PARCIALMENTE VALIDADO no exemplo.** | O trilho antes estava PENDENTE. Tati informou 2,10 ou 2,60 m de largura de tecido por metro de trilho, válidos com e sem inversão. Para 2,00 × 2,60 m com menor franzimento e inversão: 4,20 + 0,40 = 4,60 m; linho + microfibra Wave a R$ 130,00/m = R$ 598,00. Citou R$ 30,00 de trilho suíço simples de teto e R$ 80,00 de instalação, mantendo o critério da instalação do varão. | RN-011; CT-021; P-024/P-025/P-027. Os R$ 30,00 não têm unidade/preço total esclarecido; R$ 708,00 é só soma derivada. O acréscimo de R$ 5,00/m não foi generalizado para outros materiais. |
| DEC-046 | **Barras de trilho até 6,00 m inteiras; acima, divisão — PARCIALMENTE VALIDADO.** | Não havia regra de composição do trilho. Tati informou barra inteira até 6,00 m e exemplo de 7,00 m com duas barras de 3,50 m. Prometeu as tabelas dos trilhos. | RN-012; P-025. Não transferir a tabela do varão nem fixar preços ou acessórios antes da tabela própria. |
| DEC-047 | **Espaço de sanca e alternativas de prega — PARCIALMENTE VALIDADO.** | A fala inicial de “mínimo 15 a 20 cm” poderia ser lida como bloqueio de qualquer trilho. Tati esclareceu que o espaço é relevante para a onda Wave e o volume de tecido: numa sanca de 8 cm, o trilho simples de cerca de 3 cm pode ser instalado, mas a Wave não cabe adequadamente; pode-se reduzir tecido ou mudar para prega macho/franzidor. | RN-013; CT-022/CT-023; P-026. A fotografia não tem escala; não definir um limite universal nem preço/cálculo das pregas alternativas. |

## 2026-12-16 — Tabela manuscrita de trilhos e varão suíço

**Origem:** mensagem da Tati confirmando o preço do trilho de 2,00 m e [fotografia da tabela manuscrita](tabela-trilhos-tati-2026-12-16.png) enviada pelo usuário em 2026-12-16.

| ID | Decisão e status | Regra anterior → nova regra | Motivo / casos afetados |
|---|---|---|---|
| DEC-048 | **R$ 30,00 pelo trilho suíço simples de teto completo de 2,00 m — VALIDADO; demais preços legíveis da tabela recebidos.** | DEC-045 deixava aberta a unidade dos R$ 30,00 e DEC-046 aguardava a tabela. Tati confirmou o valor do trilho de 2,00 m e a foto trouxe preços por comprimento para trilho branco de teto, trilho branco de parede com suportes e varão suíço prata de parede. A soma de CT-021 passa a R$ 708,00 **derivados**, ainda não afirmados diretamente por ela. | RN-011/RN-012/RN-014; P-025; CT-021/CT-024. Preços intermediários, acessórios e conjuntos com duas barras continuam pendentes. |
| DEC-049 | **Varão suíço de parede é tabela própria; preço de 3,50 m EM REVISÃO.** | A foto acrescentou uma opção de ferragem distinta do kit cromado de 28 mm de RN-006. A linha de 3,50 m do varão suíço tem algarismo sobrescrito e não pode ser lida com segurança como R$ 330,00 ou R$ 380,00. Não cadastrar esse ponto nem substituir o preço do kit anterior. | RN-006/RN-014; P-028; CT-024. A origem fotografada foi preservada para conferência da Tati. |

## 2026-12-16 — Confirmação do preço sobrescrito e da escolha de tamanho

**Origem:** resposta da Tati encaminhada pelo usuário em 2026-12-16. Ela confirmou **R$ 330,00** para o varão suíço prata de parede de 3,50 m e, sobre a medida intermediária usar a próxima barra da tabela, disse “Isso mesmo sempre arredonda pra cima”.

| ID | Decisão e status | Regra anterior → nova regra | Motivo / casos afetados |
|---|---|---|---|
| DEC-050 | **Varão suíço prata de 3,50 m = R$ 330,00 — VALIDADO.** | DEC-049 mantinha o algarismo sobrescrito EM REVISÃO entre R$ 330,00 e R$ 380,00. A resposta direta da Tati fixa **R$ 330,00**; a leitura alternativa de R$ 380,00 fica **SUBSTITUÍDA**. O contexto de uso dessa ferragem segue P-028. | RN-014; P-028; CT-024. O valor não substitui o kit cromado 28 mm de RN-006. |
| DEC-051 | **Medida intermediária usa a próxima linha maior da tabela — VALIDADO para seleção da ferragem.** | DEC-048/P-025 deixavam a seleção entre comprimentos em aberto. A resposta confirma o arredondamento comercial para cima: um trilho simples de teto de **2,80 m** usa a linha de **3,00 m por R$ 45,00**. | RN-012/RN-014; P-025; CT-025. Não arredondar por isso o tecido, a instalação ou os preços de conjuntos divididos acima de 6,00 m. |

## 2026-12-16 — Exemplo Wave sem inversão de 2,00 × 4,00 m

**Origem:** novo áudio da Tati transcrito e encaminhado pelo usuário em 2026-12-16. A fala cita “trilho de teflon” de R$ 30,00, pergunta se a instalação era R$ 100,00 e calcula R$ 1.326,00 no total.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-052 | **Cálculo de tecido Wave sem inversão em 2,00 × 4,00 m — VALIDADO no exemplo.** | DEC-045/CT-023 deixavam sem método a referência de 5,80 m. Tati esclareceu que são **duas partes de 2,90 m de largura**, pois uma parte não supera o dobro do trilho de 2,00 m. A metragem faturável é **(4,00 + 0,60) × 2 = 9,20 m**; linho + microfibra Wave a R$ 130,00/m = **R$ 1.196,00** de cortina. | RN-011; P-024; CT-023. Os 5,80 m representam a largura disponível para franzir, e 9,20 m o consumo faturável. A fórmula geral fora deste ponto continua parcialmente validada. |
| DEC-053 | **Total narrado de R$ 1.326,00; instalação geral EM REVISÃO.** | A tabela histórica de RN-007 indicava R$ 100,00 para 2,00 m de largura e 3,50–4,50 m de altura, mas essa linha já estava EM REVISÃO após confirmação de **R$ 110,00 em 2,00 × 3,20 m**. Tati voltou a citar R$ 100,00 para 2,00 × 4,00 m como pergunta (“não é?”) e somou **R$ 1.196,00 + R$ 30,00 + R$ 100,00 = R$ 1.326,00**. O nome “trilho de teflon” ainda não foi equiparado ao suíço simples da tabela. | RN-007/RN-011; P-025/P-029; CT-023. Preservar o resultado do exemplo, sem transformar R$ 100,00 em faixa operacional nem repetir consulta isolada de preço. A equipe ajusta a instalação no orçamento concreto. |

## 2026-12-16 — Evitar pergunta de preço isolado no levantamento de trilhos

**Origem:** correção direta do usuário após a sugestão de perguntar novamente à Tati a instalação do exemplo de 2,00 × 4,00 m.

| ID | Decisão e status | Situação anterior → nova direção | Motivo / casos afetados |
|---|---|---|---|
| DEC-054 | **Não consultar a instalação do exemplo medida por medida — VALIDADO como direção de trabalho.** | DEC-053/P-029 antes indicavam pedir esclarecimento pontual dos R$ 100,00. Essa proposta fica **SUBSTITUÍDA**. Registrar que Tati montou o exemplo com R$ 100,00 e total de R$ 1.326,00, enquanto R$ 110,00 já estavam confirmados para 2,00 × 3,20 m. Manter o valor de instalação ajustável para o caso real e concentrar o levantamento no método geral do trilho. | Reitera DEC-035 e o pedido do usuário de não transformar a coleta comercial em pergunta sobre cada preço. Afeta RN-007/RN-011, P-029 e CT-023; não cria fórmula nem preço fixo. |

## 2026-12-16 — Tati confirmou o raciocínio geral da Wave sem inversão

**Origem:** novo áudio da Tati transcrito pelo usuário em resposta à pergunta sobre aplicar o mesmo método de partes de 2,90 m e 0,60 m de acabamento a outras medidas.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-055 | **Estrutura do cálculo Wave sem inversão — VALIDADA; seleção automática de partes PARCIALMENTE VALIDADA.** | DEC-052 havia validado o consumo apenas em 2,00 × 4,00 m. Tati disse que para outras medidas **segue o mesmo raciocínio**: escolher partes de 2,90 m até haver tecido para franzir, considerar 0,60 m de acabamento em cada parte, calcular `(altura + 0,60 m) × partes × preço por metro` e somar trilho e instalação. Repetiu o exemplo com 2 partes, 5,80 m de largura e 9,20 m faturáveis. No trilho Wave, apenas dobrar a largura pode não bastar, ao contrário do ilhós no varão, que pode ficar mais aberto. | RN-011; P-024; CT-023. A fala não escolhe entre as referências anteriores de 2,10/2,60 m por metro de trilho em todas as larguras nem define um limiar numérico único para automatizar partes. Não transferir a flexibilidade do varão para Wave. |

## 2026-12-16 — Significado dos dois franzimentos Wave

**Origem:** nova resposta da Tati transcrita pelo usuário. Ela disse que 2,10 m de tecido por metro de trilho é o “dobro” e 2,60 m é “mais que o dobro”, remetendo a uma foto anterior na conversa dela com o usuário. A foto específica dos franzimentos não foi encaminhada neste registro.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-056 | **2,10 e 2,60 m por metro de trilho são níveis de franzimento — VALIDADO como descrição; escolha operacional PARCIALMENTE VALIDADA.** | DEC-045/DEC-055 tinham os números e os exemplos, mas ainda tratavam seu sentido visual como dúvida. Tati esclareceu: **2,10** é a opção que chama de “dobro” e **2,60** é a opção mais cheia, além do dobro. O termo “dobro” não substitui o fator numérico 2,10 por 2,00. | RN-011; P-024; CT-021/CT-023. A foto poderia ilustrar a apresentação ao cliente, mas não acrescenta por si só preço, fórmula ou critério de seleção por altura/sanca. Não repetir a pergunta sobre o significado das duas opções. |

## 2026-12-17 — Trilho simples de parede e varão suíço para Wave

**Origem:** áudio da Tati transcrito pelo usuário em 2026-12-17, após os exemplos de trilho de teto. Ela pediu opinião sobre disponibilizar o trilho simples de parede em alturas maiores; disse que poderia enviar foto do varão suíço.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-057 | **Duas ferragens de parede usam o método Wave já explicado — VALIDADO para estrutura do cálculo e preços de tabela.** | RN-014 tinha preços do trilho simples branco de parede e do varão suíço prata, mas P-028 não tinha contexto de uso. Tati explicou que ambos são alternativas de parede para a cortina Wave; o trilho é mais fino/discreto e o varão suíço é redondo/mais resistente. Com ou sem inversão, mantém-se o raciocínio de tecido e instalação já descrito; troca-se o preço da ferragem. Em 2,00 m, **R$ 80,00** para trilho simples de parede e **R$ 195,00** para varão suíço. No exemplo de 2,00 × 4,00 m sem inversão, repetiu **9,20 m de consumo** com trilho de parede por R$ 80,00, mais instalação. | RN-011/RN-014/RN-015; P-028; CT-026/CT-027. A fala “4 metros de tecido, mínimo dobro” em 2,00 × 2,60 m é aproximação verbal perante o fator 2,10 de CT-021; preservar P-024 e não trocar a fórmula. |
| DEC-058 | **Limite de altura/peso para trilho simples de parede — EM REVISÃO.** | Antes não havia restrição para a ferragem de parede. Tati propôs que, por volta de **4,00–4,50 m** e especialmente com blackout ou muito tecido, o varão suíço mais resistente seja a opção disponível e o trilho simples de parede talvez desapareça acima de **4,00 m**. Ela pediu opinião; não fixou um limite, capacidade de carga ou condição exata para cada tecido. | RN-015; P-030; CT-028. Consultar a loja sobre uma política simples e configurável antes de bloquear a opção no sistema; não converter a sugestão em regra comercial definitiva. |

## 2026-12-17 — Trilho de parede alto pode exigir avaliação da loja

**Origem:** nova fala da Tati transcrita pelo usuário em 2026-12-17, em resposta à sugestão de limitar o trilho simples de parede a 4,00 m.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-059 | **Sugerir contato com a loja para trilho de parede em casos altos ou pesados — VALIDADO como orientação; gatilho exato PARCIALMENTE VALIDADO.** | DEC-058 registrava a hipótese de ocultar o trilho simples acima de aproximadamente 4,00 m. Tati esclareceu que já instalou esse trilho a cerca de **4,30 m** com cortina fina, sem forro, usando mais suportes. A possibilidade de corte rígido em 4,00 m fica **SUBSTITUÍDA** por orientação de avaliação da loja; não há proibição automática por altura. A quantidade de suportes e o limiar para mostrar o aviso permanecem abertos. | Peso do tecido, reforço da fixação e condições do local mudam a viabilidade, e Tati disse que esses detalhes são difíceis de explicar ao cliente no orçamento. Impacta RN-015, P-030 e CT-028; nenhum preço ou cálculo novo foi informado. |

## 2026-12-17 — Início do levantamento do trilho duplo

**Origem:** novo áudio da Tati transcrito pelo usuário em 2026-12-17. Tati anunciou que enviará a tabela específica do trilho duplo e iniciou um exemplo com inversão, sem concluir a conta.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-060 | **Trilho duplo com camadas separadas — PARCIALMENTE VALIDADO.** | RN-011/RN-015 cobriam trilhos simples com tecido e forro costurados juntos. Tati apresentou a modalidade de **trilho duplo**, geralmente com **blackout reto atrás** e **tecido franzido na frente**, e mencionou a possibilidade de linho com microfibra sem completar a configuração das camadas. Para **2,00 m de trilho e altura até 2,60 m com inversão**, indicou **2,20 m de largura de blackout** e citou mais **0,40 m no cálculo do consumo**, mas não informou a operação completa. A tabela de preço do duplo ainda será enviada. | Abrir regra própria sem transferir a tabela ou o consumo do trilho simples. Os 2,20 m não são um total faturável; faltam metragem de cada camada, preços e instalação. Impacta RN-016, P-031/P-032 e CT-029. |

## 2026-12-17 — Consumo do blackout no trilho duplo com inversão

**Origem:** resposta seguinte da Tati transcrita pelo usuário em 2026-12-17, esclarecendo o exemplo de 2,00 m de trilho duplo.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-061 | **Blackout pronto com 2,20 m e consumo de 2,60 m — VALIDADO no exemplo com inversão.** | DEC-060/P-031 deixavam aberta a operação dos 0,40 m. Tati confirmou que, para **trilho de 2,00 m**, o blackout reto atrás fica **pronto com 2,20 m**, pois igualar ao trilho pode deixar fresta de luz. O **consumo é 2,20 + 0,40 = 2,60 m**. A dúvida sobre a soma nesse ponto fica **SUBSTITUÍDA**; a conta do tecido da frente, os preços e o total continuam pendentes. | Confirmar a distinção entre medida pronta e consumo evita cobrar só 2,20 m ou aplicar a conta da frente ao blackout. Impacta RN-016, P-031 e CT-029; P-032 ainda aguarda a tabela própria. |

## 2026-12-18 — Tabela e orçamento do trilho duplo com inversão

**Origem:** [foto manuscrita da tabela de trilhos duplos](tabela-trilhos-duplos-tati-2026-12-18.png) e mensagem da Tati encaminhadas pelo usuário em 2026-12-18. O usuário informou diretamente que o último preço do varão suíço duplo é **R$ 750,00**.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-062 | **Tabela de três ferragens duplas — VALIDADA nos comprimentos listados.** | P-032/DEC-060 aguardavam a tabela própria. A foto trouxe preços de **2,00 a 6,00 m** para **trilho suíço duplo espaçado de teto**, **trilho suíço duplo espaçado com suportes** e **varão suíço duplo**, transcritos em RN-017. Em 2,00 m, os preços são **R$ 70,00, R$ 95,00 e R$ 290,00**; em 6,00 m, o varão suíço duplo custa **R$ 750,00**, conforme confirmação do usuário. | Usar tabela própria evita misturar preços do trilho simples de RN-014. Seleção de medida intermediária, composição acima de 6,00 m e eventuais acessórios seguem P-032. Impacta RN-017 e CT-030. |
| DEC-063 | **Orçamento de 2,00 × 2,60 m com blackout 70% e linho separados — VALIDADO no exemplo.** | DEC-061 já confirmava blackout **2,20 m pronto / 2,60 m de consumo**. Tati agora informou **R$ 90,00/m** para esse blackout, **4,00 + 0,40 = 4,40 m** de consumo da frente em linho “dobro” a **R$ 85,00/m**, e totais de **R$ 758,00 (teto), R$ 783,00 (parede) e R$ 978,00 (varão suíço duplo)**. Os materiais somam **R$ 608,00**; subtraídos materiais e ferragem, os três totais implicam **R$ 80,00 de instalação**, não declarados separadamente. O texto “0,40cm” foi interpretado como **0,40 m/40 cm** porque só essa unidade reproduz os resultados. | Completa CT-029 sem modificar a referência 2,10 do trilho simples. O exemplo com inversão não define automaticamente o duplo sem inversão nem preços de outros tecidos. Impacta RN-016, P-031/P-032 e CT-029. |

## 2026-12-18 — Correção do franzimento preferido no trilho duplo

**Origem:** resposta da Tati transcrita pelo usuário em 2026-12-18, após pergunta sobre a diferença entre 2,10 por metro no trilho simples e 4,00 m em 2,00 m de trilho duplo.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-064 | **Frente do trilho duplo usa preferencialmente 2,10 ou 2,60 por metro de trilho — VALIDADO; totais corrigidos DERIVADOS.** | DEC-063 registrava **4,00 + 0,40 = 4,40 m de linho** e os totais afirmados de R$ 758,00/R$ 783,00/R$ 978,00. Tati esclareceu que esqueceu o valor exato: no menor franzimento preferido, **2,00 × 2,10 = 4,20 m de tecido**, mais **0,40 m de inversão**, totalizando **4,60 m de consumo**; a opção mais cheia mantém o fator **2,60**. Disse que 4,00 m também funcionariam, mas prefere 2,10 por folga e acabamento. Assim, os 4,40 m ficam **SUBSTITUÍDOS como referência preferida**, sem invalidar os três totais como conta inicial com menos tecido. Com R$ 85,00/m, o linho corrigido custa **R$ 391,00**; mantendo os R$ 80,00 de instalação deduzidos, os novos totais seriam **R$ 775,00/R$ 800,00/R$ 995,00**, não afirmados por ela. | A confirmação elimina a diferença de fator entre os exemplos simples e duplo sem exigir uma terceira opção no sistema. Tati mencionou cortina acabada em cerca de **2,10 m, no máximo 2,20 m**, para trilho de 2,00 m e evitar fresta ao fechar; essa observação não cria margem numérica adicional no consumo. Impacta RN-011/RN-016, P-031 e CT-029. |

## 2026-12-18 — Exemplo de trilho duplo sem inversão

**Origem:** mensagem da Tati transcrita pelo usuário em 2026-12-18, com cálculo de 2,00 × 4,00 m, blackout reto, linho franzido, trilho duplo de teto e total de R$ 1.366,00.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-065 | **Consumo do duplo sem inversão em 2,00 × 4,00 m — VALIDADO no exemplo; instalação deduzida.** | P-031/RN-016 aguardavam o método sem inversão. Tati informou que, para blackout reto pronto com **2,20 m de largura**, uma peça de **2,90 m de largura** gera sobra descartada e é cobrado seu **comprimento inteiro de 4,00 + 0,60 = 4,60 m** a R$ 90,00/m, **R$ 414,00**. O linho da frente usa **duas partes de 2,90 m**, largura total de **5,80 m**, consumo **(4,00 + 0,60) × 2 = 9,20 m** a R$ 85,00/m, **R$ 782,00**. Com trilho duplo de teto de 2,00 m por R$ 70,00 (RN-017), o **total de R$ 1.366,00 afirmado** implica **R$ 100,00 de instalação por diferença**, não ditos separadamente. | O descarte de 0,70 m na largura explica por que o blackout reto não é cobrado proporcionalmente aos 2,20 m úteis. “0,60cm” na mensagem foi interpretado como **0,60 m/60 cm** porque a conta usa 4,60 m. Não generalizar a perda para outras larguras de tecido nem o preço de instalação para outras medidas. Impacta RN-018, P-031 e CT-031. |

## 2026-12-18 — Exemplo alto de 3,00 × 5,00 m e microfibra separada

**Origem:** novo áudio da Tati transcrito pelo usuário em 2026-12-18. A fala mantém a cortina em trilho duplo com blackout atrás e linho na frente, depois apresenta a opção menos frequente de microfibra separada atrás.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-066 | **Blackout em duas partes e linho em três partes em 3,00 × 5,00 m — VALIDADO no exemplo; total PENDENTE.** | DEC-065 cobria apenas 2,00 × 4,00 m sem inversão. Para **3,00 m de largura e 5,00 m de altura**, uma parte de blackout de **2,90 m de largura** é insuficiente para fechar a parte de trás com folga. Tati orientou orçar **duas partes**, consumo **(5,00 + 0,60) × 2 = 11,20 m lineares**, ainda que a confecção possa decidir depois como aproveitar a sobra. Para o linho franzido da frente, escolheu **três partes**, **8,70 m de largura** e **(5,00 + 0,60) × 3 = 16,80 m lineares** para o pé direito alto. Em fixação na parede, sugeriu **varão suíço duplo**; a tabela RN-017 traz **R$ 410,00 em 3,00 m**. Não informou preço de instalação nem total. | Evita cobrar apenas uma peça de blackout por pequena falta de largura e não transforma a solução de produção em desconto automático. Altura, peso e instalação requerem avaliação; a escolha de três partes da frente vale neste exemplo, sem limiar geral. Impacta RN-019, P-031/P-032 e CT-032. |
| DEC-067 | **Microfibra separada exige franzimento atrás — PARCIALMENTE VALIDADO.** | RN-016/RN-018/RN-019 descreviam blackout reto atrás. Tati disse que um **forro de microfibra separado atrás** de voil liso ou linho **não deve ficar reto**: precisa de **pelo menos o dobro de tecido franzido**. A frente pode ter franzimento em dobro ou mais. Não passou exemplo numérico, partes, preço por metro ou total para essa opção. | A estratégia da camada traseira depende do material; não reutilizar o consumo do blackout reto para microfibra nem o preço da peça costurada junto. Impacta RN-020, P-031 e CT-033. |

## 2026-12-18 — Método das partes de microfibra separada

**Origem:** resposta da Tati transcrita pelo usuário em 2026-12-18 à pergunta sobre como calcular a microfibra separada atrás de voil ou linho.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-068 | **Microfibra separada sem inversão segue partes de 2,90 m e altura + 0,60 m — VALIDADO como estrutura; inversão PARCIALMENTE VALIDADA.** | DEC-067 deixava o método da microfibra sem consumo. Tati explicou que, **sem inversão**, as larguras disponíveis são **2,90/5,80/8,70 m...** conforme o número de partes, e que cada parte acrescenta **0,60 m à altura**, dando consumo estrutural **`(altura + 0,60 m) × partes`**. **Com inversão**, orientou a microfibra de trás levemente franzida **“no dobro”** e linho **Wave** na frente. Não deu exemplo numérico para a inversão nem afirmou nesta resposta se o “dobro” da microfibra usa exatamente o fator 2,10 e a margem de 0,40 m. | Resolver a estrutura sem inversão sem inventar quantidade de partes para uma largura ou preço da microfibra. Preservar o cálculo com inversão como parcial até haver fator/margem e preços. Impacta RN-020, P-031 e CT-033. |

## 2026-12-18 — Tabela de preços dos tecidos por sistema

**Origem:** [fotografia manuscrita da Tati](tabela-tecidos-tati-2026-12-18.png) e áudio encaminhados pelo usuário. Ela identificou a coluna esquerda como preço para varão de ilhós e a direita como preço para trilho suíço simples/duplo, de teto/parede, e varão suíço. Pediu um resumo geral para conferir se faltou ensinar algo antes de passar às persianas.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-069 | **Preços de tecidos por metro separados entre ilhós e sistema de trilho — VALIDADO nas linhas legíveis; uma leitura EM REVISÃO.** | RN-005 tinha linho + microfibra a R$ 125,00/m para ilhós; RN-011 tinha a mesma combinação a R$ 130,00/m no trilho; RN-016/RN-018 tinham blackout 70% a R$ 90,00/m e linho a R$ 85,00/m no trilho. A nova foto reúne 12 linhas nas duas colunas e confirma os valores anteriores. Agora também há **R$ 45,00/m para a microfibra no trilho**, que em DEC-067/DEC-068 estava sem preço por metro. A diferença entre colunas varia por combinação, então o antigo entendimento de acréscimo possivelmente universal de R$ 5,00/m fica **SUBSTITUÍDO** pela tabela por material e montagem. A linha do blackout 100% no ilhós parece R$ 115,00/m, mas foi sobrescrita e permanece **EM REVISÃO**; a coluna de trilho mostra R$ 120,00/m. “Linho Flame” a R$ 85,00/m pode corresponder ao “linho” dos exemplos, mas a identificação não foi dita expressamente. | RN-005/RN-016/RN-018/RN-020/RN-021; P-008/P-027/P-031/P-033; CT-029/CT-031/CT-033/CT-034. Preservar a foto e não cadastrar leitura incerta nem somar preço combinado a seus materiais individuais. O resumo em PDF será enviado para conferência da Tati antes da passagem a persianas; a aprovação dele ainda não foi recebida. |

## 2026-12-18 — Correções da Tati após o PDF de conferência

**Origem:** áudio da Tati transcrito pelo usuário após ela ler o [resumo em PDF](resumo-para-tati-varao-e-trilhos.pdf). Na transcrição, ela explicou a rasura no preço do blackout 100% e distinguiu o franzido leve da microfibra traseira da onda Wave da frente. Não confirmou o restante do PDF expressamente nesta fala.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-070 | **Microfibra separada atrás usa dobro exato (×2), sem onda Wave — VALIDADO; margem com inversão PENDENTE.** | DEC-067/DEC-068 descreviam o tecido “no dobro”, mas não distinguiam ×2 de 2,10, e o PDF perguntou se o fator Wave entrava atrás. Tati esclareceu que a microfibra faz **franzido leve em pequenas pregas**, usando deslizante Wave, **sem a onda Wave e sem multiplicar por 2,10**. A referência de largura é **trilho ×2**. Para **2,20 m de trilho × 3,00 m de altura**, 4,40 m teóricos levam a **duas partes de 2,90 m = 5,80 m de tecido efetivamente franzido**, sem descarte como no blackout reto. Pela regra anterior de altura + 0,60 m por parte, o consumo de **7,20 m lineares** e o subtotal de **R$ 324,00 a R$ 45,00/m** são derivados, não totais que ela afirmou. A fala não disse se o acabamento de **0,40 m** se soma ao dobro no caso com inversão. | RN-020, P-031 e CT-033. A alternativa anterior de usar **2,10** também na microfibra de trás fica **SUBSTITUÍDA**; o fator Wave permanece para a frente. Não confundir largura de tecido usada no franzido com metros lineares cobrados nem com sobra descartada do blackout. |
| DEC-071 | **Blackout 100%: R$ 115,00/m no ilhós e R$ 120,00/m no trilho — VALIDADO.** | DEC-069/RN-021 deixavam a leitura da coluna de ilhós **EM REVISÃO** porque a foto estava rasurada. Tati explicou que corrigiu a escrita e confirmou verbalmente **R$ 115,00** no varão de ilhós e **R$ 120,00** no sistema de trilho. A leitura incerta fica **SUBSTITUÍDA** pela confirmação direta. | RN-021, P-008/P-033 e CT-034. A identificação do “linho” a R$ 85,00/m dos exemplos como Linho Flame não foi tratada nessa resposta e continua aberta. |

## 2026-12-18 — Retorno geral após as correções

**Origem:** relato do usuário de que Tati disse **“agora tá certo”** após as correções de preço e franzimento. O relato não especifica se ela conferiu novamente o arquivo PDF atualizado nem reproduz uma resposta explícita sobre os 0,40 m de acabamento da microfibra com inversão.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-072 | **Entendimento corrigido aceito em termos gerais — VALIDADO como retorno; margem da microfibra com inversão ainda PENDENTE.** | DEC-070/DEC-071 registraram as duas correções e deixaram o resumo revisado aguardando retorno. O usuário informou que Tati disse “agora tá certo”. Isso apoia o entendimento corrigido de **dobro exato na microfibra, sem onda Wave**, e dos **R$ 115,00/R$ 120,00 do blackout 100%**; não acrescenta uma conta numérica para a microfibra com inversão nem uma confirmação inequívoca de que o PDF inteiro foi relido. | RN-020/RN-021, P-031, CT-033/CT-034 e o PDF de conferência. Preservar a pergunta sobre a margem no documento até resposta expressa ou exemplo completo; seguir o levantamento sem nova consulta de preços já respondidos. |

## 2026-12-18 — Conferência integral do resumo e manutenção futura dos tecidos

**Origem:** áudio da Tati transcrito pelo usuário. Ela disse que leu o resumo com calma, **“tá tudo, tá tudo ok”**, e não encontrou mais correções. Acrescentou que há tecidos fora da lista, mas prefere avaliar os de baixo estoque no ano seguinte. Perguntou se poderá cadastrar tecidos novos e alterar preços sem depender de João, esclarecendo que não quer controle de estoque.

| ID | Decisão e status | Regra anterior → nova informação | Motivo / casos afetados |
|---|---|---|---|
| DEC-073 | **Resumo de varão e trilhos conferido pela Tati — VALIDADO no conteúdo apresentado.** | DEC-072 tinha apenas o retorno curto “agora tá certo” e não afirmava leitura integral. Tati agora disse expressamente que **leu com calma e estava tudo ok**. Isso valida o resumo corrigido e substitui a incerteza sobre sua conferência geral. A aprovação não fornece uma resposta numérica independente para a pergunta dos **0,40 m na microfibra com inversão** que o próprio PDF ainda apresenta, nem define automaticamente medidas ou combinações não mostradas. | [PDF de conferência](resumo-para-tati-varao-e-trilhos.pdf), RN-001 a RN-021 no recorte resumido, P-031 e CT-033. Preservar a pergunta aberta e os limites dos exemplos, sem pedir à Tati para repetir todo o levantamento. |
| DEC-074 | **Tati quer gerir tecidos e preços no painel, sem controle de estoque — VALIDADO como requisito de operação.** | O painel atual já cadastra Tecidos, Forros e Preços de tecido e forro para o perfil de **varão simples**. Tati perguntou se, após a entrega, conseguirá cadastrar uma novidade e mudar preços por conta própria ou se terá de chamar João. Ela esclareceu que não pretende controlar quantidade de estoque no aplicativo e prefere adiar outros tecidos que estão em baixa. Registrar a autonomia de cadastro/edição para a futura implementação dos **trilhos**, sem afirmar que seu cálculo já está no sistema ou iniciar um módulo de estoque. | RN-022, P-008/P-034 e CT-035; área administrativa existente em `app/Support/CommercialSettings.php` e `routes/web.php`. A resposta à Tati deve distinguir o que o painel já faz hoje do que falta nos trilhos. |

## Como registrar uma próxima resposta

1. Identifique a origem direta: mensagem, áudio transcrito, imagem de tabela ou decisão técnica, com data ou referência disponível.
2. Compare a resposta com a regra e a pendência existentes. Separe fato confirmado, interpretação e hipótese.
3. Atualize [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md), [PENDENCIAS.md](PENDENCIAS.md) e [CASOS_DE_TESTE.md](CASOS_DE_TESTE.md) conforme o impacto.
4. Acrescente uma entrada `DEC-075` em diante aqui. Se houver mudança, registre expressamente o texto ou comportamento anterior, o novo, o motivo e os casos afetados. Marque a regra antiga como **SUBSTITUÍDO** ou **EM REVISÃO** sem removê-la silenciosamente.
5. Resuma ao usuário o que mudou, o que continua aberto e, se útil, proponha uma mensagem curta para validar dúvidas restantes com a Tati.
