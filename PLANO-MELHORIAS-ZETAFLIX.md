# Plano de melhorias reais — ZetaFlix

**Objetivo:** tornar o ZetaFlix mais previsível e seguro, com configuração online e importação assistida/automática de filmes, séries, temporadas e episódios, integrada ao Omegadb.

**Estado observado na cópia local:** versão 1.4.11. O tema já inclui Omegadb 1.0.2, ferramentas de importação manual, geração de temporadas/episódios e atualização de metadados via AJAX. Portanto, o trabalho começa por estabilizar e completar essas funções existentes, evitando criar um segundo importador incompatível.

## Fase 1 — Configuração e diagnóstico do Omegadb

- Criar uma página de diagnóstico que mostre a conexão com as fontes configuradas, versão do Omegadb, cache, cron e permissões necessárias.
- Permitir configurar e testar credenciais do provedor sem expor o valor salvo; retirar chaves de API fixas do código e migrar configurações existentes sem apagá-las.
- Mostrar limites e erros da API com mensagens úteis; registrar detalhes técnicos sem gravar chaves ou tokens nos logs.
- Definir fontes oficiais de metadados e regras para imagens. Não buscar nem gerar automaticamente URLs de reprodução de fontes não autorizadas.

**Aceite:** administrador testa conexão pelo painel; configurações são alteráveis pela interface sem editar arquivos; credenciais ficam mascaradas; falha de API não derruba o painel nem grava metadados incompletos.

## Fase 2 — Importação assistida de filmes e séries

- Pesquisar por título ou identificador do provedor e pré-visualizar os dados antes de importar.
- Importar para os tipos de conteúdo corretos do tema, com título, sinopse, data/ano, idioma, classificação, identificadores, gêneros, elenco e imagens disponíveis.
- Detectar duplicatas pelo identificador externo e oferecer atualizar o registro existente ou cancelar; não criar duplicata silenciosamente.
- Criar como rascunho por padrão, com publicação automática opcional e explícita nas configurações.
- Tornar a operação idempotente: repetir a mesma importação não cria outro post nem apaga campos preenchidos manualmente.

**Aceite:** importar um filme e uma série de teste duas vezes produz um único registro de cada; campos customizados e links existentes permanecem intactos.

## Fase 3 — Importação hierárquica de séries, temporadas e episódios

- Após importar/selecionar uma série, listar temporadas disponíveis e permitir selecionar uma, várias ou todas.
- Importar temporadas e episódios com identificadores externos, ordem, número de temporada/episódio, nome, sinopse, data de exibição e imagens quando disponíveis.
- Vincular cada temporada à série e cada episódio à série e à temporada correta; tratar especiais/temporada zero conforme configuração.
- Detectar duplicatas por série + temporada + episódio + identificador externo.
- Exibir prévia e contagem antes da operação; permitir importar apenas novos itens ou atualizar campos de metadados selecionados.

**Aceite:** uma série de teste mantém relações corretas após importação repetida; episódios não ficam órfãos e não são associados a outra série/temporada.

## Fase 4 — Fila, execução em lotes e recuperação

- Executar importações extensas em lotes pequenos fora de uma única requisição web, com fila e progresso visível no painel.
- Oferecer pausar, continuar e cancelar; registrar início, itens concluídos, ignorados e falhas com motivo.
- Retomar após timeout ou falha de hospedagem sem repetir itens já concluídos.
- Aplicar limite de requisições, backoff em erro temporário, cache e deduplicação das tarefas.
- Disponibilizar modo de simulação que mostra o que seria criado/alterado sem gravar conteúdo.

**Aceite:** uma execução interrompida pode ser retomada e termina sem duplicatas; falha em um item não cancela o restante do lote.

## Fase 5 — Automação configurável

- Permitir cadastrar listas/IDs e regras de importação: tipos aceitos, idioma, intervalo, status inicial, categorias e política de duplicatas.
- Agendar descoberta/importação periódica apenas para fontes e coleções escolhidas pelo administrador.
- Definir limites por execução e janela horária para ser compatível com hospedagem compartilhada.
- Manter revisão manual como padrão; publicação automática exige ativação explícita e fica registrada na auditoria.
- Mostrar última execução, próxima execução, falhas e botão seguro de reprocessamento.

**Aceite:** tarefa agendada executa pelo cron documentado, respeita os limites e produz relatório; com a automação desligada, nenhuma importação ocorre sozinha.

## Fase 6 — Compatibilidade e migração do Omegadb

- Documentar o mapeamento entre dados do provedor, post types, taxonomias e post meta usados pelo ZetaFlix.
- Preservar os dados atuais e suportar registros sem identificador externo.
- Fazer migrações aditivas, com prévia, backup e caminho de reversão; não renomear nem apagar metadados existentes sem plano explícito.
- Testar importação, edição manual, atualização de metadados, cache e geração de páginas de série/temporada/episódio em conjunto.

