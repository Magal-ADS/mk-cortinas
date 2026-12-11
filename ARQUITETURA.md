# Arquitetura inicial

> Este documento descreve a arquitetura demonstrativa existente. As regras comerciais oficiais para a próxima implementação estão em [`docs/REGRAS_DE_NEGOCIO.md`](docs/REGRAS_DE_NEGOCIO.md). A resposta pública atual discrimina a instalação, mas RN-009 exige ocultar seu valor individual quando o orçamento real for implementado; a divergência está registrada em [`docs/PENDENCIAS.md`](docs/PENDENCIAS.md).

O MK Cortinas é um monólito Laravel com interfaces Blade. A estrutura MVC nativa organiza rotas, controllers, models Eloquent e views. Migrations versionam o banco. Não serão criadas camadas genéricas de repositório ou microserviços por antecipação.

## Fluxos

```text
Cliente → vitrine Blade → endpoint de simulação → serviço de cálculo → regras e preços no PostgreSQL
Administrador → painel autenticado → Form Requests → controllers → models → PostgreSQL
Administrador → upload validado → disco público persistente → imagem na vitrine
```

O cálculo fica em `QuoteCalculator`, usado pelo endpoint público. Cada simulação valida as opções contra o catálogo ativo e retorna valores em centavos, componentes discriminados e total. Os métodos fixo, por m² e por metro linear estão disponíveis no modelo do produto para a demonstração; a regra comercial real será confirmada com a loja. Nenhum valor informado pelo navegador é aceito como preço oficial.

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

O recorte demonstrativo tem `curtain_models`, `products` e `product_colors`. Um produto pertence a um modelo e tem cores próprias. O preço do produto e os valores opcionais de serviços ficam em centavos no banco. O painel permite configurar o método e preço base demonstrativos, além dos valores opcionais de instalação e visita por produto. A política comercial definitiva aguarda confirmação da loja.

O acesso administrativo usa a sessão padrão do Laravel. O campo `users.is_admin` é falso por padrão; login e gate exigem valor verdadeiro, e as rotas do painel também exigem autenticação. A primeira conta é criada por comando, sem credenciais fixas no repositório.

O painel mantém `curtain_models`, `products`, `product_colors` e `product_images`. Produtos e modelos são desativados sem exclusão; cores podem ser desativadas. As fotos ficam no disco público persistente e a primeira imagem ordenada é usada como capa. O antigo `products.image_path` permanece para compatibilidade com os dados demonstrativos já criados. O catálogo público exige produto, modelo e ao menos uma cor ativos.

## Infraestrutura

O Docker Compose terá aplicação PHP-FPM, servidor web Nginx e PostgreSQL. O banco e as imagens terão volumes separados. Segredos e parâmetros de execução virão de variáveis de ambiente. O ambiente local PHP já existente pode continuar usando SQLite para testes rápidos; o ambiente conteinerizado do MVP usa PostgreSQL.

## Limite do SaaS nesta etapa

A primeira loja é a única operadora do MVP. Evitar IDs de empresa artificiais em toda tabela antes de existirem requisitos de multi-tenancy. Quando a expansão for decidida, seu isolamento e migração de dados serão uma etapa explícita.
