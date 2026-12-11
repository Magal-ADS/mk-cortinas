# Escopo do MK Cortinas

Fonte: descrição do projeto enviada pelo usuário em 2026-12-11. Este documento registra o MVP e separa decisões ainda abertas das funcionalidades futuras.

> **Nota de evolução comercial:** este é o escopo inicial e permanece como histórico. As regras validadas posteriormente pela Tati estão em [`docs/REGRAS_DE_NEGOCIO.md`](docs/REGRAS_DE_NEGOCIO.md), que prevalece para orçamento. Em particular, a proposta abaixo de mostrar instalação como linha monetária pública foi substituída por RN-009: o custo integra o total, mas o cliente vê “Instalação inclusa”, sem valor individual. A implementação demonstrativa ainda não foi ajustada.

## Objetivo

Oferecer à loja uma vitrine pública de cortinas com simulação de orçamento clara e visual. O cliente acessa um link sem cadastro, configura o produto, vê os valores discriminados e procura a loja para continuar a negociação. O orçamento é uma simulação sujeita à confirmação de medidas e condições de instalação.

## Pessoas e ambientes

- **Cliente:** acessa a vitrine sem autenticação e não fornece dados pessoais para simular.
- **Administrador da loja:** entra em um painel protegido para manter catálogo, imagens, opções, disponibilidade e preços.
- **MVP:** atende inicialmente uma loja. A arquitetura deve permitir evolução futura para múltiplas empresas, sem implementar isolamento entre empresas agora.

## Vitrine pública do MVP

- Mostrar apenas produtos disponíveis, com nome, descrição e uma ou mais imagens cadastradas pela loja, inclusive fotos em ambientes decorados.
- Permitir escolha de modelo, cor e medidas dentre as opções e limites definidos no painel.
- Atualizar o orçamento quando uma escolha relevante mudar; o backend calcula e devolve os valores oficiais.
- Mostrar produto, instalação e visita técnica como linhas separadas, quando aplicáveis, e o total em reais.
- Não cobrar instalação ou visita técnica sem valor configurado.
- Informar que o valor é uma simulação e depende de confirmação pela loja.
- Oferecer um caminho simples para o cliente entrar em contato com a loja ao final. O canal e o texto serão definidos antes dessa etapa.

## Painel administrativo do MVP

- Autenticação e controle de acesso para administradores.
- Cadastro, edição e desativação de produtos e modelos de cortina.
- Nome, descrição, disponibilidade e múltiplas imagens por produto.
- Configuração de cores, tamanhos/metragens permitidos e critérios de preço.
- Configuração dos valores de instalação e visita técnica.
- Todas as informações comerciais acima editáveis no painel, sem alterar código.

## Experiência e identidade visual

- Fluxo curto, visual, intuitivo e acessível para pessoas com diferentes níveis de familiaridade digital.
- Layout responsivo com prioridade para celular, imagens em destaque, controles claros e preços fáceis de entender.
- Estados de carregamento, validação e erro compreensíveis.
- Vermelho como cor de ação, branco como base e preto para texto e contraste.
- Uso da logomarca oficial fornecida em `logo.jpg` (MK Cortinas & Enxovais).
- Fotos de ambientes são cadastradas pela loja. O MVP não gera imagens com IA nem simula a cortina na foto da casa do cliente.

## Regras gerais

- Valores monetários devem ser calculados no backend em centavos para evitar diferenças de arredondamento.
- A interface pode mostrar uma prévia responsiva, mas sempre usa o resultado retornado pelo backend como valor final.
- Entradas de medidas, opções e preços precisam de validação no servidor; a validação no navegador dá retorno imediato ao usuário.
- Imagens enviadas pelo painel ficam em armazenamento persistente. O banco PostgreSQL fica em volume persistente no Docker Compose.
- O MVP não precisa salvar histórico de simulações nem cadastrar clientes.

## Decisões abertas para a etapa de precificação

1. Regra principal do preço da cortina: por m², metro linear de largura, faixa de medidas ou outra forma usada pela loja.
2. Se instalação e visita técnica têm preços gerais da loja ou variam por produto/modelo.
3. Se esses serviços serão escolhidos pelo cliente, obrigatórios ou apenas informativos em cada orçamento.
4. Como produtos, modelos, cores e tamanhos se relacionam no catálogo real da loja; obter exemplos antes da modelagem final.
5. Limites e unidade das medidas e eventuais acréscimos por cor, tecido ou acabamento.
6. Canal de contato final e dados comerciais reais que a loja deseja exibir.

Não fixar essas regras em código antes de serem confirmadas.

Enquanto essas respostas não chegam, a etapa 03 oferece um produto fictício com cálculo configurável para testar o fluxo. Seus preços e a escolha opcional dos serviços são apenas demonstração.

## Fora do MVP

Compartilhamento de orçamento por WhatsApp, PDF, histórico, cadastro de clientes, pedidos, agendamento, relatórios, catálogo de enxovais, pagamentos, simulação de imagens por IA e multi-tenancy. Registrar essas possibilidades para evolução, sem tratá-las como entregas obrigatórias agora.