**Aceite:** instalação atualizada mantém posts e páginas existentes; a suíte de regressão confirma renderização e navegação dos quatro tipos de conteúdo.

## Fase 7 — Estabilizar licença e atualizador RZKStore

- Validar e escapar respostas de licença e changelog; restringir pacotes a HTTPS e ao host esperado.
- Alinhar a origem do changelog e das versões com a origem de atualização configurada.
- Cobrir ativação, troca, desativação, licença expirada, limite de ativações, falhas de rede, atualização disponível e tema já atualizado.
- Preservar o envio de `current_version` e provar que o WordPress oferece a próxima versão sem saltar releases.

**Aceite:** pacote inválido/host não autorizado é recusado; licença e atualizador passam pelos cenários automatizados e pelo teste em staging.

## Fase 8 — Homologação e release

- Executar CI para cada alteração: análise estática, testes WordPress, segurança dos handlers AJAX, importação simulada e regressão de dados.
- Homologar em staging com cópia de backup; testar filmes, séries, temporadas, episódios, repetição, pausa/retomada, publicação e atualização do tema.
- Publicar release candidata com changelog e roteiro de reversão; promover a estável somente após o operador confirmar os critérios.

**Aceite:** checklist de staging assinado, sem perda de dados, duplicatas ou falhas críticas abertas; pacote publicado corresponde ao código testado.

## Regras de segurança e operação

- Ações editoriais exigem permissão de edição e nonce válido; configurações de provedores exigem permissão administrativa; os parâmetros são limitados e validados no servidor.
- Sanitizar dados recebidos e escapar toda saída HTML; limitar tamanho, duração e número de chamadas externas.
- Segredos nunca aparecem em tela após salvar, URL, changelog, auditoria ou log.
- Importação de metadados não adiciona automaticamente links de reprodução; mídia e fontes precisam ser fornecidas/licenciadas pelo operador.
- Não executar migração destrutiva nem ativar publicação automática por padrão.

## Ordem imediata

1. Fazer inventário e testes do importador Omegadb atual, incluindo seus handlers AJAX e geração de temporadas/episódios.
2. Corrigir segurança e confiabilidade dos fluxos existentes.
3. Implementar prévia, detecção de duplicatas e importação hierárquica idempotente.
4. Adicionar fila com pausa/retomada e simulação.
5. Só então habilitar agendamento automático configurável e homologar em staging.

“100% funcional” será declarado apenas quando os critérios das fases forem comprovados em testes e staging; a presença de telas ou botões, sozinha, não conta como validação.

## Registro de execução — 11/12/2026

**Fase atual: 1, em andamento.** O inventário local confirmou o Omegadb 1.0.2 e os fluxos manuais existentes. O código local agora identifica o componente como Omegadb 1.0.3 e contém estas entregas preparadas:

- Endpoints AJAX de importação, edição de metadados, vínculo de série/temporada e configurações agora exigem nonce; operações editoriais exigem permissão de edição e configurações/limpeza do cache exigem permissão administrativa.
- O nonce é anexado automaticamente às chamadas AJAX existentes do Omegadb, evitando reescrever o JavaScript minificado.
- A limpeza do cache passou a validar nonce e redirecionar com segurança.
- O vínculo de IDs de séries e temporadas foi corrigido para tratar cache vazio, resultado não encontrado e o tipo `sside` usado pelo botão atual.
- As chaves TMDb e Omegadb são editadas em campos mascarados no painel; deixar o campo vazio preserva a chave salva, e há uma opção explícita para removê-la.
- As consultas administrativas a TMDb e Omegadb passam por um proxy do próprio WordPress, com rotas e parâmetros permitidos limitados; as chaves não são incluídas no objeto JavaScript.
- A tela de configurações inclui um botão para verificar as duas conexões sem devolver credenciais.
- A antiga chave pública fixa do TMDb deixou de ser fallback; instalações que tinham exatamente esse valor são limpas automaticamente na inicialização do tema, preservando chaves próprias.
- Cópias dos arquivos originais estão em `D:\dooplay\zetaflix-backup-20261211-omegadb-security` e `D:\dooplay\zetaflix-backup-20261211-omegadb-server-credentials`.

**Pendente nesta fase:** conferir o comportamento real do proxy e dos campos mascarados em WordPress, validar a verificação de credenciais e tratar os erros/timeouts visivelmente no painel.

**Situação de validação:** alteração apenas local; não foi enviada ao WordPress de produção. Ainda falta validar os fluxos com perfis administrador/editor, testar os dois provedores, importar filme e série, gerar temporada/episódio e conferir a atualização em staging. A cópia de trabalho não tem controle Git e não há PHP CLI disponível neste ambiente; portanto não há validação automatizada nem release pronta. A próxima entrega é a importação idempotente com prévia e revisão antes de criar conteúdo.

## Registro de pacote candidato — 11/12/2026

