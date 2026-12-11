# Arquitetura inicial

O MK Cortinas é um monólito Laravel com interfaces Blade. A estrutura MVC nativa organiza rotas, controllers, models Eloquent e views. Migrations versionam o banco. Não serão criadas camadas genéricas de repositório ou microserviços por antecipação.

## Fluxos

```text
Cliente → vitrine Blade → endpoint de simulação → serviço de cálculo → regras e preços no PostgreSQL
Administrador → painel autenticado → Form Requests → controllers → models → PostgreSQL
Administrador → upload validado → disco público persistente → imagem na vitrine
```

O cálculo fica em uma operação de backend reutilizável pelo endpoint público. Cada simulação deve validar as opções contra o catálogo ativo e retornar valores em centavos, componentes discriminados e total. A fórmula concreta será fechada com a loja antes da implementação. Nenhum valor informado pelo navegador será aceito como preço oficial.

## Organização prevista

| Responsabilidade | Local |
| --- | --- |
| Rotas públicas e administrativas | `routes/web.php` |
| Entrada HTTP | `app/Http/Controllers/` |
| Validação de formulários | `app/Http/Requests/` quando houver formulários de negócio |
| Modelos e relações | `app/Models/` |
| Cálculo de orçamento | classe de aplicação focada em `app/` quando a regra estiver definida |
| Interface | `resources/views/`, `resources/css/`, `resources/js/` |
| Banco e dados de demonstração | `database/migrations/`, `database/factories/`, `database/seeders/` |
| Uploads públicos de produtos | `storage/app/public/` com volume Docker |

## Infraestrutura

O Docker Compose terá aplicação PHP-FPM, servidor web Nginx e PostgreSQL. O banco e as imagens terão volumes separados. Segredos e parâmetros de execução virão de variáveis de ambiente. O ambiente local PHP já existente pode continuar usando SQLite para testes rápidos; o ambiente conteinerizado do MVP usa PostgreSQL.

## Limite do SaaS nesta etapa

A primeira loja é a única operadora do MVP. Evitar IDs de empresa artificiais em toda tabela antes de existirem requisitos de multi-tenancy. Quando a expansão for decidida, seu isolamento e migração de dados serão uma etapa explícita.
