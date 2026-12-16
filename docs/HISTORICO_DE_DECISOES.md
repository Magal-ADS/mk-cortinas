# Histórico de decisões comerciais e técnicas

Atualizado em: 2026-12-16. Entradas novas devem ser **acrescentadas**; não apague decisões substituídas. Para cada mudança, informe regra anterior, nova regra, origem, motivo e casos de teste afetados.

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

## Como registrar uma próxima resposta

1. Identifique a origem direta: mensagem, áudio transcrito, imagem de tabela ou decisão técnica, com data ou referência disponível.
2. Compare a resposta com a regra e a pendência existentes. Separe fato confirmado, interpretação e hipótese.
3. Atualize [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md), [PENDENCIAS.md](PENDENCIAS.md) e [CASOS_DE_TESTE.md](CASOS_DE_TESTE.md) conforme o impacto.
4. Acrescente uma entrada `DEC-057` em diante aqui. Se houver mudança, registre expressamente o texto ou comportamento anterior, o novo, o motivo e os casos afetados. Marque a regra antiga como **SUBSTITUÍDO** ou **EM REVISÃO** sem removê-la silenciosamente.
5. Resuma ao usuário o que mudou, o que continua aberto e, se útil, proponha uma mensagem curta para validar dúvidas restantes com a Tati.
