# Atualização 06 — Configurações comerciais

Status: Em andamento
Data: 2026-12-11
Commit principal: `6abcc36`

## Objetivo

Permitir configurar no painel os valores de instalação e visita técnica já previstos no cálculo demonstrativo, enquanto a loja define a regra comercial real.

## Decisões

- O preço base e o método demonstrativo já são editáveis por produto. Os serviços continuarão associados ao produto até a loja definir se devem ser gerais ou específicos.
- Serviço sem valor cadastrado não será cobrado nem exibido como opção no simulador. Valor zero representa serviço oferecido sem cobrança.
- A escolha opcional dos serviços permanece provisória, conforme a etapa 03.

## O que foi implementado

- Campos opcionais de instalação e visita técnica na edição de produtos, com valores em reais e conversão para centavos no backend.
- Validação de valores monetários, inclusive rejeição de negativos e de mais de duas casas decimais.
- Campo vazio remove o serviço do simulador; zero mantém o serviço disponível sem cobrança.
- Testes cobrindo cadastro, impacto no orçamento, remoção de cobrança e entradas inválidas.

## Verificações realizadas

Os 14 testes específicos do painel passaram com 85 assertions. A suíte completa passou com 35 testes e 152 assertions; Pint e o build do Vite passaram. O Docker foi reconstruído e iniciado com o PostgreSQL persistente; `/up`, o login administrativo e a vitrine responderam 200.

## Pendências

Confirmar fórmula real, política de cobrança e escolha dos serviços com a loja. O recorte configurável está pronto para avaliação do usuário.

Em 2026-12-11 o usuário enviou uma consolidação detalhada das regras da Tati e determinou uma rodada **somente de documentação**. A referência comercial passou a ser `docs/REGRAS_DE_NEGOCIO.md`; não houve alteração funcional nesta rodada. As diferenças do simulador demonstrativo estão em `docs/PENDENCIAS.md`.

Depois, no mesmo dia, a Tati forneceu uma tabela de instalação. Os valores foram registrados em RN-007 e CT-005, com limites intermediários e a divergência de 3,00 × 3,00 m ainda pendentes. Nenhuma funcionalidade foi implementada nesta atualização documental.

Em seguida, três respostas adicionais da Tati foram incorporadas às RN-001 a RN-004 e RN-006. Confirmaram ×2 usual, ×3 para mais franzimento, tamanho comercial superior de varão para medidas intermediárias e duas barras de 2,50 m no exemplo de 5,00 m. As larguras 10,80/13,60 m recebidas para tecido divergem dos múltiplos de 2,90 m e aguardam esclarecimento. A documentação, as pendências, os casos e o histórico foram atualizados; a instalação continua com as dúvidas anteriores e nenhuma funcionalidade foi implementada nesta rodada.

Na resposta seguinte, a Tati confirmou que 10,80/13,60 m eram erros; os valores foram corrigidos para 11,60/14,50 m. Com a autorização do MVP, criamos as tabelas configuráveis usadas pelo primeiro motor real. **O cadastro dessas tabelas no painel ainda não foi implementado**: é o próximo incremento desta etapa. Os campos opcionais antigos de instalação e visita continuam exclusivos do produto demonstrativo e não determinam a regra da modalidade real.

## Incremento do painel comercial — 2026-12-14

O usuário autorizou desenvolver o cadastro das tabelas já usadas pelo motor e continuar depois as perguntas com a Tati. Foram criadas telas protegidas para perfis de cálculo, tecidos, forros, preços combinados por metro, opções de franzimento, faixas de partes, modelos e preços de varão e faixas de instalação. Valores em reais são convertidos para centavos no backend. Há edição e desativação; não há exclusão de registros comerciais.

O cadastro rejeita novas faixas ativas sobrepostas de partes no mesmo franzimento e de instalação no mesmo perfil, além de combinações duplicadas de materiais e múltiplas opções padrão ativas. Tecidos e forros desativados deixam de aparecer na vitrine. Nenhuma faixa ambígua ou preço comercial foi inserido automaticamente. O motor continua exigindo uma única faixa válida e pedindo confirmação manual quando falta configuração.

Verificações: 4 testes específicos do novo painel passaram com 72 assertions; a suíte completa passou com 44 testes e 263 assertions. Laravel Pint, `npm run build` e `git diff --check` passaram. O fluxo testado cadastra as tabelas pelo painel e reproduz CT-001 com total de R$ 710,00, sem revelar o preço individual da instalação na resposta pública. As imagens locais do Docker foram reconstruídas, os serviços ficaram saudáveis e `/up` respondeu HTTP 200; o acesso anônimo ao painel redirecionou para login.

Pendente: avaliação do usuário na interface, cadastro de dados reais confirmados pela loja e respostas comerciais para cobrir as demais medidas. A etapa permanece em andamento até a confirmação do usuário.

## Carga dos dados confirmados — 2026-12-14

Após o usuário observar que as tabelas estavam vazias, foi criada uma carga explícita e idempotente dos dados já confirmados pela Tati. Ela vincula um modelo e produto interno inativo à modalidade de ilhós tradicional com varão simples, com linho + microfibra a R$ 125,00/m, perfil de cálculo, opções ×2/×3 com nomes provisórios, tabela de varão cromado 28 mm e pontos exatos de instalação sem conflito. O preço base de R$ 0,00 e os limites do produto são preenchimentos técnicos de campos antigos, sem validade comercial; o produto não tem cores ou fotos e permanece fora da vitrine.

A carga não associa as faixas de partes aos multiplicadores enquanto o nome e a correspondência com “pouco/bem franzida” estiverem em revisão. Também não cadastra a instalação conflitante de 3,00 × 3,00 m nem transforma linhas ambíguas da tabela em intervalos. Reexecutá-la não sobrescreve alterações feitas no painel. O teste específico passou com 2 testes e 20 assertions; CT-001 calculou R$ 710,00 com os registros carregados. CT-002 segue coberto pelo teste do motor com duas partes configuradas explicitamente.

A carga foi executada no PostgreSQL local em 2026-12-14. A consulta posterior confirmou 1 perfil, 1 combinação, 2 opções de franzimento, 8 preços de varão e 11 pontos exatos de instalação; a tabela de partes permanece vazia. A suíte completa passou com 46 testes e 283 assertions, e o Docker respondeu HTTP 200 em `/up`.

## Nova resposta da Tati sobre instalação — 2026-12-14

