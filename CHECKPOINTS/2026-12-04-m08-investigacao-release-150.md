# Checkpoint — 04/12/2026 — M08 investigação / Sinapses 1.5.0

**Revisões de governança:** mestre 001 + transição 002 aprovada 03/12/2026 + PDC-001 rev001 (registro histórico 868aedd61c851349651871e862df402c9f928f7d). **Duração ativa mensurável:** desconhecida. Não representa encerramento do PDC.

## Finalidade e tarefa

O software existe para converter perguntas em investigações de relações de conhecimento com proveniência, hipóteses, evidências, contradições e revisões verificáveis; a visualização 3D é meio, não fim. Foram respondidas dez perguntas de produto em docs/EVOLUCAO_INVESTIGACAO_ORIENTADA.md, PR Sinapses #27, merge `6463de96913561a4aa696cff246e5609f79ba131`. Issue #26 e Web PR #595.

## SHA de leitura integral / base recuperada

| Documento/objeto | SHA conferido |
|---|---|
| Sinapses main antes do ciclo | `7e59401fa3f5d99f997599867bf598fda78ec70b` |
| Sinapses main após PR #27 | `6463de96913561a4aa696cff246e5609f79ba131` |
| Manager main antes | `fe5d2330d72bec819b2f1ea151187237f6870399` |
| Manager main após #595 | `86ce741ffb2df1ed0db73457920f3f343e6c7260` |
| Instruções projeto | `314d5c6523be7426b6edd091f3454ebfdafe8a7f` |
| AGENTS Sinapses | `c10a615e178d74e1b4c163a57ffa38a9cab4e036` |
| Mestre | `431ba973e1f34a00a01258eeea481922105e93ba` |
| Revisão 002 | `e355dc73be1167d93328433c92149c2c15e0e0ff` |
| PDC-001 | `d5db05a9a51986eff4029e29bb52fbfb2eeaaf8e` |
| Ontologia | `f6b1562c7fe3c228602fbd4eb995ce46a32aa941` |
| PROGRESS anterior | `47176291b3f63b05b5b49e396a4a0ed453b7d094` |
| PROGRESS atualizado nesta branch | `20cd5d8b9980ae6e5075772edcc7498d2e150df9` |
| Manager manual | `b7afc59f7cf97c84b4903312346f063433fcaa5c` |
| Manager MODULES / API | `effacde4640b0fc6a668d041bad0217bea4d1738` / `0136d4d9686029666e3168d72888cff186ce5052` |
| Manager módulo antigo | `143d7a6762f5012f513edab547a582a8c7a7971f` |
| Manager workflow release | `17add004c130814c1da62f230fe7fbb07ab97c4b` |
| Checkpoint anterior | `43fdb3c33846e11a2deada83d537cabaffcc61b3` |

Demais documentos PLAN, STATE, TASKS, CONCEPTS, DECISIONS, RESEARCH, LOG, VALIDATION e DELIVERABLES foram consultados em main (SHAs em commits de árvore; estado anterior preservado). Não repetir leitura de blobs idênticos por simples checkpoint.

## Ciclo executado

- **READY:** questão R10/R07, leitura de sample e contrato Manager, conferência de trabalho concorrente. Sem PR ativo equivalente.
- **Implementar:** Web branch `sinapses/investigation-dossier-20261204`, commits `0d9bcb54bcdf4d5446712c5a0fa4629cedf52f0f` (dossiê), `160c64810b59bdbeafe2c73219c741b727d25ef0` (testes), `8a38c6cf759f2aeefe04995174a8c7056d353ae5` (catálogo 1.5.0) e `053960fd982c08bbab8c7eccfb39e09c7d879a6e` (Manager 0.3.58).
- **Teste/segurança:** HEAD `053960fd982c08bbab8c7eccfb39e09c7d879a6e`, CI interface [47276476589](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276476589) PASS incluindo `JPM_SINAPSES_INVESTIGATION=PASS`, galeria [47276476480](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276476480) PASS + `SINAPSES_CLEAN_ROOM_MEDIA=PASS`, ECC [47276476483](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276476483) PASS.
- **Integrar:** Web PR #595 merge `86ce741ffb2df1ed0db73457920f3f343e6c7260`, sem rebase destrutivo; Sinapses #27 merge `6463de96913561a4aa696cff246e5609f79ba131`, CI geral 47276597362, schema 47276597256, ECC 47276597202 success.
- **Publicar/readback:** Web release [47276653888](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276653888) success; `JPM_RELEASE_READBACK=PASS 0.3.58 cd0dc6d6ef029c8877018ec15027f6b393bd24ec6a67742138b18f20be5a5601`; `JPM_MODULE_SYNC_ATTEMPT=1 HTTP_200`; `JPM_MODULE_SYNC_LIVE=PASS 0.3.58 19`; `JPM_MODULE_SELECTION sinapses 1.5.0 1.5.0 True False`; `JPM_MODULE_INTEGRITY_LIVE=PASS 17 19`. Monitor `JPM_MONITOR_LIVE=PASS 76`. A falha histórica HTTP503 não ocorreu nesta sincronização; não supor a causa.
- **Restrições de produção:** nenhuma DDL/DML do banco Wiki, nenhuma credencial exposta, nenhum custo novo, nenhum login paralelo. Acesso real humano ao dossiê pelo navegador e persistência do R10 não homologados.
- **Resultado de requisito:** R10/R07 evoluíram parcialmente; nenhuma aprovação integral nova. Meta operacional de 1 requisito ACCEPTED/ciclo não cumprida.

