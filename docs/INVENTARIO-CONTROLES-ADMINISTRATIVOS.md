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

## Finalidade e efeitos dos grupos auditados

| Área | Finalidade e efeito | Ajuda contextual |
| --- | --- | --- |
| Configurações gerais, painel, aparência, segurança, avançado e rodapé | Os controles gravam chaves de ambiente. Alguns são usados diretamente pela renderização ou pelas rotas; outros pertencem a código legado. | Cada uma das 35 chaves geradas pelos helpers tem texto específico em `resources/lang/*/admin_help.php`; há textos adicionais para página inicial, manutenção, depuração e idioma. |
| E-mail | Os campos selecionam o transporte e os dados de conexão ou do serviço local. O teste envia para a conta administrativa. | Os modos, campos de servidor, remetente, domínio, limite e envelope têm explicações próprias. |
| Personalização da página pública | Marca, favicon e mensagem são salvos separadamente das demais seções. Os campos dinâmicos alteram o conteúdo global; não editam perfis individuais. | Marca, favicon, mensagem e visibilidade das seções têm ajuda; rótulos e textos simples são identificados na tabela de campos. |
| Páginas institucionais | Os três campos editam termos, privacidade e contato. Os campos fazem parte do mesmo formulário e são enviados juntos. | Há ajuda específica em cada página. |
| Temas | A seleção de repositório e token valida o acesso GitHub; o ZIP inicia envio ao ser escolhido; as oito permissões controlam opções de aparência de membros. | Repositório, visibilidade, token, ZIP e cada permissão possuem ajuda. |
| Contas | A criação exige nome, e-mail único e senha inicial. Na edição, senha vazia preserva a atual; perfil, mídia, endereço, tema e papel são alterados para a conta escolhida. | Há ajuda nos três campos de criação e nos campos de edição com consequências específicas. |
| Denúncias e solicitações de selo | A situação de uma denúncia registra uma decisão sem bloquear o membro; a recusa de selo exige motivo e registra o histórico. | Situação, observação e motivo da recusa possuem ajuda. |
| Indicações e tabela de usuários | Os controles identificados são filtros, pesquisa, seleção de linhas, colunas ou quantidade de resultados; não são configurações globais por si só. | Mantidos os rótulos existentes, sem inserir descrições genéricas. |
| Editor de ambiente e arquivo avançado | O editor ENV limita os campos aceitos; o arquivo avançado afeta valores técnicos da aplicação. | Cada campo permitido do ENV e o editor avançado possuem ajuda. |

## Campos dinâmicos da página inicial

Estes controles editam o conteúdo global da página inicial; os perfis individuais não são alterados. Campos de texto alteram o conteúdo indicado pelo rótulo. As chaves de exibição ocultam ou mostram a seção sem apagar os textos salvos.

