# Fila de tarefas

> **Vigência:** [Revisão 002 — transição normativa](docs/REVISAO_002.md) e PDC-001 prevalecem sobre disposições anteriores conflitantes. Registros históricos não autorizam implantação paralela, novo login ou credenciais fora do cofre Manager.
Estados: READY, IN_PROGRESS, BLOCKED, VALIDATED, PENDING. Não marque VALIDATED sem evidência.
| ID | Entrega | Dependência | Estado | Evidência / condição de aceite |
|---|---|---|---|---|
| T00 | Governança inicial | — | VALIDATED | protocolo 001 e readback 13 arquivos, checkpoint 762aabd |
| T01 | Inventário, matriz e infraestrutura Web | T00 | VALIDATED | docs/REQUISITOS.md, MATRIZ_TECNOLOGICA.md, INVENTARIO_JAMPETER_WEB.md; validação documental |
| T02 | CI do piloto SQL isolado | T01 | VALIDATED | PR #9, merge 05ce334c9522f14b70351b7e6ff78b901cbe5da9; run 46838868698/job 143314029070, MYSQL_GRAPH_PILOT PASS; 3 BENCH, 111005 nós/555005 arestas; escopo experimental |
| T03 | Diagnóstico host-side, versão e grants | T01 | BLOCKED | diferida por decisão do proprietário; só necessária à integração final; custódia preservada e SQL real não validado |
| T04 | Ontologia e contrato de dados preliminar | T01 | VALIDATED | PR #8, merge 60279a77fd2015fd18f3d82009c14090f1640c46; 16 testes sintéticos PASS; não schema definitivo |
| T05 | Provisionamento e integração do banco definitivo | T03,T18,T16 | BLOCKED | diferida até implementação/homologação; isolamento, grants, recuperação real e migração |
| T06 | Diretório Drive independente | T00 | VALIDATED | criação e readback autenticados, acesso privado confirmado; ID/URL omitidos do Git público |
| T07 | CRUD informações/sinapses e revisão | T18,T19,T07a | IN_PROGRESS | T07b validada; T07c auditoria durável e ACL pendentes |
| T08 | Arquivos, links, biblioteca e bibliografia | T07 | PENDING | R04/R05, licença, hash, citações/exportação |
| T09 | Pesquisa, grafo 2D/3D e mobile | T07,T08 | PENDING | R08/R11/R13; filtros, caminhos, acessibilidade e carga |
| T10 | IA, agentes e investigações | T07,T08,T09 | PENDING | R09/R10; rastreabilidade e revisão humana |
| T11 | Editorial, amostra importada e exportação | T07–T10 | PENDING | R12/R16; preservar originais e aprovações |
| T12 | Homologação, auditoria, publicação aprovada | T05–T11 | PENDING | R01–R18 e seções 20/23, segurança, backup, release/HTTPS |
| T13 | Rotina autônoma e checkpoints | T00 | IN_PROGRESS | agendamento ativo; primeira execução completed, somente leitura; falta comprovar retomada produtiva e checkpoint automático |
| T14 | Integração inicial ECC | T00 | VALIDATED | Issue #5, PR #6, merge 9eba0ced4cbc7d541c95f19f7e1dd7ff1ac41158; CI e AgentShield PASS, 1 arquivo examinado |
| T15 | Ampliar cobertura e integridade da auditoria ECC | T14 | READY | identificar arquivos reconhecidos, verificar tarball/dependências e cobertura; manter testes funcionais e segurança independentes |
| T16 | Backup lógico e restauração do piloto | T02 | VALIDATED | PR #11, run 46899303531, 8 tabelas/10 registros, digest e rollback PASS; escopo experimental |
| T17 | Homologação MariaDB e compatibilidade dos pilotos | T02,T16 | VALIDATED | PR #13, run 46909703836, MariaDB 10.11.14; grafo e recuperação PASS |
| T18 | Persistência versionada portável de desenvolvimento | T04,T17 | VALIDATED | PR #15, run 46911774582, 23 PASS por engine |
| T19 | Admin inicial e troca obrigatória de senha | T18 | VALIDATED | PR #17 integrado, run 46917219937 PASS em MariaDB/MySQL |
| T07a | Interface web de primeiro acesso | T19 | VALIDATED | PR #19, run 46920664077, 22 verificações por engine |
| T20 | Publicação inicial de acesso no site | T07a, runtime e publicador | BLOCKED | Web #556: admin.status 503 database_unavailable; PR #557 draft; sem deploy |
| T07b | Editor inicial de informações e sinapses | T18,T19,T07a | VALIDATED | PR #21, matriz 46925792430, KNOWLEDGE_EDITOR_FLOW PASS em ambos engines |
| T07c | Auditoria durável e ACL de operações | T07b | READY | definir matriz de permissões, eventos append-only e testes de autorização; sem produção |