Origem: transcrição de áudio atribuída à Tati e enviada pelo usuário em 2026-12-14; o arquivo e a data do áudio original não foram fornecidos. A resposta confirmou R$ 100,00 para 2,00 × 3,10 m, R$ 450,00 para 5,00 × 5,00 m e esclareceu que a largura mencionada para a faixa de R$ 450,00 é de 5 a 6 m. Esses dois pontos exatos foram acrescentados à carga e ao PostgreSQL local.

O registro antigo de 2,00 × 3,20 m = R$ 90,00, vindo da tabela anterior, entrou **EM REVISÃO** e foi desativado no banco local: a nova fala sugere acréscimo de R$ 10,00 sobre os R$ 100,00 de 3,10 m, mas não fornece total inequívoco nem concilia “cada 20 cm” com o intervalo de 10 cm entre 3,10 e 3,20 m. O seeder não cria mais esse ponto em novos bancos. A passagem a partir de 4,00 m e os limites da faixa de R$ 450,00 continuam pendentes. CT-001/CT-002 não foram alterados; a divergência de 3,00 × 3,00 m também continua aberta.

Verificações após a atualização: 46 testes e 286 assertions passaram; Laravel Pint e `git diff --check` passaram. O PostgreSQL local contém 12 pontos ativos e o registro conflitante de 2,00 × 3,20 m desativado. `/up` respondeu HTTP 200.

## Resposta complementar sobre instalação — 2026-12-14

Origem: respostas atribuídas à Tati e transcritas pelo usuário em 2026-12-14; data e arquivo do áudio original não informados. Tati confirmou **3,00 × 3,00 m = R$ 100,00** para instalação. Os R$ 150,00 da tabela anterior ficam substituídos somente nesse ponto; a antiga faixa de 3,00 a 4,00 m de altura permanece em revisão. A fala sobre **3,00 × 3,50 m** e acréscimos de R$ 10,00 a cada 20 cm indica aumento, mas não fixa todos os valores ou limites. O “sim” para a pergunta com duas alternativas em **2,00 × 3,20 m** não resolveu o conflito entre R$ 90,00 e R$ 110,00. A faixa de R$ 450,00 continua sem limite de altura confirmado. RN-007, P-004/P-014/P-015/P-021, CT-005/CT-013 e DEC-029 registram a interpretação e as fontes preservadas.

O novo ponto confirmado foi acrescentado ao `ConfirmedCurtainSettingsSeeder` e carregado no PostgreSQL local como registro exato ativo. A carga continua idempotente e não sobrescreve edições administrativas. O produto permanece inativo, e nenhuma faixa foi extrapolada. Os 2 testes específicos da carga passaram com 23 assertions; Laravel Pint e `git diff --check` passaram. Após reconstruir a imagem local, a consulta ao PostgreSQL confirmou **3,00 × 3,00 m = R$ 100,00**, 13 pontos exatos ativos e nenhum ponto ativo para 2,00 × 3,20 m. A etapa continua em andamento, sujeita à avaliação do usuário e às respostas comerciais pendentes.

## Confirmação de dois preços de instalação — 2026-12-14

Origem: resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados. Ela confirmou expressamente **2,00 × 3,20 m = R$ 110,00** e **3,00 × 3,50 m = R$ 120,00**. Esses dois valores substituem os antigos R$ 90,00 e R$ 150,00 somente nos respectivos pontos exatos. A Tati reiterou acréscimo de R$ 10,00 por 20 cm de altura até “quatro, cinco metros” e um aumento maior depois. A fala não define se o limite é 4,50 m ou uma aproximação entre 4,00 e 5,00 m, nem o ponto inicial, a abrangência por largura, o tratamento de frações de 20 cm ou o valor do aumento posterior. A linha antiga de 2,00 m × 3,50 a 4,50 m por R$ 100,00 está em revisão. RN-007, P-004/P-014/P-021, CT-014 e DEC-030 registram os pontos e a divergência; a faixa de R$ 450,00 continua sem limite superior confirmado.

Os dois pontos exatos foram acrescentados ao `ConfirmedCurtainSettingsSeeder`, sem gerar faixas automáticas. No PostgreSQL local, o antigo registro inativo de 2,00 × 3,20 m por R$ 90,00 foi atualizado para R$ 110,00 e reativado; a origem antiga permanece no histórico documental. O ponto 3,00 × 3,50 m foi criado pela carga. Os 2 testes específicos passaram com 25 assertions; Laravel Pint passou. Após reconstruir o serviço local, a consulta ao PostgreSQL confirmou os dois valores, 15 pontos ativos e nenhum registro de R$ 90,00 em 2,00 × 3,20 m. `/up` respondeu HTTP 200. A etapa segue em andamento.

## Nova fala sobre 2,00 × 3,00 m e cidades — 2026-12-14

Origem: resposta atribuída à Tati e transcrita pelo usuário em 2026-12-14; data e arquivo do áudio original não informados. Na mesma fala, Tati começou com **2,00 × 3,00 m = R$ 90,00**, valor do orçamento CT-002, e depois se corrigiu para **R$ 100,00**. O total anterior de **R$ 1.070,00** entrou **EM REVISÃO**, preservado como histórico. O ponto de 2,00 × 3,00 m foi removido da carga futura e seu registro local de R$ 90,00 foi desativado, sem escolher um novo preço antes da reconfirmação. CT-001 não foi afetado.

Tati pediu “instalação cortesia” para “Rio Preto”, Mirassol e “Badivacite”, e consulta à tabela de deslocamento para demais cidades, citando Cedral e Catanduva. A terceira cidade provavelmente é Bady Bassitt, mas a grafia precisa ser confirmada com a loja. A fala não esclarece se a cortesia é da mão de obra, do deslocamento ou apenas a forma de comunicar a instalação incluída no total; a tabela de deslocamento não foi fornecida. RN-007, RN-009, RN-010, P-022/P-023, CT-015 e DEC-031/DEC-032 registram as mudanças e dúvidas. Não houve implementação de política geográfica nem alteração da apresentação pública.

Os 2 testes específicos da carga passaram com 26 assertions; Laravel Pint passou. No PostgreSQL local, **2,00 × 3,00 m** aparece com R$ 90,00 **inativo**, enquanto **2,00 × 3,10 m = R$ 100,00** e **2,00 × 3,20 m = R$ 110,00** seguem ativos. O serviço local foi reconstruído e `/up` respondeu HTTP 200. A etapa continua em andamento.

## Revisão da autocorreção e das perguntas pendentes — 2026-12-14