Foi montado localmente o pacote `zetaflix-1.4.12-rc.2-rzkstore.zip`, com a correção do canal RC no pedido de atualização. O cliente anterior enviava `product=zetaflix`, mas não enviava o canal; assim, o RZKStore podia responder pelo canal Stable e omitir a release RC. O usuário confirmou que instalou a RC2.

**Próxima fase preparada:** `1.4.13-rc.1` introduz uma página própria em Aparência → ZetaFlix Updates para consultar o canal RC e instalar o ZIP com backup temporário e restauração se a cópia falhar. Ela deixa de registrar o pacote no mecanismo de notificações/atualização de temas do WordPress. O WordPress ainda fornece a tela administrativa, autenticação, nonce e transporte HTTPS; não existe tema WordPress que execute fora dessas APIs básicas. A candidata não foi executada em staging, e a compatibilidade com o formato real de resposta do RZKStore, permissões de escrita e instalação ZIP continua pendente de homologação. Não publicar como Stable antes desses passos.

O pacote candidato `zetaflix-1.4.13-rc.1-rzkstore.zip` foi empacotado localmente em 11/12/2026. O fluxo próprio valida HTTPS e host do pacote, licença ativa, versão dentro do ZIP, caminhos e links simbólicos, tamanho comprimido/descompactado, cria cópia temporária dos arquivos do tema e tenta restaurá-la se a instalação não concluir. Ainda não foi executado em staging; não publicar no canal compartilhado antes de validar o formato real do RZKStore, escrita em disco, falhas simuladas e recuperação.

**Correção RC2 preparada:** a RC1 registrava o submenu de atualização a partir de `admin_init`, depois da passagem do menu em algumas instalações; por isso a página não aparecia. A RC2 registra o inicializador no ciclo `init`, antes de `admin_menu`. Como a RC1 não expõe o submenu nem mantém o mecanismo anterior de update-core, a correção precisa ser instalada uma vez pelo fluxo de substituição do tema ou via pacote do RZKStore após confirmar que o endpoint reconhece essa versão.

Pacote local: `zetaflix-1.4.13-rc.2-rzkstore.zip` — SHA-256 `140163BD9F1DEBB77D71A559F0B3CAD4C535FB1FF9BD40A29DE9AD158A7676C43`. Ainda não publicado nem validado em hospedagem.

**RC3 — confirmação de backup do banco:** a página própria de atualização agora exige confirmação explícita de backup recente do banco antes de baixar/substituir o tema; a confirmação também é verificada no servidor. O backup dos arquivos continua automático com tentativa de restauração se a instalação falhar. Pacote local: `zetaflix-1.4.13-rc.3-rzkstore.zip` — SHA-256 `597FB9A7EA6927FE8A521C8C18452BD08A04EDFFA10754B874E9531D160DC55E`. Não publicado nem validado em hospedagem.

**Bloqueio confirmado em produção:** a tela `Aparência → ZetaFlix Updates` está visível na instalação online, mas a consulta ao RZKStore retorna HTTP 404. A investigação do endpoint confirmou que `LicenseController` aceita `get_version`, mas consulta somente `channel=stable` e ignora `channel=rc`, que o cliente próprio já envia. A próxima versão do RZKStore precisa honrar o canal solicitado e preservar esse canal no link temporário assinado de download. Uma correção local foi preparada na cópia `D:\dooplay\rzkstore-theme-rc-support`, planejada para `0.1.3-rc.25`; ainda requer CI e homologação antes de publicar.


## Registro de progresso local — 11/12/2026 (continuação)

- **Fase 1 (Diagnóstico e erros):** adicionada a aba `Diagnostics` em `inc/core/omgdb/tpl/form_setting_diagnostics.php` (versões, cache, WP-Cron e permissões) e mensagens detalhadas de timeout/HTTP 429 em `test_tmdb_connection()` e `test_omegadb_connection()` (`inc/core/omgdb/classes/ajax.php`).
- **Fases 2 e 3 (Idempotência):** `Movies()`, `TVShows()`, `Seasons()` e `Episodes()` em `inc/core/omgdb/classes/importers.php` passaram a reutilizar o `post_id` existente (`VeryTMDb`, `VeryTMDbSE`, `VeryTMDbEP`) via `wp_update_post()` em vez de duplicar registros.
- **Fase 4 (Fila em lotes):** adicionada `OmegadbBatchQueue` em `inc/core/omgdb/classes/queue.php` com criação de fila, execução em lotes (`BATCH_SIZE = 3`), `pause`/`resume`/`cancel` e modo simulação (`dry_run`).
- **Fase 5 (Automação):** adicionada `OmegadbAutomation` em `inc/core/omgdb/classes/automation.php` (desligada por padrão, controlada via `WP-Cron` e endpoints protegidos por `manage_options` + nonce).
- **Integração RZKStore:** mantida intacta em `inc/core/zetathemes/`.
- **Pendente (Fases 6–8):** validação em ambiente WordPress/staging, testes de regressão e homologação do endpoint `channel=rc` no servidor RZKStore.