| Chave | Rótulo | Tipo | Limite |
| --- | --- | --- | --- |
| `nav_features` | Menu: Recursos | texto | 80 |
| `nav_steps` | Menu: Como funciona | texto | 80 |
| `nav_faq` | Menu: Dúvidas | texto | 80 |
| `nav_catalog` | Menu: Catálogo completo | texto | 80 |
| `nav_roadmap` | Menu: Novas ferramentas | texto | 80 |
| `button_explore` | Botão: Conhecer recursos | texto | 80 |
| `button_login` | Botão: Entrar | texto | 80 |
| `button_register` | Botão: Cadastro | texto | 80 |
| `button_dashboard` | Botão: Painel | texto | 80 |
| `button_my_panel` | Botão do menu: Meu painel | texto | 80 |
| `button_learn` | Botão secundário | texto | 80 |
| `hero_eyebrow` | Chamada superior | texto | 120 |
| `hero_title` | Título principal | texto | 120 |
| `hero_accent` | Título em destaque | texto | 120 |
| `hero_description` | Descrição principal | texto longo | 1000 |
| `hero_note` | Mensagem curta abaixo dos botões | texto | 240 |
| `hero_demo_label` | Descrição acessível do exemplo | texto | 150 |
| `show_features` | Exibir seção Recursos | ativação de seção | — |
| `features_eyebrow` | Chamada | texto | 120 |
| `features_title` | Título | texto | 160 |
| `features_intro` | Descrição | texto longo | 700 |
| `feature1_title` | Card 1: título | texto | 100 |
| `feature1_description` | Card 1: descrição | texto longo | 600 |
| `feature2_title` | Card 2: título | texto | 100 |
| `feature2_description` | Card 2: descrição | texto longo | 600 |
| `feature3_title` | Card 3: título | texto | 100 |
| `feature3_description` | Card 3: descrição | texto longo | 600 |
| `show_steps` | Exibir seção Como funciona | ativação de seção | — |
| `steps_eyebrow` | Chamada | texto | 120 |
| `steps_title` | Título | texto | 160 |
| `steps_intro` | Descrição | texto longo | 700 |
| `step1_title` | Etapa 1: título | texto | 100 |
| `step1_description` | Etapa 1: descrição | texto | 400 |
| `step2_title` | Etapa 2: título | texto | 100 |
| `step2_description` | Etapa 2: descrição | texto | 400 |
| `step3_title` | Etapa 3: título | texto | 100 |
| `step3_description` | Etapa 3: descrição | texto | 400 |
| `show_faq` | Exibir perguntas frequentes | ativação de seção | — |
| `faq_eyebrow` | Chamada | texto | 120 |
| `faq_title` | Título | texto | 160 |
| `faq1_question` | Pergunta 1 | texto | 160 |
| `faq1_answer` | Resposta 1 | texto longo | 800 |
| `faq2_question` | Pergunta 2 | texto | 160 |
| `faq2_answer` | Resposta 2 | texto longo | 800 |
| `faq3_question` | Pergunta 3 | texto | 160 |
| `faq3_answer` | Resposta 3 | texto longo | 800 |
| `show_final` | Exibir chamada final | ativação de seção | — |
| `final_eyebrow` | Chamada | texto | 120 |
| `final_title` | Título | texto | 160 |
| `final_description` | Descrição | texto longo | 800 |
| `footer_home` | Texto do link: Início | texto | 80 |
| `footer_terms` | Texto do link: Termos | texto | 80 |
| `footer_privacy` | Texto do link: Privacidade | texto | 80 |
| `footer_contact` | Texto do link: Contato | texto | 80 |

## Tipos de bloco

Os formulários `resources/views/admin/linktype/create.blade.php` e `resources/views/admin/linktype/edit.blade.php` permitem configurar ícone, identificador, título, descrição e parâmetros. O identificador fica somente para leitura na edição; os parâmetros são opcionais e, quando preenchidos, devem ser JSON válido. O servidor restringe essas operações ao administrador. As caixas explicam individualmente cada campo.

## Limites da auditoria

A inspeção estática indica locais e nomes; não substitui testes de acesso, validação visual, permissões e efeitos de cada controle em cada configuração. As caixas foram adicionadas apenas onde seu conteúdo foi revisado; os demais controles exigem avaliação individual.

## Permissões dinâmicas de temas

Cada chave abaixo autoriza o membro a editar o atributo correspondente. Ao desativá-la, o valor previamente salvo não é apagado, mas deixa de ser aplicado enquanto a permissão estiver desativada. A seleção e os valores são validados pelo servidor.

| Chave | Atributo |
| --- | --- |
| `background_color` | Cor de fundo da página |
| `text_color` | Cor do texto da página |
| `button_color` | Cor dos botões |
| `button_text` | Cor do texto dos botões |
| `font_family` | Fonte da página |
| `button_style` | Estilo dos botões |
| `border_radius` | Arredondamento dos botões |
| `spacing` | Espaçamento entre botões |
