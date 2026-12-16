# Estado do projeto

Atualizado em: 2026-12-16

## Levantamento comercial atual

As regras da modalidade `ILHOS_TRADICIONAL_VARAO_SIMPLES` estão centralizadas em [`docs/REGRAS_DE_NEGOCIO.md`](../docs/REGRAS_DE_NEGOCIO.md), com [pendências](../docs/PENDENCIAS.md), [casos de teste](../docs/CASOS_DE_TESTE.md) e [histórico](../docs/HISTORICO_DE_DECISOES.md). A Tati corrigiu a tabela de partes e confirmou a margem de ×3, duas barras acima de 4,00 m e o uso da largura original no tecido. O MVP foi autorizado; o primeiro motor real, suas tabelas configuráveis e o painel de cadastro estão implementados. Os pontos exatos confirmados de instalação estão cadastrados em produto interno inativo, incluindo **2,00 × 3,00 m = R$ 100,00**, **2,00 × 3,20 m = R$ 110,00** e **3,00 × 3,50 m = R$ 120,00**. CT-002 foi atualizado para total derivado de R$ 1.080,00; R$ 1.070,00 permanece no histórico. A política de cidades e deslocamento foi adiada pelo usuário. Lacunas continuam retornando confirmação manual.

Em 2026-12-15, Tati conferiu o resumo em PDF da modalidade com varão simples e, segundo o usuário, disse que estava completamente certo. A confirmação vale para o conteúdo apresentado, sem definir automaticamente todas as medidas intermediárias. A próxima explicação comercial será sobre **trilho**, que terá regras próprias.

## Última entrega concluída

**05 — Catálogo no painel.** Aceita pelo usuário em 2026-12-11 após os ajustes da seleção de fotos e da galeria. Registro: [005 — Catálogo no painel](atualizacoes/005-catalogo-no-painel.md).

## Em andamento

**03 — Modelagem e regras de preço (parcial).** O motor da modalidade simples usa tabelas do banco e reproduz CT-001/CT-002 com o preço corrigido da instalação. Combinações sem regra válida pedem confirmação manual. O produto demonstrativo anterior segue separado. Registro: [003 — Catálogo e cálculo](atualizacoes/003-catalogo-e-calculo.md).

**06 — Configurações comerciais (parcial).** O painel administra as tabelas reais e rejeita novas faixas ativas sobrepostas. Pontos confirmados estão cadastrados em produto interno inativo; faltam faixas de partes, limites comerciais e avaliação final do usuário. A visita técnica ainda depende de definição da loja. Registro: [006 — Configurações comerciais](atualizacoes/006-configuracoes-comerciais.md).

Ao testar o painel, o usuário identificou que faltava uma tela para montar o orçamento com os dados cadastrados. A prévia administrativa foi implementada na etapa 06, sem criar nova regra de preço ou histórico de clientes; aguarda avaliação visual do usuário.

Na primeira avaliação visual, a mensagem de confirmação manual era vaga. A prévia agora indica ao administrador as configurações ausentes ou conflitantes para a medida escolhida, mantendo o total vazio e a resposta pública sem motivos internos.

Tati orientou preferir o valor maior da instalação em orçamento remoto, pois a dificuldade real do local pode elevar o custo. A prévia interna agora sugere um valor ajustável quando dois pontos exatos da mesma largura delimitam a altura; 3,50 × 4,00 m sugere R$ 200,00. A equipe pode informar a quantidade de partes e corrigir a instalação para fechar a prévia. O cálculo público segue limitado aos preços configurados.

Na segunda avaliação visual, o usuário mostrou que a sugestão de instalação sozinha ainda não fechava o total. A prévia interna agora também sugere a quantidade de partes nas larguras exatas documentadas, mantendo-a ajustável. Para 3,50 × 4,00 m com ×2, sugere 2 partes e mostra total estimado de R$ 1.500,00; a vitrine pública não usa essa associação provisória.

Tati confirmou diretamente o orçamento de **3,00 × 5,50 m por R$ 1.875,00** enviado em captura. Os **R$ 250,00 de instalação** foram documentados e cadastrados somente nesse ponto exato; a expressão dela sobre “varão comum com 5,80 m larg” permanece registrada como ambígua. A prévia interna reproduz o total sem preenchimento manual da instalação. A sugestão para alturas intermediárias não usa o ponto alto de 5,50 m como base antes de aproximadamente 4,50 m.

