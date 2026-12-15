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