Ao revisar a fala completa após pergunta do usuário, a frase final da Tati — “dois por três é cem, né? É isso aí” — foi tomada como correção inequívoca do preço de **2,00 × 3,00 m para R$ 100,00**. O valor antigo de R$ 90,00 e o total de CT-002 de R$ 1.070,00 ficam **SUBSTITUÍDOS** para o ponto exato, preservados no histórico. Com os demais componentes de CT-002, o novo total é **R$ 1.080,00, derivado**; a Tati não pronunciou esse total. A carga e o teste do orçamento foram atualizados. A política por cidades e deslocamento foi **adiada por direção do usuário**: permanece documentada, sem ação ou pergunta nesta etapa.

Revisão das dúvidas que ainda afetam o cálculo da primeira modalidade: limites e opções da tabela de partes (P-001/P-018), correspondência dos nomes de franzimento com ×2/×3 (P-002/P-019), critérios para faixas de instalação entre pontos confirmados e acima de aproximadamente 4,50 m (P-004/P-014/P-021), conflito da antiga linha de 2,00 m × 3,50 a 4,50 m por R$ 100,00, e limites da faixa de R$ 450,00 (P-015). Outros temas permanecem no levantamento, como tipos de varão, limites aceitos, materiais e visita técnica; não são necessários para esclarecer os dois preços exatos desta rodada. Antes de enviar novas perguntas à Tati, priorizar exemplos concretos e evitar pedir uma fórmula geral de instalação sem uma tabela fechada.

Verificações: os testes específicos da carga e do cálculo passaram com 7 testes e 65 assertions; Laravel Pint passou. O PostgreSQL local confirmou **2,00 × 3,00 m = R$ 100,00 ativo**, além de R$ 100,00 em 3,10 m e R$ 110,00 em 3,20 m. O serviço local foi reconstruído e `/up` respondeu HTTP 200.

## Direção sobre o levantamento restante — 2026-12-14

O usuário rejeitou a sugestão de pedir à Tati preços isolados para cada medida. A recomendação anterior de priorizar novos exemplos individuais fica **SUBSTITUÍDA**. Os pontos já confirmados continuam cadastrados; combinações sem regra válida seguem pedindo confirmação manual conforme DEC-025. Para ampliar a cobertura automática, solicitar **uma tabela consolidada de instalação e uma tabela de partes, caso a loja já as utilize**. Se não houver tabelas fechadas, manter as lacunas em confirmação manual, sem repetir perguntas por dimensão. A política por cidades permanece adiada.

## Favicon da loja — 2026-12-14

Por pedido do usuário, a logo oficial já presente em `public/images/logo.jpg` passou a ser o favicon da vitrine, da página de produto, do login e do layout administrativo. Foram acrescentados links `rel="icon"` nos quatro documentos Blade; nenhuma imagem ou dependência foi alterada. `php artisan view:cache --no-interaction` e `git diff --check` passaram. Após reconstruir o serviço local, as páginas inicial e de login renderizaram o link do favicon, e a imagem respondeu HTTP 200 com `Content-Type: image/jpeg`.

## Esclarecimento sobre as tabelas existentes — 2026-12-14

O usuário encaminhou a fala exata da Tati: ela não possui outra tabela consolidada e se referiu às duas que já havia enviado, de varão e instalação. A proposta condicional de solicitar mais tabelas em DEC-035 fica substituída por DEC-036. Não há novo preço nem limite confirmado nesta fala. Os pontos exatos cadastrados permanecem; medidas sem regra válida continuam em confirmação manual da loja. Não pedir à Tati que monte outra tabela nem repetir perguntas de preço medida por medida. A documentação comercial e o status foram atualizados; nenhuma mudança de código ou nova verificação funcional foi necessária.

## Resumo para conferência da Tati — 2026-12-14

Por pedido do usuário, foi preparado `docs/resumo-para-tati-varao-simples.pdf`, com duas páginas em linguagem simples e a marca da loja. O documento resume somente a cortina de ilhós com varão simples: cálculo de tecido, pontos confirmados de partes, tabela do kit cromado de 28 mm, valores de instalação por medida exata e a referência de R$ 350,00 da tabela original. As correções posteriores substituem os preços antigos nos pontos exatos, e medidas sem preço seguro ficam para confirmação da loja. O trilho aparece apenas como próximo assunto, sem regra presumida. O PDF não altera a fonte comercial em `docs/` nem substitui a resposta da Tati; aguarda envio e validação pelo usuário. Verificações: PDF A4 com duas páginas, extração de texto e inspeção visual das páginas.

Após revisão do usuário, o texto do PDF foi reescrito em primeira pessoa do singular para refletir a conversa direta entre João e Tati. Título, apresentação, explicações e encerramento agora usam “eu”, “me” e verbos no singular. A tabela e os valores não mudaram. O PDF foi gerado novamente e conferido por extração de texto e inspeção visual; continua com duas páginas A4.

## Validação do resumo pela Tati — 2026-12-15

Origem: relato do usuário de que Tati leu o PDF em primeira pessoa e disse que o conteúdo estava “completamente certo”. A validação se limita ao conteúdo do documento: cálculo do tecido, opções de partes nas larguras listadas, exemplo de material, tabela e exemplos do varão cromado, quinze preços de instalação por medida exata, referência de R$ 350,00 e apresentação da instalação no total. Não surgiram preços ou limites novos para medidas intermediárias; a confirmação manual permanece. Tati anunciou uma explicação sobre trilho, diferente de varão, que o usuário encaminhará depois. O levantamento do trilho deve começar pelo relato dela, sem reutilizar fórmulas do varão. A etapa 06 permanece parcial até a avaliação do painel pelo usuário e o fechamento de seus demais itens.

Verificações antes do commit: Laravel Pint passou; 25 testes direcionados ao painel comercial, carga dos pontos confirmados, cálculo real e catálogo passaram com 222 assertions; `git diff --check` passou. Os dados comerciais não foram alterados nesta validação documental.

## Montagem interna de orçamento — 2026-12-15

Durante o teste manual, o usuário apontou que o painel permite cadastrar produtos e regras, mas não oferece uma tela para montar o orçamento de um cliente. Foi acrescentada a esta etapa uma prévia interna protegida para a modalidade real, usando o motor existente e permitindo calcular mesmo com o produto ainda inativo na vitrine. O administrador verá o detalhamento, inclusive o preço da instalação; o resumo para o cliente manterá apenas “Instalação inclusa” e o total. Falta de regra válida continuará pedindo confirmação manual, sem inventar valor. Este incremento não salva histórico ou clientes e não define novos preços comerciais. Origem e comportamento esperado: DEC-038, G-007 e CT-017.