## Contagem de marcos distintos e homologação

| Indicador | Antes | Avanço | Acumulado |
|---|---:|---:|---:|
| Implementação M01–M08 | 7 | +1 (M08) | 8 |
| Testes dos marcos | 7 | +1 (M08) | 8 |
| Integração em main | 7 | +1 (M08) | 8 |
| Código com seleção ativa comprovada (Manager) | 4 | +2 (M07 e M08) | 6 |
| Homologação integral | 1/18 = 5,56% | +0,00 p.p. | 1/18 = 5,56% |

O M07 era testado e integrado anteriormente; agora teve seleção ativa comprovada junto ao M08. Nenhuma duplicação de implementação/integracão. A seleção ativa do módulo não equivale à homologação funcional completa nem prova banco Wiki.

## Matriz R01–R18 (anterior → avanço deste ciclo → acumulado)
| ID | Estado anterior | Avanço do ciclo | Estado acumulado e pendências |
|---|---|---|---|
| R01 | Parcial: módulo autossuficiente e schema em staging | Sem nova mudança de independência | Parcial: instalação limpa integral e SQL Wiki real |
| R02 | Parcial: catálogo e contrato SQL sem CRUD no Manager | Leitura da pergunta; sem criação/edição | Parcial: CRUD e tipos configuráveis |
| R03 | Parcial: versionamento experimental | Origem e revisão exibidas, sem operações de histórico | Parcial: deduplicação, edição em massa, concorrência e ACL |
| R04 | Parcial: 18 SVG no pacote, seis da amostra | Seleção 1.5.0 comprova código da galeria ativo; testes mantidos | Parcial: upload, licenças, N:N e mídia integral |
| R05 | Parcial: referências pesquisáveis | Referências do estudo exibidas no dossiê sem atribuí-las como prova da hipótese | Parcial: import/export BibTeX/RIS/CSL-JSON e citações |
| R06 | Parcial: sinapses e caminhos no catálogo | Dossiê lista somente sinapses explícitas por classificação | Parcial: CRUD integrado ao banco Wiki |
| R07 | Parcial: tipos epistemológicos no catálogo | Hipóteses discriminadas, ausência de conclusão explícita, regressão PASS | Parcial: refutação, evidências e aprovação persistidas |
| R08 | Parcial: grafo 3D/2D e caminhos | Sem mudança visual no grafo | Parcial: filtros, histórico e carga |
| R09 | Pendente: IA opcional | Nenhuma geração ou aprovação por IA | Pendente: sugestões rastreáveis, GraphRAG/agentes |
| R10 | Parcial: 16 portas e estrutura SQL | Dossiê interno por ID com pergunta/origem/fontes/sinapses; testes e seleção em produção PASS | Parcial: CRUD, evidências por hipótese, persistência e ACL |
| R11 | Parcial: texto/caminhos/metadados | Resultado de pesquisa direciona à pergunta exata | Parcial: semântica, arquivos e similaridade |
| R12 | Parcial: editorial/TTS e staging | Sem alteração de publicações ou aprovações | Parcial: fluxo editorial, impacto e aprovações |
| R13 | Parcial: interface responsiva | Rota de dossiê dentro da página única do Manager, render testado | Parcial: PWA e testes reais de dispositivos |
| R14 | Parcial: matriz tecnológica e benchmarks | Nenhuma mudança de stack nem benchmark produtivo | Parcial: desempenho/carga da solução final |
| R15 | Parcial: autenticação Manager e pré-vistoria SQL | Rejeição de IDs/duplicatas/arestas ocultas e HTML inseguro em testes | Parcial: ACL granular, auditoria persistida e uploads |
| R16 | Parcial: schema testado e acervo staged | Nenhuma DDL/DML ou migração Wiki real | Parcial: backup/restore completo, isolamento e banco vivo |
| R17 | Parcial: CI e OIDC; sync antes HTTP503 | CI/ECC PASS, release readback, modules.sync HTTP200, seleção 1.5.0 e integridade PASS | Parcial: instalação limpa total, workflow editorial e aceites integrais |
| R18 | Aceite histórico 1/18 | Continuidade documental/ledger atualizados; sem segunda homologação | Aceite histórico preservado; auditoria final pendente |


## Impedimentos e próxima tarefa READY

R10 continua sem CRUD durável, evidências por janela, ACL e testes em SQL real. R01/R16 necessitam integração Manager do SchemaV1/Store via cofre Wiki e preflight real, com isolamento `sinapses_`, backup/restore e instalação limpa. Acervo: 16 estudos não reconciliados na amostra ativa; EST-000 e exclusão EST-022/023 preservados. R09 IA opcional pendente. Próxima frente: persistência/CRUD sem login paralelo, em CI efêmero MariaDB/MySQL, e somente depois migração real com gates; em paralelo recuperação de acervo e ACL. Não desativar o PDC.