Escolha automaticamente a tarefa READY de maior impacto sem sobreposição. Se T02 ou T03 dependerem de terceiro, registre BLOCKED e prossiga T04/T06, sem abrir outro fluxo concorrente. Atualize critérios e decomponha tarefas em subitens quando necessário.


## Fila Rev002 — 04/12/2026
T03 substituído na arquitetura atual pelo preflight Wiki do módulo; código ativo, prova de execução real/grants pendente. T19/T07a/T20 legados históricos, não criar login ou app paralelo. R11 texto e caminhos em produção, semântica e arquivos pendentes. Staging acervo #23/#24 validado no snapshot, recuperar 18 mídias e reconciliar 16 estudos; sem publicação automática. READY: migração versionada e CRUD Manager em CI efêmero, acervo, ACL, bibliografia. Ver [PROGRESS.md](PROGRESS.md).


T05-dev Rev002: schema/store #25 CI validada e main integrada; T05-prod pendente. T08-acervo: 18 SVG verificados, staging e manifesto Web #578; integração ao runtime, estado vivo e demais mídias pendentes. READY: adaptador Manager/ACL e pacote de mídia. Não reativar login legado.


Rev002 M07 — galeria SVG no bundle, Web #580/#583 PASS e main; seleção do módulo 1.4.0 BLOCKED por modules.sync 503. READY: resolver/diagnosticar gateway, ativação com readback, integração SQL Wiki, ACL, bibliografia. O teste de sala limpa cobre apenas a galeria.

## Fila posterior à entrega M08 — 04/12/2026
- **M08 / R10-R07 — entrega parcial validada e ativa:** dossiê por pergunta, fontes de origem, relações explícitas e limites epistemológicos; Web #595 merge `86ce741ffb2df1ed0db73457920f3f343e6c7260`; CI interface 47276476589, mídia 47276476480, ECC 47276476483 PASS, release/seleção 47276653888 PASS. **Não marcar R10 ou R07 ACCEPTED**.
- **READY prioritária — R10/R02/R16:** adaptar o VersionedStore ao módulo Manager sem segunda autenticação; modelar CRUD de janelas com validação de acesso, edição otimista e rastreabilidade, usando apenas CI MariaDB/MySQL efêmero até preflight/grants Wiki real. Critérios: persistência isolada `sinapses_`, histórico, CSRF, ACL, teste de conflito/revisão, rollback e backup/restore; sem tocar Wiki.
- **READY independente — acervo e fontes:** reconciliar 16 estudos históricos não incorporados à amostra, distinguir ativos/excluídos (EST-022/023 fora de mapas e publicações), migrar mídias com hash e proveniência; sem autoaprovação editorial.
- **READY independente — ACL e auditoria:** definir permissões baseadas na sessão Manager e eventos append-only, sem login paralelo.
- **Pendências gerais:** biblioteca/bibliografia import-export, semântica, IA opcional, PWA, instalação limpa integral e aprovação R01–R18. Histórico 1/18, 5,56%; progresso cumulativo [PROGRESS.md](PROGRESS.md).

## Fila Rev002 pós-M09 — 04/12/2026
M09 R10: PR #29 merge 774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c; SchemaV1::inspect somente leitura e InvestigationService interno com identidade/ACL injetadas, janelas privadas, evidências pró/contra, revisão otimista e histórico. CI MariaDB/MySQL 47278660803 PASS (SINAPSES_INVESTIGATION_STORE=PASS), CI geral 47278660929 PASS, ECC 47278660819 PASS. Sem bundle ou publicação do Manager neste ciclo, sem conexão Wiki real, grants, DDL/DML em produção, novo login ou autorização editorial. Sinapses 1.5.0 continua última seleção ativa comprovada (47276653888). Acumulado M01-M09 9 implementados, 9 testados, 9 integrados main, 6 com código ativo comprovado; requisitos integrais 1/18 (5,56%) histórico, +0,00 p.p. Próximo READY: integrar serviço ao módulo Manager e callbacks reais de sessão/ACL/CSRF/auditoria, pré-vistoria Wiki e instalação limpa, sem migração automática. Ver PROGRESS.md e CHECKPOINTS/2026-12-04-m09-r10-store-gate.md. Tempo ativo não mensurado.
R10/R07/R15/R16 permanecem parciais. READY: adaptador de identidade Manager; READY independente: reconciliação de 16 estudos, fontes e bibliografia. BLOCKED para migração Wiki real até grants/backup/autorização.

