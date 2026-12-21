# Visão geral do MK Cortinas

Atualizado em: 2026-12-18

Origem: escopo inicial do projeto e consolidação comercial enviada pelo usuário em 2026-12-11, com informações atribuídas à Tati.

> Este documento descreve o produto. Para fórmulas, parâmetros e apresentação dos valores, a fonte oficial é [REGRAS_DE_NEGOCIO.md](REGRAS_DE_NEGOCIO.md). O produto de demonstração ainda usa um recorte ilustrativo; produtos marcados como cortina sob medida usam o primeiro motor de cálculo real quando há configuração válida.

## Objetivo e jornada

O MK Cortinas é um sistema SaaS Web para uma loja de cortinas e enxovais. A loja envia um link; o cliente acessa a vitrine sem cadastro, escolhe uma cortina sob medida, personaliza suas características e recebe uma estimativa. A simulação depende da confirmação das medidas e condições pela loja.

A experiência deve ser visual, curta, intuitiva, responsiva e prioritariamente móvel. Fotografias de produtos em ambientes decorados são cadastradas pela equipe; a primeira versão não gera imagens por IA nem simula a cortina na foto da casa do cliente.

## Ambientes

### Vitrine pública

- Acesso por link, inicialmente sem autenticação.
- Catálogo de modelos disponíveis, informações e fotografias.
- Seleção de tecido, forro quando aplicável, cor, largura e altura.
- Seleção de nível de franzimento e características adicionais quando a modalidade permitir.
- Atualização dinâmica do orçamento calculado no backend.
- Apresentação dos itens inclusos e do total, respeitando [RN-009](REGRAS_DE_NEGOCIO.md#rn-009--visibilidade-dos-valores): o custo individual da instalação é interno.
- Caminho simples para continuar a negociação com a loja; canal e texto finais ainda precisam ser definidos.

### Painel administrativo

- Acesso autenticado e restrito à equipe da loja.
- Gestão de modelos, produtos, tecidos, forros, cores, imagens, varões e disponibilidade, conforme cada modalidade for especificada.
- Configuração de preços, parâmetros de cálculo, instalação e eventual visita técnica.
- Visão detalhada do consumo, critérios, componentes e total dos orçamentos.
- Prévia interna para montar um orçamento com as regras já cadastradas, mesmo antes de publicar o produto; o resumo para o cliente mantém oculto o valor individual da instalação.
- Na prévia interna, sugestões de instalação entre pontos confirmados da mesma largura e sugestões de partes nas larguras documentadas são ajustáveis pela equipe. Sugestões não entram na tabela pública de preços confirmados.
- Mudança de informações comerciais sem editar código, sempre que a regra estiver suficientemente validada.

## Tecnologia e arquitetura

Laravel e PHP na aplicação, PostgreSQL para dados, Dockerfile e Docker Compose para execução, Git para versionamento. Migrations controlam o esquema; variáveis de ambiente guardam configurações sensíveis; volumes persistem banco e imagens.

O cálculo deve ficar centralizado no backend. Modalidades diferentes poderão exigir estratégias de precificação diferentes; a estrutura definitiva dessas estratégias será decidida após o amadurecimento das regras. A direção atual é um monólito modular, separando regras comerciais, apresentação e persistência, sem complexidade antecipada para múltiplas lojas.

O MVP atende inicialmente uma loja. Enxovais e outras categorias, múltiplas empresas, pagamentos, pedidos, PDF, histórico, agendamentos, relatórios e simulação por IA são possibilidades futuras, não regras da modalidade em levantamento.

## Identidade visual

Vermelho nos destaques e ações, branco como base e preto pontual para texto e contraste. A logomarca oficial da pasta do projeto deve ser usada. A vitrine deve parecer um catálogo comercial moderno, não um ERP.

## Estado do levantamento

A primeira modalidade documentada é **`ILHOS_TRADICIONAL_VARAO_SIMPLES`**, com inversão de tecido até 2,60 m de altura e sem inversão acima desse limite. [CT-001](CASOS_DE_TESTE.md) mantém seu resultado final validado; após a autocorreção da Tati, CT-002 usa **R$ 100,00 de instalação em 2,00 × 3,00 m** e total **derivado de R$ 1.080,00**, preservando o antigo R$ 1.070,00 como histórico. A Tati corrigiu a tabela de partes e confirmou a margem de 0,40 m para ×2 e ×3, duas barras acima de 4,00 m e a preservação da largura original no tecido. O primeiro motor de cálculo usa dados configurados no banco e pede confirmação manual quando falta regra válida. O painel já permite administrar essas tabelas; uma carga explícita inseriu pontos comerciais confirmados em um produto interno inativo, sem publicar faixas ambíguas. Em 2026-12-14, Tati confirmou os pontos de instalação 2,00 × 3,00 m = R$ 100,00, 2,00 × 3,10 m = R$ 100,00, 2,00 × 3,20 m = R$ 110,00, 3,00 × 3,00 m = R$ 100,00, 3,00 × 3,50 m = R$ 120,00 e 5,00 × 5,00 m = R$ 450,00; os pontos estão cadastrados no produto interno. A [RN-007](REGRAS_DE_NEGOCIO.md#rn-007--preço-da-instalação) mantém limites e preços intermediários pendentes. A fala sobre cidades foi [documentada e adiada pelo usuário](REGRAS_DE_NEGOCIO.md#rn-010--instalação-por-cidade-e-deslocamento), sem efeito no orçamento atual.

Em 2026-12-15, o usuário informou que Tati conferiu e aprovou [o resumo da modalidade com varão simples](resumo-para-tati-varao-simples.pdf). A validação cobre os itens apresentados no PDF, sem completar os preços das medidas omitidas; lacunas seguem para confirmação manual. Tati anunciou que explicará a modalidade com **trilho**, a ser levantada separadamente antes de qualquer cálculo novo.

Na mesma data, Tati validou o orçamento específico de **3,00 × 5,50 m**, linho com microfibra, duas partes e total de **R$ 1.875,00** apresentado no painel. O valor de instalação de **R$ 250,00** do print foi acrescentado como ponto exato; não define o custo de outras medidas ou dificuldades do local. [CT-020](CASOS_DE_TESTE.md) preserva a captura e a expressão ambígua “varão comum com 5,80 m larg”.

O levantamento do **trilho suíço simples de teto** começou em 2026-12-15 e permanece documental. Tati apresentou duas referências de tecido por metro de trilho, exemplos Wave com e sem inversão, barras inteiras até 6,00 m, instalação com critério semelhante ao varão e cuidados com a largura da sanca. O cálculo sem inversão está confirmado no exemplo de 2,00 × 4,00 m; sua generalização, a composição acima de 6,00 m e as pregas alternativas seguem abertas. Uma diferença entre valores de instalação foi registrada sem nova pergunta por preço isolado. Consulte RN-011 a RN-014, CT-021 a CT-025 e P-024 a P-029 antes de qualquer desenvolvimento dessa modalidade.

Em 2026-12-16, Tati confirmou que o trilho suíço simples de teto de 2,00 m custa **R$ 30,00 pelo comprimento inteiro** e enviou a [tabela manuscrita](tabela-trilhos-tati-2026-12-16.png) com preços de trilho de teto, trilho de parede com suportes e varão suíço de parede. Depois confirmou **R$ 330,00 pelo varão suíço de 3,50 m** e a escolha do próximo tamanho maior da tabela para uma medida intermediária; por exemplo, 2,80 m de trilho de teto usa a linha de 3,00 m por R$ 45,00. O levantamento do trilho continua antes de qualquer implementação.

No exemplo posterior **2,00 × 4,00 m sem inversão**, Tati esclareceu que duas partes de tecido de 2,90 m fornecem os 5,80 m necessários para franzir. O consumo faturável é **(4,00 + 0,60) × 2 = 9,20 m**, e o tecido/forro Wave exemplificado custa **R$ 1.196,00**. Ela somou R$ 30,00 de trilho e R$ 100,00 de instalação para chegar a **R$ 1.326,00 no exemplo**. Os R$ 100,00 não estabelecem uma regra geral de instalação, pois havia confirmado R$ 110,00 para 2,00 × 3,20 m; a equipe deve poder ajustar o valor conforme o caso. Ver CT-023/P-029.

Tati confirmou que, para **outras medidas Wave sem inversão**, segue o mesmo método de partes de 2,90 m, 0,60 m de acabamento em cada parte e soma do preço do trilho e da instalação. Na Wave, apenas dobrar a largura do trilho pode não dar tecido suficiente; o ilhós no varão pode ficar mais aberto. A escolha exata das partes para cada largura e para menor/maior franzimento ainda depende de fechar as referências de 2,10/2,60 m por metro de trilho (P-024).

Ela esclareceu que **2,10 m de tecido por metro de trilho** é a opção que descreve visualmente como “dobro”, enquanto **2,60 m** é a opção mais cheia. O fator da primeira opção continua sendo **2,10** no cálculo. A foto ilustrativa que ela mencionou não foi encaminhada ao projeto; o significado das duas opções está documentado, e a decisão de qual oferecer em cada situação permanece P-024.

Em 2026-12-17, Tati começou a explicar a montagem **na parede**: trilho suíço simples branco com suportes e varão suíço prata redondo são duas opções de ferragem para a cortina Wave. O cálculo do tecido com ou sem inversão segue o raciocínio anterior; muda o preço da ferragem da tabela. Em 2,00 m, o trilho de parede custa R$ 80,00 e o varão suíço R$ 195,00. Ela considera o varão suíço mais resistente para cortinas altas ou pesadas, mas relatou instalação de trilho simples de parede a cerca de **4,30 m** com cortina leve e suportes extras. Por isso, **4,00 m não é bloqueio automático**; nesses casos, o sistema deve sugerir contato com a loja para avaliação. O gatilho exato do aviso ainda não foi definido. Ver RN-015, P-030 e CT-026 a CT-028.

Na sequência, Tati iniciou o **trilho duplo**, no qual a camada de trás fica separada do tecido franzido da frente. O exemplo mais comum usa blackout reto atrás; ela também citou linho com forro de microfibra como possibilidade. Para trilho de **2,00 m** e altura até **2,60 m** com inversão, confirmou **blackout pronto com 2,20 m** para evitar frestas de luz e **consumo de 2,60 m = 2,20 + 0,40 m**. Naquela fala, a conta da frente e a tabela própria do trilho duplo ainda não tinham sido informadas. Ver RN-016, P-031/P-032 e CT-029.

Em 2026-12-18, Tati enviou a [tabela das três ferragens duplas](tabela-trilhos-duplos-tati-2026-12-18.png) e fechou o exemplo de **2,00 × 2,60 m com inversão**: blackout 70% atrás por **R$ 234,00**, linho franzido na frente por **R$ 374,00**, ferragem dupla conforme montagem e instalação deduzida de **R$ 80,00**. Os totais que ela informou são **R$ 758,00 no teto**, **R$ 783,00 na parede com suportes** e **R$ 978,00 no varão suíço duplo**. O próximo tópico anunciado é o **trilho duplo sem inversão**; outras medidas e composições ainda aguardam explicação. Ver RN-016/RN-017 e CT-029/CT-030.

Depois, Tati corrigiu o **linho da frente**: na opção de franzimento que prefere, o trilho duplo também usa **2,10 m de tecido por metro de trilho** (ou **2,60 m** para mais tecido). Assim, em 2,00 m de trilho com inversão, são **4,20 + 0,40 = 4,60 m de consumo**, não os 4,40 m usados na conta inicial. Ela disse que a quantidade inicial também funcionaria; os três totais publicados acima continuam como o exemplo narrado com menos tecido. Mantidos os demais valores, os totais corrigidos são **R$ 775,00, R$ 800,00 e R$ 995,00 por cálculo**, ainda não afirmados diretamente por ela. Ver RN-016 e CT-029.

No exemplo seguinte, **2,00 × 4,00 m sem inversão**, o blackout reto usa uma peça de **2,90 m de largura** para ficar pronto com **2,20 m**: a sobra de largura é descartada, e cobra-se **4,60 m lineares × R$ 90,00 = R$ 414,00**. O linho da frente usa **duas partes**, **9,20 m lineares × R$ 85,00 = R$ 782,00**. Tati afirmou **R$ 1.366,00 com trilho duplo de teto de R$ 70,00**; a diferença é **R$ 100,00 de instalação neste exemplo**. Ver RN-018 e CT-031.

Para **3,00 × 5,00 m**, Tati orientou orçar **duas partes de blackout reto atrás** (11,20 m lineares) mesmo que a sobra de largura seja grande, e **três partes de linho franzido na frente** (8,70 m de largura disponível, 16,80 m lineares) pelo pé direito alto. Na parede, sugeriu o varão suíço duplo; não deu instalação ou total desse orçamento. Ela também apresentou uma variação menos frequente: **microfibra separada atrás** de voil ou linho precisa ser franzida em pelo menos o dobro, ao contrário do blackout reto; a frente pode ser em dobro ou mais cheia. Ver RN-019/RN-020 e CT-032/CT-033.

Tati detalhou depois que, **sem inversão**, a microfibra separada segue partes de **2,90 m de largura** e consumo **`(altura + 0,60 m) × partes`**. **Com inversão**, disse que a microfibra fica levemente franzida “no dobro” atrás e o linho Wave na frente; não deu exemplo numérico completo nem preço dessa combinação. Ver RN-020 e CT-033.

Em 2026-12-18, Tati enviou a [tabela de preços de tecidos](tabela-tecidos-tati-2026-12-18.png), com uma coluna para varão de ilhós e outra para trilho/varão suíço, aplicável às ferragens simples e duplas de teto ou parede. RN-021 e CT-034 transcrevem os preços por metro. A linha do blackout 100% no ilhós está sobrescrita na foto e foi deixada em revisão; os demais preços legíveis confirmam os exemplos anteriores. A Tati pediu um resumo geral para conferir o levantamento antes de ensinar persianas.

Após ler o PDF, Tati confirmou que a rasura do blackout 100% é uma correção para **R$ 115,00/m no ilhós** e **R$ 120,00/m no trilho**. Ela também diferenciou a **microfibra separada atrás** da frente Wave: atrás há pequenas pregas e franzido leve, com **dobro exato da largura do trilho (×2)**, mesmo usando deslizante Wave; o fator 2,10 da onda Wave fica para a frente. No exemplo **2,20 × 3,00 m sem inversão**, usa **duas partes de 2,90 m = 5,80 m de largura efetivamente franzida**, sem descartar a diferença como no blackout reto. O consumo de 7,20 m lineares e subtotal de R$ 324,00 para a microfibra são derivados da regra anterior de altura + 0,60 m por parte e do novo preço de R$ 45,00/m, não totais afirmados por Tati. A margem de acabamento da microfibra **com inversão** segue sem resposta. Ver RN-020/RN-021, CT-033/CT-034 e DEC-070/DEC-071.

Tati informou depois que **leu o resumo inteiro com calma e estava tudo certo**, no conteúdo apresentado. Para tecidos que apareçam depois da entrega, quer **cadastrar novos nomes e reajustar preços por metro no próprio painel**, sem depender de João; não pediu controle de estoque. O painel já oferece esse cadastro e edição para o cálculo existente de **varão simples**. Os trilhos ainda não foram implementados e precisam receber a mesma capacidade na sua etapa. Tati prefere deixar para o ano seguinte outros tecidos de que hoje tem pouco estoque, sem cadastrá-los antecipadamente. Ver RN-022, P-034, CT-035 e DEC-073/DEC-074.

## Outros registros do repositório

[`ESCOPO.md`](../ESCOPO.md), [`ARQUITETURA.md`](../ARQUITETURA.md) e [`gestao/`](../gestao/STATUS.md) registram a origem e o andamento técnico. Quando uma proposta antiga divergir de uma regra comercial validada aqui, prevalece `docs/REGRAS_DE_NEGOCIO.md`; registre a divergência antes de alterar código.