Implementação: `AdminQuoteController` e `CalculateAdminQuoteRequest` coordenam a prévia e validam produto/opções do mesmo perfil. A view `admin/quotes/index.blade.php` mostra o formulário, resultado detalhado para a equipe e resumo para o cliente. O menu e o início do painel agora levam a **Orçamentos**. A modalidade real pode ser calculada internamente antes de publicar o produto e sem exigir cor ainda não cadastrada. O cálculo reutiliza `CurtainQuoteCalculator` e não persiste a simulação. O teste `AdminQuoteTest` cobre acesso, CT-001, ocultação do preço individual no resumo para o cliente e confirmação manual quando falta regra de partes.

Verificações até aqui: Laravel Pint passou; os 12 testes direcionados à prévia administrativa, ao motor real e ao painel comercial passaram com 133 assertions. A tela administrativa ainda precisa ser conferida pelo usuário no ambiente local após a reconstrução dos contêineres.

Os contêineres locais foram reconstruídos com o novo Blade e os assets do Vite. A rota `GET /admin/quotes` está registrada no contêiner, redireciona visitantes sem login para a tela de acesso, e `/up` respondeu HTTP 200. `php artisan view:cache --no-interaction` e `git diff --check` passaram. A avaliação visual e de uso pelo usuário continua pendente.

Ao testar a prévia, o usuário mostrou 3,50 × 4,00 m com franzimento ×2 e não entendeu a mensagem genérica de confirmação manual. O cadastro atual não tem uma regra de partes para essa opção e largura nem instalação para a medida exata. A tela administrativa passará a listar esses motivos, sem calcular um total ou mostrar detalhes internos na API pública. A origem e o caso estão em DEC-039, G-008 e CT-017.

Implementação: `CurtainQuoteCalculator` retorna os motivos internos de falta ou conflito de perfil, material, franzimento, partes, varão e instalação, podendo apontar mais de um motivo na mesma tentativa. `AdminQuoteController` os converte em frases com as medidas informadas; a view lista essas frases para a equipe. `ProductQuoteController` continua devolvendo somente a mensagem pública genérica. Os 8 testes direcionados à prévia e ao motor passaram com 67 assertions, incluindo os dois motivos para 3,50 × 4,00 m e a ausência dos códigos internos na resposta pública.

Após a reconstrução dos contêineres, o serviço web local ficou saudável e `/up` respondeu HTTP 200. `php artisan view:cache --no-interaction` e `git diff --check` passaram. A avaliação visual da mensagem atualizada pelo usuário continua pendente.

## Preferir o maior valor plausível na prévia interna — 2026-12-15

Origem: áudio da Tati transcrito pelo usuário. Ela prefere considerar o maior valor de instalação em orçamento remoto porque acesso, esforço e fixação podem aumentar o custo do Renato; depois pode negociar desconto. Reconheceu a contradição entre a progressão de R$ 10,00 por 20 cm e alguns pontos da tabela. O exemplo de R$ 200,00 para 3,00 × 4,00 m foi uma cobrança praticada em determinada situação, não preço fixo. RN-007, CT-018 e DEC-040 preservam essa distinção.

Por pedido anterior do usuário de automatizar o padrão com liberdade de ajuste, a prévia interna agora usa uma sugestão técnica quando dois pontos exatos da mesma largura delimitam a altura: considera o maior entre o preço do ponto superior e a progressão desde o inferior. Em 3,50 × 4,00 m, sugere R$ 200,00, editáveis. A equipe também pode informar partes do tecido para calcular o total; a correspondência automática com os rótulos provisórios de franzimento continua pendente. Pontos exatos mantêm prioridade, e a resposta pública não usa essas sugestões. DEC-041 registra a decisão técnica, que não se apresenta como fórmula validada pela Tati.

Verificações: 9 testes direcionados à prévia e ao motor passaram com 80 assertions; Laravel Pint, compilação das views e `git diff --check` passaram. Os contêineres locais foram reconstruídos e `/up` respondeu HTTP 200. A equipe ainda deve avaliar o valor sugerido e a escolha de partes na tela.

## Correção da prévia sem total — 2026-12-15

O usuário testou 3,50 × 4,00 m e mostrou que, mesmo com R$ 200,00 de instalação sugeridos, o orçamento continuava sem total porque a quantidade de partes permanecia vazia. A prévia interna agora sugere partes nas larguras exatas documentadas, usando as opções provisórias ×2/×3 somente como orientação ajustável. Em 3,50 m com ×2, sugere 2 partes; combinadas com a instalação sugerida, o total interno estimado é R$ 1.500,00. Uma regra ativa cadastrada prevalece sobre a sugestão, e a equipe pode alterar ambos os valores. A sugestão não é usada no cálculo público. RN-004, CT-019 e DEC-042 registram o limite da inferência.

Verificações direcionadas: 10 testes passaram com 87 assertions, cobrindo o total de 3,50 × 4,00 m, os ajustes e a prioridade da regra ativa.

Após Laravel Pint, as 10 verificações direcionadas continuaram passando com 87 assertions. As views compilaram, `git diff --check` passou, os contêineres foram reconstruídos e `/up` respondeu HTTP 200. A avaliação visual da prévia corrigida pelo usuário segue pendente.

O usuário também mostrou uma simulação de **3,00 × 5,50 m**: 2 partes sugeridas, instalação de **R$ 250,00 digitada manualmente**, cortina de R$ 1.525,00, varão de R$ 100,00 e total aritmético de R$ 1.875,00. O cenário foi registrado em CT-020 como **NÃO VALIDADO COMERCIALMENTE**; aguarda resposta da Tati sobre partes e instalação. Esse print não demonstra que o sistema saiba sugerir automaticamente a instalação nessa altura.

## Tati validou o orçamento de 3,00 × 5,50 m — 2026-12-15

Origem: captura da conversa enviada pelo usuário. Tati repetiu as medidas, linho com forro de microfibra e o total de **R$ 1.875,00**, concluindo “Sim validado”. O print que ela recebeu continha **2 partes, 12,20 m de consumo, R$ 1.525,00 de cortina, R$ 100,00 de varão comercial de 3,00 m e R$ 250,00 de instalação**. CT-020 passou de hipótese a **VALIDADO no orçamento exato**; RN-007 e DEC-043 registram a instalação nesse ponto. A fala “varão comum com 5,80 m larg” não coincide literalmente com o varão do print; permanece registrada como ambígua e não altera a regra do varão.

O seeder de pontos confirmados recebeu **3,00 × 5,50 m = R$ 250,00**, mantendo o cadastro idempotente. A sugestão administrativa foi limitada a pontos superiores até aproximadamente 4,50 m para que esse ponto alto não passe a sugerir R$ 250,00 em 3,00 × 4,00 m. O limite é proteção técnica, não regra comercial da Tati (DEC-044). Os 12 testes direcionados à carga e aos orçamentos passaram com 118 assertions.

