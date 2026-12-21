# Atualização 09 — Revisão e deploy

Status: Em andamento
Data: 2026-12-21

## Objetivo

Revisar o MVP em produção, facilitar o acesso da equipe ao painel e explicar o uso das funções administrativas já entregues.

## Entregas desta atualização

- Application no Dokploy com o estágio Apache + PHP do Dockerfile; PostgreSQL gerenciado, volume persistente de imagens, domínio e certificado HTTPS válidos.
- Nove migrações aplicadas no PostgreSQL de produção. O `ConfirmedCurtainSettingsSeeder` carregou o produto interno inativo e 16 pontos exatos de instalação, sem publicar uma cortina incompleta na vitrine.
- Botão **Área do admin** discreto no canto superior direito da home, ligado à rota de login existente. A vitrine permanece voltada aos clientes; orçamentos internos e gerenciamento ficam no painel da equipe.
- Primeira conta administrativa criada pelo comando `admin:create` com senha inicial aleatória. A senha não foi adicionada ao código, ao vídeo ou à documentação.
- [Tutorial visual da área administrativa](../tutorial-area-admin.mp4) com duração de aproximadamente 12 minutos e meio, 42 capturas de telas reais, legendas visíveis, setas e capítulos. [Arquivo VTT](../tutorial-area-admin.vtt) disponível para acessibilidade e busca.

O tutorial cobre acesso, navegação, modelos, produtos, cores, fotos, tabelas comerciais e prévia de orçamento. Mostra o exemplo de 200 × 260 cm por R$ 710,00, a sugestão interna ajustável de 350 × 400 cm por R$ 1.500,00 e uma medida sem preço de instalação confirmado, que fica sem total. Distingue o varão simples disponível hoje do levantamento ainda documental de trilhos e persianas. Nenhuma operação de cadastro ou preço foi salva durante a gravação.

## Verificações

`php artisan view:cache --no-interaction`, o teste específico da home e `npm run build` passaram. O botão foi aberto em navegador real e levou ao login; a conta criada entrou no painel. Os três cenários de prévia foram reproduzidos sem persistência. Em produção, `/`, `/up` e `/admin/login` responderam HTTP 200 com certificado válido; as nove migrações aparecem como aplicadas. O MP4 foi decodificado e suas legendas e capítulos foram conferidos.

## Pendências

A etapa 09 permanece aberta para a revisão completa dos fluxos, acessibilidade, estados de erro e carregamento, persistência Docker e avaliação do usuário. As lacunas comerciais e as modalidades futuras permanecem nas etapas 03, 06, 07 e 08.
