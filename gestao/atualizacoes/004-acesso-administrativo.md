# Atualização 04 — Acesso administrativo

Status: Concluída e aceita pelo usuário em 2026-12-11
Data: 2026-12-11
Commit principal: `9121f21`

## Objetivo

Permitir que somente administradores autenticados acessem o painel, com uma forma segura de criar a primeira conta.

## O que foi implementado

- Campo `is_admin` separado em migration, desativado por padrão para contas comuns.
- Login com validação, limite de tentativas e renovação da sessão; logout com invalidação da sessão e novo token CSRF.
- Gate e middleware para proteger o painel e as futuras rotas administrativas.
- Painel inicial com totais do catálogo e link para a vitrine.
- Comando `admin:create` para cadastrar um administrador com senha digitada sem eco ou gerada aleatoriamente.

## Decisões

Não há senha padrão no código. A criação de administradores é feita por comando nesta etapa; a interface de gerenciamento de usuários poderá ser adicionada em uma etapa futura se houver necessidade.

## Arquivos principais

`app/Http/Controllers/Admin/`, `app/Http/Requests/AdminLoginRequest.php`, `app/Console/Commands/CreateAdmin.php`, `app/Models/User.php`, `app/Providers/AppServiceProvider.php`, `resources/views/admin/`, `routes/web.php`, `tests/Feature/AdminAuthenticationTest.php`.

## Verificações realizadas

Os 8 testes específicos de autenticação passaram, com 32 assertions. A suíte completa passou com 21 testes e 67 assertions. `npm run build` e `pint` passaram.

O Docker foi reconstruído e continua ativo. A migration foi aplicada no PostgreSQL persistente e um administrador local de teste foi criado pelo comando. Pela aplicação em `127.0.0.1:8083`, `/admin/login` respondeu 200, `/admin` sem sessão redirecionou ao login e `/up` e o catálogo responderam 200.

## Pendências

Nenhuma pendência técnica desta etapa. O usuário autorizou a continuidade após testar a entrega.