Após Laravel Pint, os 12 testes direcionados continuaram passando com 118 assertions; views compilaram e `git diff --check` passou. A imagem local foi reconstruída, o seeder foi executado no PostgreSQL do Docker e a leitura do banco confirmou o ponto ativo **300 × 550 cm = 25000 centavos**. O serviço web ficou saudável e `/up` respondeu HTTP 200. A etapa 06 continua parcial, aguardando avaliação do usuário e as demais regras comerciais.

## Início do levantamento do trilho de teto — 2026-12-15

Origem: transcrições de áudios da Tati, captura das mensagens e fotografia ilustrativa de uma sanca encaminhadas pelo usuário. Ele orientou levantar, esclarecer e documentar o trilho **antes de desenvolver**. RN-011 a RN-013, P-024 a P-027, CT-021 a CT-023 e DEC-045 a DEC-047 registram o primeiro recorte.

Para inversão com altura de 2,60 m e menor franzimento, Tati exemplificou trilho de 2,00 m → 4,20 m de largura de tecido + 0,40 m de margem = 4,60 m faturáveis; linho + microfibra Wave a R$ 130,00/m = R$ 598,00. Ela citou R$ 30,00 de trilho suíço simples de teto e R$ 80,00 de instalação, sem afirmar um total nem esclarecer a unidade do preço do trilho. As referências 2,10/2,60 m de tecido por metro de trilho valem, segundo ela, com e sem inversão; o método faturável sem inversão ainda não foi exemplificado. Barras inteiras podem chegar a 6,00 m; 7,00 m foi exemplificado com duas de 3,50 m. A tabela de trilhos foi prometida e ainda não recebida.

Sobre a sanca, Tati esclareceu que a recomendação de 15 a 20 cm se relaciona à prega Wave e a mais tecido; um trilho simples de cerca de 3 cm pode ser instalado num vão de 8 cm com outra prega ou menor volume de tecido. A fotografia não fornece uma medida física verificável. Prega macho e franzidor foram mencionados sem cálculo/preço. Nenhum código ou dado comercial do trilho foi alterado nesta rodada; a etapa segue parcial.

## Tabela de trilhos recebida — 2026-12-16

Tati confirmou por mensagem que **R$ 30,00 é o preço do trilho suíço simples de teto completo de 2,00 m** e enviou uma fotografia manuscrita. A imagem foi preservada em `docs/tabela-trilhos-tati-2026-12-16.png`. RN-014 e CT-024 transcrevem os preços legíveis de três categorias distintas: trilho simples branco de teto, trilho simples branco de parede com suportes e varão suíço prata de parede. A linha de 3,50 m do varão suíço contém um algarismo sobrescrito e ficou **EM REVISÃO**, sem preço fixado. DEC-048/DEC-049 preservam a confirmação, o contexto anterior e essa pendência.

Com o valor do trilho de 2,00 m confirmado como total da barra, o exemplo CT-021 soma **R$ 708,00 derivados** (R$ 598,00 de cortina + R$ 30,00 de trilho + R$ 80,00 de instalação). Tati ainda não afirmou o total. Para concluir o levantamento, faltam a seleção de comprimentos intermediários, o preço de conjuntos acima de 6,00 m, o método sem inversão e os tipos de prega em sanca estreita (P-024 a P-028). Nenhuma tabela de trilho foi implementada no sistema nesta rodada.

Verificação documental: a cópia preservada da fotografia é idêntica ao arquivo recebido; `git diff --check` passou. Não houve alteração de código nem execução de testes nesta rodada de levantamento.

## Confirmação do valor e seleção do tamanho do trilho — 2026-12-16

Origem: nova resposta da Tati encaminhada pelo usuário. A linha sobrescrita do **varão suíço prata de parede de 3,50 m é R$ 330,00**; os R$ 380,00 eram apenas uma leitura possível da foto e ficaram substituídos. Para medida entre os comprimentos da tabela, Tati confirmou: **“Isso mesmo sempre arredonda pra cima”**. Assim, 2,80 m de trilho suíço simples de teto usa o tamanho comercial de 3,00 m e o preço de **R$ 45,00**, sem mudar a largura usada no cálculo do tecido. RN-012/RN-014, P-025/P-028, CT-024/CT-025 e DEC-050/DEC-051 foram atualizados.

Continuam pendentes o cálculo sem inversão, a composição/preço final de trilhos acima de 6,00 m e as alternativas de prega para sanca estreita. Nenhuma regra de trilho foi implementada no sistema nesta resposta; a etapa permanece parcial.

Verificação desta atualização documental: `git diff --check` passou. Não foram executados testes porque não houve alteração de código.

## Exemplo Wave sem inversão recebido — 2026-12-16

Origem: áudio da Tati transcrito pelo usuário. Para cortina em fita Wave de **2,00 × 4,00 m sem inversão**, a largura de tecido precisa superar os 4,00 m do dobro do trilho. Duas partes de 2,90 m oferecem **5,80 m de largura para franzir**. O consumo faturável é **(4,00 + 0,60) × 2 = 9,20 m**; linho + microfibra Wave a R$ 130,00/m resulta em **R$ 1.196,00 de cortina**. RN-011, P-024, CT-023 e DEC-052 registram esse cálculo no exemplo exato.

Tati acrescentou R$ 30,00 por um trilho que chamou de “teflon” e R$ 100,00 de instalação, chegando a **R$ 1.326,00**. A soma está correta, mas ela perguntou se a instalação era R$ 100,00; o preço conflita com **2,00 × 3,20 m = R$ 110,00** confirmado anteriormente e com sua preferência pelo valor maior em orçamento remoto. A equivalência entre os nomes de trilho também não foi afirmada. RN-007/RN-011, P-025/P-029, CT-023 e DEC-053 preservam a divergência. Não foi cadastrado preço de instalação nem implementado cálculo de trilho; a etapa continua parcial.

Após a sugestão de perguntar novamente o preço de instalação desse exemplo, o usuário reiterou que **não quer consultar cada valor isoladamente**. A proposta de pergunta foi retirada. Os **R$ 1.326,00** permanecem como total do exemplo narrado pela Tati; os R$ 100,00 usados nessa conta não viram faixa geral de instalação. RN-007/RN-011, P-029, CT-023 e DEC-054 registram a direção. O levantamento segue no método do trilho, e a instalação continua ajustável no orçamento concreto.

## Método Wave sem inversão confirmado para outras medidas — 2026-12-16

