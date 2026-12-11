# Atualização 05 — Catálogo no painel

Status: Concluída e aceita pelo usuário em 2026-12-11
Data: 2026-12-11
Commit principal: `c5a3ea3`

## Objetivo

Permitir que a loja mantenha modelos, produtos, cores, limites de medidas e fotos pelo painel protegido, refletindo as mudanças na vitrine pública.

## Decisões

- A tela de produtos usará os campos de preço demonstrativos já existentes, pois a criação de um produto exige um valor base. A definição das regras comerciais reais permanece aberta nas etapas 03 e 06.
- Produtos e modelos serão desativados em vez de apagados. Imagens poderão ser removidas, com exclusão do arquivo no volume persistente.
- As fotos serão armazenadas no disco público do Laravel, dentro do volume `product_images` do Docker.

## O que foi implementado

- Telas protegidas para listar, cadastrar e editar modelos e produtos, incluindo ativação e desativação.
- Formulários para manter cores e limites de largura e altura. O preço base demonstrativo é informado em reais e convertido para centavos no backend.
- Envio de múltiplas imagens JPG, PNG ou WebP, seleção da capa e remoção com exclusão do arquivo.
- Vitrine pública usando a galeria e exibindo apenas produtos que tenham modelo e cor ativos.
- Testes de autorização, validação, persistência, isolamento de fotos e cores e visibilidade pública.
- Após o teste do usuário, a seleção de fotos ganhou miniaturas, nomes, tamanhos, contagem, avisos de limites e indicação de envio. O pedido veio do feedback visual enviado pelo usuário em 2026-12-11.
- Após novo teste do usuário, as miniaturas da vitrine viraram controles de galeria: cada foto pode ocupar o destaque, a seleção fica marcada e a primeira miniatura permite voltar à capa.

## Verificações realizadas

`pint` e `npm run build` passaram. A suíte completa passou com 33 testes e 131 assertions. O Docker foi reconstruído, a migration de `product_images` foi aplicada no PostgreSQL persistente e os contêineres iniciaram com saúde. `/up`, a vitrine e a página do produto demonstrativo responderam 200; uma rota administrativa sem sessão redirecionou ao login.

Para o ajuste da seleção de fotos, `node --check` e o build do Vite passaram; a renderização da tela de edição foi confirmada pelo teste específico do catálogo.

Para a galeria da vitrine, o build e o teste da página passaram. No Chrome com o Docker ativo, a página demonstrativa exibiu três miniaturas; clicar na segunda trocou a imagem principal e clicar na primeira restaurou a capa. A seleção acessível também foi atualizada.

## Pendências

Nenhuma pendência técnica desta etapa. O usuário confirmou o fluxo após testar a seleção de fotos e a galeria.
