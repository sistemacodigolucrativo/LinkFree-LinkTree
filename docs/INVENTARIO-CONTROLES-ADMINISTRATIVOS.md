# Inventário das configurações administrativas

Fonte: templates da área administrativa e componentes de configuração. Foram incluídos seletores, entradas, áreas de texto e chaves geradas por helpers; botões e controles do navegador não são necessariamente configurações persistentes.

Amostras geradas dinamicamente (por exemplo, laços de campos da página inicial, tabela de usuários e opções de temas) exigem consultar as definições indicadas abaixo. O inventário não contém valores de produção ou credenciais.

| Arquivo | Controles estáticos identificados |
| --- | --- |
| `components/config/alternative-config.blade.php` | `{{ $key }}` (input) |
| `components/config/config.blade.php` | `toggle` (checkbox), `value` (text), `value` (select), `local_php` (checkbox), `LOCAL_MAIL_DOMAIN` (input), `LOCAL_MAIL_HOURLY_LIMIT` (number), `LOCAL_MAIL_ENVELOPE_MODE` (select), `MAIL_HOST` (text), `MAIL_PORT` (text), `MAIL_USERNAME` (text), `MAIL_PASSWORD` (password), `MAIL_ENCRYPTION` (text), `MAIL_FROM_ADDRESS` (text), `value` (url), `ALLOW_REGISTRATION` (configuração), `REGISTER_AUTH` (configuração), `MANUAL_USER_VERIFICATION` (configuração), `ADMIN_EMAIL` (configuração), `FORCE_HTTPS` (configuração), `APP_NAME` (configuração), `HIDE_VERIFICATION_CHECKMARK` (configuração), `ENABLE_REPORT_ICON` (configuração), `NOTIFY_EVENTS` (configuração), `NOTIFY_UPDATES` (configuração), `ENABLE_ADMIN_BAR_USERS` (configuração), `ENABLE_BUTTON_EDITOR` (configuração), `USE_THEME_PREVIEW_IFRAME` (configuração), `ALLOW_CUSTOM_BACKGROUNDS` (configuração), `ALLOW_USER_HTML` (configuração), `ALLOW_CUSTOM_CODE_IN_THEMES` (configuração), `ENABLE_THEME_UPDATER` (configuração), `ALLOW_USER_EXPORT` (configuração), `ALLOW_USER_IMPORT` (configuração), `JOIN_BETA` (configuração), `SKIP_UPDATE_BACKUP` (configuração), `CUSTOM_META_TAGS` (configuração), `ENABLE_SOCIAL_LOGIN` (configuração), `FORCE_ROUTE_HTTPS` (configuração), `DISPLAY_FOOTER` (configuração), `DISPLAY_CREDIT` (configuração), `DISPLAY_CREDIT_FOOTER` (configuração), `DISPLAY_FOOTER_HOME` (configuração), `TITLE_FOOTER_HOME` (configuração), `DISPLAY_FOOTER_TERMS` (configuração), `TITLE_FOOTER_TERMS` (configuração), `DISPLAY_FOOTER_PRIVACY` (configuração), `TITLE_FOOTER_PRIVACY` (configuração), `DISPLAY_FOOTER_CONTACT` (configuração), `TITLE_FOOTER_CONTACT` (configuração) |
| `panel/abuse-report-detail.blade.php` | `status` (select), `note` (textarea) |
| `panel/abuse-reports.blade.php` | `status` (select) |
| `panel/edit-user.blade.php` | `name` (text), `email` (email), `password` (password), `image` (file), `background` (file), `theme` (select), `littlelink_name` (text), `littlelink_description` (textarea), `field-role` (input), `role` (select) |
| `panel/github-themes.blade.php` | `repository` (url), `private` (select), `token` (password) |
| `panel/new-user.blade.php` | `name` (text), `email` (email), `password` (password) |
| `panel/pages.blade.php` | `terms` (textarea), `privacy` (textarea), `contact` (textarea) |
| `panel/referrals.blade.php` | `referrer_id` (number) |
| `panel/site.blade.php` | `image` (file), `icon` (file), `message` (textarea), `{{ $key }}` (checkbox), `{{ $key }}` (textarea), `{{ $key }}` (text) |
| `panel/theme.blade.php` | `zip` (file), `{{ $field }}` (checkbox) |
| `panel/users.blade.php` | `enabled` (checkbox) |
| `panel/verification.blade.php` | `response` (justificativa de rejeição; identificador varia por solicitação) |

## Fontes de campos dinâmicos

- `resources/views/livewire/admin-user-table.blade.php`: pesquisa de usuários, escolha das colunas e quantidade de registros por página.
- `resources/views/components/table-components/select.blade.php`: seleção de usuários na tabela; os controles de linha são gerados para cada conta.
- `app/Services/PublicSiteContent.php`: grupos, rótulos, tipos e limites dos campos editáveis da página pública.
- `app/Services/ThemeOptions.php`: oito opções de personalização de tema e suas permissões.
- `app/Http/Livewire/UserTable.php` e componentes da tabela: filtros e ações por usuário.
- `app/Http/Controllers/AdminController.php`: persistência e validação dos formulários administrativos.
- `app/Http/Controllers/GithubThemesController.php`: configuração e instalação de temas do GitHub.

## Limites da auditoria

A inspeção estática indica locais e nomes; não substitui testes de acesso, validação visual, permissões e efeitos de cada controle em cada configuração. As caixas foram adicionadas apenas onde seu conteúdo foi revisado; os demais controles exigem avaliação individual.