Origem: novo áudio da Tati transcrito pelo usuário. Em resposta à pergunta sobre somar partes de 2,90 m até haver tecido suficiente e aplicar 0,60 m de acabamento em cada parte, ela confirmou que **segue o mesmo raciocínio**. No trilho Wave, apenas dobrar a largura pode deixar tecido insuficiente; no ilhós com varão, a cortina ainda pode ser feita mais aberta. Repetiu o exemplo de 2,00 m de trilho com duas partes, 5,80 m de largura para franzir e consumo `(4,00 + 0,60) × 2` antes de multiplicar pelo preço do metro e somar trilho e instalação.

RN-011, P-024, CT-023 e DEC-055 registram a estrutura validada do cálculo. A fala ainda não delimita a escolha entre as referências de 2,10/2,60 m por metro de trilho nem o limiar numérico para selecionar partes automaticamente em toda largura. Não houve implementação de trilho; a etapa permanece parcial.

## Esclarecimento dos dois franzimentos Wave — 2026-12-16

Origem: nova fala da Tati transcrita pelo usuário. Ela explicou que **2,10 m de tecido por metro de trilho** é a opção que descreve como “dobro”, e **2,60 m** é a opção mais cheia, acima do dobro. O termo visual não altera o fator numérico de 2,10 usado no exemplo com inversão. A foto de comparação mencionada por ela na conversa não foi encaminhada ao projeto; não há necessidade de repetir a pergunta sobre o significado das duas opções. RN-011, P-024, CT-021/CT-023 e DEC-056 foram atualizados. A escolha operacional conforme situação permanece parcial, sem novo código comercial.

## Pausa do levantamento de trilhos — 2026-12-16

O usuário informou que pretende iniciar a próxima parte da explicação dos trilhos **em 2026-12-17** e pediu para registrar e versionar o trabalho atual. Esta é uma pausa do levantamento, não a conclusão das etapas 03 ou 06. A documentação comercial preserva os exemplos, a tabela manuscrita, os pontos validados e as dúvidas restantes; nenhuma regra de trilho foi implementada. Na retomada, receber a explicação seguinte da Tati sem repetir perguntas já respondidas nem solicitar instalação medida por medida.

Verificações desta rodada antes do commit: Laravel Pint e `git diff --check` passaram; os testes direcionados da prévia administrativa, da carga dos pontos confirmados e do cálculo comercial passaram (**12 testes, 118 assertions**). Os arquivos alterados e a fotografia manuscrita preservada foram conferidos para o versionamento.

## Início da montagem Wave na parede — 2026-12-17

Origem: novo áudio da Tati transcrito pelo usuário. Ela explicou que **trilho suíço simples de parede com suportes** e **varão suíço prata de parede** são duas alternativas de ferragem para a cortina Wave. O primeiro é mais discreto; o segundo é redondo e mais resistente. O cálculo do tecido com inversão até 2,60 m ou sem inversão acima disso segue o método já documentado, com o preço próprio de cada ferragem da tabela RN-014 e a instalação somada ao orçamento. Em 2,00 m, o trilho simples de parede custa **R$ 80,00**, enquanto o varão suíço custa **R$ 195,00**. Para 2,00 × 4,00 m, ela repetiu **9,20 m de consumo** com trilho simples de parede, mais o preço da ferragem e a instalação, sem afirmar um total novo.

No trecho de 2,00 × 2,60 m, Tati chamou o mínimo de “4 metros de tecido, o dobro”; RN-011/CT-021 documentam **2,10 × 2,00 = 4,20 m** antes dos 0,40 m de margem. Como ela afirmou que o método de cálculo não muda, a frase foi registrada como aproximação verbal, sem substituir o fator anterior. Ela também sugeriu que o trilho simples de parede deixe de ser oferecido acima de aproximadamente **4,00–4,50 m** ou em cortinas pesadas, especialmente com blackout e muito franzimento, deixando o varão suíço. Pediu a opinião de João; a regra de disponibilidade ficou **EM REVISÃO**, sem bloqueio no sistema. RN-015, P-024/P-028/P-030, CT-026 a CT-028 e DEC-057/DEC-058 registram a informação. A foto do varão suíço oferecida por ela ainda não foi recebida. Esta rodada permanece documental, sem código ou testes novos.

## Esclarecimento sobre trilho de parede acima de 4,00 m — 2026-12-17

Origem: nova fala da Tati transcrita pelo usuário, em resposta à sugestão de limitar o trilho simples de parede a 4,00 m. Ela relatou que já instalou esse trilho a aproximadamente **4,30 m de altura** com cortina fina, leve e sem forro; Renato levou mais suportes para reforçar a fixação. Portanto, **4,00 m não é corte rígido** e a hipótese inicial de ocultar a opção acima dessa altura foi substituída. Em situações altas ou pesadas, Tati orientou sugerir que a pessoa **entre em contato com a loja** para avaliar os detalhes do tecido e da instalação.

RN-015, P-030, CT-028 e DEC-059 registram a orientação e o caso concreto. O gatilho preciso do aviso, a quantidade de suportes e a capacidade de carga continuam sem regra numérica. Nenhuma opção foi ocultada nem houve implementação comercial nesta resposta. Verificação documental: `git diff --check` passou; testes não se aplicam a esta atualização sem código.

## Início do trilho duplo — 2026-12-17

Origem: novo áudio da Tati transcrito pelo usuário. Ela apresentou o **trilho duplo** como montagem de camadas separadas, diferente do trilho simples com tecido e forro costurados juntos. Na configuração mais comum, o **blackout fica reto atrás** e o **tecido da frente fica franzido**; ela também mencionou linho com forro de microfibra como alternativa sem detalhar as camadas. Para um trilho de **2,00 m de largura e altura até 2,60 m com inversão**, informou **2,20 m de largura de blackout** e citou **0,40 m adicionais no cálculo de consumo**. A fala não chegou à operação completa ou ao valor final. Ela anunciou uma tabela própria de preços do trilho duplo, ainda não recebida.

RN-016, P-031/P-032, CT-029 e DEC-060 preservam os dados confirmados e as lacunas. Não foi aplicada a tabela do trilho simples, nem fixado consumo faturável do blackout ou preço de qualquer camada. Esta rodada é só documental, sem alteração de código.

Verificação desta atualização: `git diff --check` passou. Testes automatizados não foram executados, pois não houve alteração funcional.

## Confirmação do consumo do blackout no trilho duplo — 2026-12-17