O levantamento do **trilho de teto** começou com transcrições, mensagens e fotografia da Tati em 2026-12-15. O exemplo com inversão e prega Wave, a referência de 2,10/2,60 m de tecido por metro de trilho, o comprimento das barras e os cuidados com a sanca estão registrados em RN-011 a RN-013, CT-021 a CT-023 e DEC-045 a DEC-047. Naquele primeiro relato, o cálculo sem inversão e as pregas alternativas ainda não tinham exemplo completo. Nenhuma funcionalidade de trilho foi implementada.

Em 2026-12-16, Tati confirmou **R$ 30,00 pelo trilho suíço simples de teto inteiro de 2,00 m** e enviou a fotografia da tabela para trilho de teto, trilho de parede com suportes e varão suíço de parede. A imagem foi preservada em `docs/`; DEC-048/DEC-049 registram o recebimento e a dúvida inicial sobre a linha manuscrita de 3,50 m do varão suíço. O total de R$ 708,00 do exemplo com inversão é derivado dos componentes, ainda sem afirmação direta da Tati. Nenhum preço de trilho foi carregado no sistema.

Depois, Tati confirmou **R$ 330,00 pelo varão suíço prata de 3,50 m** e que medidas intermediárias usam a **próxima linha maior da tabela**: 2,80 m de trilho simples de teto usa a barra de 3,00 m por R$ 45,00. RN-012/RN-014, CT-024/CT-025 e DEC-050/DEC-051 registram a atualização. A incerteza anterior sobre a linha manuscrita está resolvida; a composição e o preço final acima de 6,00 m e as pregas alternativas ainda precisam de levantamento. Não houve implementação do trilho.

Em novo áudio, Tati fechou **o cálculo do tecido sem inversão para 2,00 × 4,00 m em Wave**: duas partes de 2,90 m, consumo (4,00 + 0,60) × 2 = **9,20 m** e linho + microfibra a R$ 130,00/m = **R$ 1.196,00**. Ela calculou **R$ 1.326,00 no exemplo**, usando R$ 30,00 de trilho e R$ 100,00 de instalação. O usuário orientou registrar esse resultado sem voltar a perguntar cada preço à Tati; os R$ 100,00 não viram regra geral de instalação diante dos R$ 110,00 confirmados para 2,00 × 3,20 m. RN-007/RN-011, CT-023, P-029 e DEC-054 registram essa distinção. Nenhum código de trilho foi alterado.

Tati confirmou depois que a **estrutura do método Wave sem inversão se repete em outras medidas**: escolher partes de 2,90 m para franzir, usar 0,60 m de acabamento por parte, multiplicar o consumo pelo preço por metro e somar trilho e instalação. Diferenciou essa exigência do ilhós no varão, que pode ficar mais aberto. RN-011, CT-023 e DEC-055 registram a confirmação; P-024 ainda precisa delimitar a escolha entre 2,10/2,60 m de tecido por metro de trilho e o número de partes em larguras não exemplificadas. O levantamento segue documental.

Em nova resposta, Tati explicou o significado das referências: **2,10 m por metro de trilho** é a opção que chama de “dobro” e **2,60 m** é a mais cheia, acima do dobro. O cálculo continua usando 2,10, sem substituí-lo por 2,00. RN-011, CT-021/CT-023 e DEC-056 registram a distinção. A foto de comparação mencionada na conversa com o usuário não foi encaminhada ao projeto. A apresentação/seleção das opções conforme o caso permanece parcialmente validada em P-024, sem necessidade de repetir a pergunta sobre o significado dos números.

## Próxima etapa

**Retomar o levantamento do trilho em 2026-12-17**, quando o usuário receber a próxima explicação da Tati. Seguir pelos tópicos ainda não explicados em P-024 a P-028 antes de desenvolver, sem repetir a pergunta sobre 2,10/2,60 ou consultar preços de instalação medida por medida. P-029 preserva a diferença observada no exemplo para ajuste pela equipe no orçamento real. Continuar 06 com os pontos comerciais confirmados e confirmação manual nas lacunas. A política de cidades fica para depois. Em seguida, definir o produto real e revisar a vitrine e o configurador nas etapas 07 e 08.