## Rev002 / M10 — fila de continuidade 04/12/2026
04/12/2026, M10: Web PR #599 merge e1b6184817bc08f880e5019a3c2cdcc8ec6ea173, Sinapses 1.6.0 compilou código de SchemaV1/VersionedStore/InvestigationService no módulo único (sem runtime include) e expôs diagnóstico autenticado/CSRF, somente leitura, de identidade/SELECT 1/grants/schema. CI interface 47315282865, galeria 47315282744, ECC 47315282894 PASS; OIDC release 47315377059 completed/success: JPM_RELEASE_READBACK=PASS Manager 0.3.65, JPM_MODULE_SYNC_LIVE=PASS HTTP200, JPM_MODULE_SELECTION sinapses 1.6.0 1.6.0 True False, JPM_MODULE_INTEGRITY_LIVE=PASS 17/19. Código M09 incluído, mas CRUD vivo NÃO habilitado. Sem conexão real Wiki testada, DDL/DML, migração, alteração editorial, novo login ou custo. Marcos acumulados 10 implementações/10 testados/10 main/7 com código ativo comprovado; homologação integral histórica 1/18=5,56% (+0,00 pp). Duração ativa desconhecida. Matriz R01–R18 e limites em PROGRESS.md e CHECKPOINTS/2026-12-04-m10-storebundle-160.md.
- VALIDATED escopo M10: empacotamento autossuficiente e diagnóstico de estrutura por POST CSRF, sem escrita.
- READY prioritário R10/R15: ativar ACL por registro baseada na sessão Manager e auditoria durável e implementar editor de janelas privadas após preflight e migração autorizada.
- BLOCKED implantação SQL real: falta comprovante de grants Wiki, schema instalado, backup/restore e gate de migração; não executar DDL automaticamente.
- READY independente: reconciliar 16 estudos, bibliografia e mídias, EST-000 preservado e EST-022/023 excluídos do ativo.
Meta de 1 requisito integral novo não cumprida; preservar R01–R18.

## Retomada de 07/12/2026 — M10, acervo e M11

- Checkpoint M10 na main de Sinapses desde `1f0781677c6a8949f5a63addc8edc8a68064454a` (PR #31). O checkpoint é histórico, não fixa a versão atual do Manager.
- **Acervo de 16 estudos: reconciliado no pacote.** A fonte de build Web `sinapses_acervo.py` (blob `4bb95c519cc92c1538f02cc97f6ca727fa868da6`) verifica proveniência, 21 estudos ativos (5 anteriores + 16 incorporados) e preservação do EST-000 rev.15. O [job de produção](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47737891567/job/146362116817) registra `JPM_SINAPSES_ACERVO_IMPORT=PASS 21 5`, `JPM_SINAPSES_ACERVO_GRAPH=PASS 16 16 66` e Sinapses 2.1.1 selecionado com hash válido no Core 0.3.188. Não repetir importação; este resultado não homologa biblioteca, bibliografia ou revisão editorial. EST-022/023 ficam fora do módulo ativo.
- **M11:** adaptador verificável de identidade/ACL em desenvolvimento no repositório técnico, sem rota ou deploy. Ver [checkpoint](CHECKPOINTS/2026-12-07-m11-investigation-access.md) e PR #32 para o estado do CI na revisão correspondente. Próximo READY: ligar à sessão Manager e aos grants reais, com erros sanitizados, autorização por entidade, proteção CSRF e auditoria de mutações testadas em banco descartável. **BLOCKED para Wiki real** até evidências de privilégios, backup/restauração, isolamento e autorização de migração. R10/R15/R16 permanecem parciais.