Origem: nova resposta da Tati transcrita pelo usuário. No exemplo de **trilho duplo de 2,00 m**, com altura até **2,60 m e inversão**, o **blackout reto atrás fica pronto com 2,20 m de largura**, para cobrir a lateral e evitar frestas de luz. O consumo desse blackout é **2,20 + 0,40 = 2,60 m**. Esta fala resolve a operação deixada aberta no início do levantamento; não define ainda o consumo do tecido franzido da frente, preços, instalação ou total. RN-016, P-031, CT-029 e DEC-061 foram atualizados, preservando a dúvida anterior no histórico. Nenhuma regra foi implementada no sistema.

Verificação documental: `git diff --check` passou. Sem testes automatizados nesta resposta, pois só a documentação foi alterada.

## Tabela e orçamento do trilho duplo com inversão — 2026-12-18

Origem: [fotografia da tabela manuscrita](../../docs/tabela-trilhos-duplos-tati-2026-12-18.png) e mensagem da Tati encaminhadas pelo usuário. A foto apresenta preços de **2,00, 2,50, 3,00, 3,50, 4,00 e 6,00 m** para trilho suíço duplo espaçado de teto, trilho suíço duplo espaçado com suportes e varão suíço duplo. O usuário confirmou expressamente que o último valor do varão suíço duplo, em 6,00 m, é **R$ 750,00**. RN-017 e CT-030 preservam a tabela completa; a escolha de medidas intermediárias e a composição acima de 6,00 m ainda não foram definidas para esta ferragem.

Tati completou o exemplo de **2,00 × 2,60 m com inversão**, blackout 70% reto atrás e linho franzido “dobro” na frente. Blackout: **2,20 + 0,40 = 2,60 m × R$ 90,00 = R$ 234,00**. Linho: **4,00 + 0,40 = 4,40 m × R$ 85,00 = R$ 374,00**. Materiais somam **R$ 608,00**. Com ferragens de 2,00 m a **R$ 70,00 no teto**, **R$ 95,00 na parede** ou **R$ 290,00 no varão suíço duplo**, os totais afirmados por ela de **R$ 758,00, R$ 783,00 e R$ 978,00**, respectivamente, implicam **R$ 80,00 de instalação** em cada cenário. O valor de instalação é deduzido, não foi dito em separado. A mensagem usa “0,40cm”, mas 0,40 m/40 cm é a unidade coerente com os três totais e com o exemplo anterior. Este “dobro” de 4,00 m pertence ao exemplo duplo e não substitui o fator 2,10 do trilho simples.

RN-016, P-031/P-032, CT-029 e DEC-062/DEC-063 registram a conta e os limites. Tati anunciou o **trilho duplo sem inversão** como próxima parte. O levantamento segue documental, sem código comercial novo.

Verificação: `git diff --check` passou, e a cópia da fotografia tem o mesmo SHA-256 do arquivo recebido. Testes automatizados não foram executados nesta atualização sem código.

## Correção do linho franzido no trilho duplo — 2026-12-18

Origem: resposta da Tati transcrita pelo usuário depois da pergunta sobre a diferença entre o fator **2,10** no trilho simples e **4,00 m de linho** no exemplo de trilho duplo de 2,00 m. Ela confirmou que esqueceu a medida que prefere: para o menor franzimento, deve usar **2,00 × 2,10 = 4,20 m de largura de tecido**, mais **0,40 m** pela inversão, chegando a **4,60 m de consumo** do linho. A opção mais cheia permanece **2,60 por metro de trilho**. Tati disse que os **4,00 m de largura inicial também funcionariam**, mas gosta da folga do fator 2,10. Descreveu a cortina de trilho de 2,00 m como acabada em cerca de **2,10 m, no máximo 2,20 m**, para não aparentar fresta ao fechar; essa observação não foi transformada em uma segunda margem somada ao tecido.

Os totais anteriores **R$ 758,00/R$ 783,00/R$ 978,00** continuam registrados como a conta narrada com **4,40 m de consumo do linho**. Na referência preferida, **4,60 × R$ 85,00 = R$ 391,00** de linho, contra R$ 374,00 antes; materiais passam a **R$ 625,00**. Mantidos preços da ferragem e os R$ 80,00 de instalação deduzidos, os novos totais seriam **R$ 775,00/R$ 800,00/R$ 995,00 por cálculo**, sem afirmação direta da Tati. RN-011/RN-016, P-031, CT-029 e DEC-064 registram a regra corrigida e preservam a origem da conta anterior. Nenhuma alteração de código foi feita; a explicação do duplo sem inversão permanece pendente.

Verificação desta correção documental: `git diff --check` passou. Testes automatizados não foram executados porque não houve alteração funcional.

## Trilho duplo sem inversão de 2,00 × 4,00 m — 2026-12-18

Origem: nova mensagem da Tati encaminhada pelo usuário. O **blackout 70% reto atrás** fica pronto com **2,20 m de largura**, mas o tecido do exemplo vem em peça de **2,90 m**; a confecção descarta a sobra na largura, cobrando o comprimento inteiro de **4,00 + 0,60 = 4,60 m lineares**. A **R$ 90,00/m**, são **R$ 414,00** de blackout. O **linho franzido da frente** usa duas partes de 2,90 m, largura disponível de **5,80 m**, e consome **(4,00 + 0,60) × 2 = 9,20 m lineares**; a **R$ 85,00/m**, são **R$ 782,00** de linho. A escrita “0,60cm” foi tratada como **0,60 m = 60 cm**, pois Tati calculou 4,60 m.

Os materiais somam **R$ 1.196,00**. O **trilho suíço duplo espaçado de teto de 2,00 m custa R$ 70,00** pela tabela recebida. O **total de R$ 1.366,00** foi afirmado por Tati; os **R$ 100,00 restantes são instalação deduzida** no exemplo, sem fixar preço para outras medidas. RN-018, P-031, CT-031 e DEC-065 registram o caso. A perda de largura foi observada para a peça de blackout de 2,90 m; o rendimento de outros tecidos e as demais larguras continuam em levantamento. Nenhum código de trilho foi implementado.

Verificação documental: `git diff --check` passou. Testes automatizados não foram executados porque esta atualização não alterou código.

## Trilho duplo alto e forro de microfibra separado — 2026-12-18

Origem: novo áudio da Tati transcrito pelo usuário. No exemplo de **3,00 m de largura × 5,00 m de altura**, com blackout reto atrás e linho franzido na frente, uma peça de blackout de **2,90 m de largura** não cobre o vão com a folga desejada. Para o orçamento, Tati usa **duas peças inteiras**, ainda que a produção possa depois aproveitar a sobra ou ajustar a confecção com o cliente. O consumo de blackout é **(5,00 + 0,60) × 2 = 11,20 m lineares**. Pelo pé direito alto, escolheu **três peças de linho de 2,90 m**, largura disponível de **8,70 m** e consumo **(5,00 + 0,60) × 3 = 16,80 m lineares**. Não afirmou total nem instalação. Para montagem na parede nessa altura, sugeriu **varão suíço duplo**; a tabela RN-017 traz R$ 410,00 em 3,00 m. Se forem mantidos os preços anteriores de R$ 90,00/m para blackout e R$ 85,00/m para linho, os materiais seriam R$ 2.436,00, valor derivado e ainda sem orçamento final.

Tati acrescentou a opção menos frequente de **voil liso ou linho com forro de microfibra separado atrás**. Diferentemente do blackout reto, a microfibra de trás precisa de **pelo menos o dobro de tecido franzido**; a frente pode ser em dobro ou mais cheia. Ela não informou partes, consumo ou preço por metro dessa alternativa. RN-019/RN-020, P-031, CT-032/CT-033 e DEC-066/DEC-067 preservam a diferença e as lacunas. Nenhuma regra de trilho foi implementada no sistema.

Verificação documental: `git diff --check` passou. Sem testes automatizados nesta atualização sem código.

## Método das partes de microfibra separada — 2026-12-18

Origem: resposta da Tati encaminhada pelo usuário após a pergunta sobre o forro de microfibra separado no trilho duplo. **Sem inversão**, ela confirmou o mesmo método de partes de **2,90 m de largura cada**: **2,90 m, 5,80 m, 8,70 m** de largura disponível conforme uma, duas ou três partes, e **0,60 m de acabamento somados à altura em cada parte**. O consumo estrutural é **`(altura + 0,60 m) × partes`**, mas não escolheu partes ou preço para uma medida específica de microfibra. **Com inversão**, disse que a microfibra de trás vai levemente franzida **“no dobro”**, com **linho Wave na frente**. Não detalhou nesta resposta o fator numérico, a margem de inversão ou um preço para a microfibra; não foi criado total por analogia. RN-020, P-031, CT-033 e DEC-068 registram a confirmação parcial. Nenhum código foi alterado.

Verificação documental: `git diff --check` passou. Testes automatizados não foram executados porque esta atualização não alterou código.

## Tabela de preços dos tecidos e resumo geral solicitado — 2026-12-18

Origem: [fotografia da tabela de tecidos](../../docs/tabela-tecidos-tati-2026-12-18.png) e áudio da Tati encaminhados pelo usuário. A **coluna esquerda** lista preços por metro para **varão de ilhós**; a **direita** vale para **trilho/varão suíço** em configurações simples e duplas, de teto ou parede. RN-021, P-033, CT-034 e DEC-069 registram a transcrição e o fato de que a linha do blackout 100% no ilhós está sobrescrita e precisa ser conferida. Os exemplos anteriores de linho com microfibra (R$ 125,00/m no ilhós e R$ 130,00/m no trilho) e blackout 70% (R$ 90,00/m no trilho) coincidem com a nova tabela. A diferença de preço entre as colunas varia conforme o material; não aplicar acréscimo universal.

Tati pediu um **resumo geral para leitura e validação** antes de passar ao levantamento das persianas. O [PDF em primeira pessoa](../../docs/resumo-para-tati-varao-e-trilhos.pdf) foi preparado como material de conferência; ainda não há aprovação dela para seu conteúdo. Nenhuma regra nova foi implementada no sistema.

## Resposta da Tati ao resumo e correção da microfibra — 2026-12-18

Origem: áudio da Tati transcrito pelo usuário após ela receber o resumo. A rasura na tabela era uma correção: **blackout 100% custa R$ 115,00/m no varão de ilhós e R$ 120,00/m no sistema de trilho**. O preço antes EM REVISÃO foi confirmado. Tati também esclareceu que a **microfibra separada atrás não faz a onda Wave**; usa deslizante Wave, mas fica com pequenas pregas de **franzido leve**, calculado pelo **dobro exato da largura do trilho (×2)**, sem aplicar o fator 2,10 da frente Wave.

No exemplo **2,20 m de trilho × 3,00 m de altura**, o dobro exato seria 4,40 m de largura, mas a microfibra sem inversão usa **duas partes de 2,90 m = 5,80 m de tecido efetivamente franzido**, sem descarte da diferença como aconteceria com blackout reto. Pelas regras anteriores de 0,60 m de acabamento por parte e R$ 45,00/m de microfibra no trilho, o consumo de **7,20 m lineares** e subtotal de **R$ 324,00** são cálculos **derivados**, não valores de orçamento afirmados pela Tati. **A margem de 0,40 m para microfibra com inversão não foi respondida**; mantida em P-031. RN-020/RN-021, CT-033/CT-034 e DEC-070/DEC-071 registram a correção. O PDF local foi atualizado para remover as duas perguntas respondidas e manter apenas a dúvida da margem e a conferência geral. Nenhuma implementação comercial foi feita.

## Retorno geral após as correções — 2026-12-18

Origem: relato do usuário de que Tati disse **“agora tá certo”**. DEC-072 registra a aceitação geral do entendimento corrigido. O relato não afirma que ela releu o arquivo PDF atualizado nem contém resposta explícita sobre somar 0,40 m à microfibra com inversão; P-031 permanece aberto nesse recorte. O PDF local já está atualizado com os preços confirmados e com o dobro exato para o franzido leve, em três páginas. Nenhuma implementação comercial foi feita.

## Conferência integral e autonomia para manter tecidos — 2026-12-18

Origem: novo áudio da Tati transcrito pelo usuário. Ela informou que **leu o resumo com calma e estava tudo certo**. DEC-073 registra a validação do conteúdo apresentado, sem transformar a pergunta ainda aberta sobre os 0,40 m da microfibra com inversão em resposta numérica. Há outros tecidos, mas Tati prefere avaliar os que estão com baixo estoque no ano seguinte.

Tati perguntou se poderá **cadastrar tecidos novos e alterar seus preços após a entrega**, sem precisar pedir assistência de João, e esclareceu que **não quer controle de estoque**. A verificação de `app/Support/CommercialSettings.php`, `app/Http/Controllers/Admin/CommercialSettingController.php`, `routes/web.php` e da tela administrativa confirmou que o painel atual já oferece **Tecidos**, **Forros** e **Preços de tecido e forro**, com cadastro/edição para o perfil de **varão simples**. A mesma autonomia para modalidades de **trilho** fica como requisito da implementação futura em RN-022, P-034, CT-035 e DEC-074. Não foi criado módulo de estoque nem cadastrados outros tecidos nesta atualização documental.
