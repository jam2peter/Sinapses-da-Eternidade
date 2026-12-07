# Inventário de entregas
| ID | Entrega | Local | Estado |
|---|---|---|---|
| E00 | Protocolo e governança | docs/PROTOCOLO_MESTRE.md, AGENTS.md, docs/CONTINUIDADE.md | Validada documentalmente |
| E01 | Inventário de requisitos e matriz | docs/REQUISITOS.md, docs/MATRIZ_TECNOLOGICA.md | Validada documentalmente |
| E02 | Inventário da infraestrutura | docs/INVENTARIO_JAMPETER_WEB.md, docs/INFRAESTRUTURA.md | Validada documentalmente |
| E03 | Piloto MySQL | PR #9 integrado; experiments/mysql-graph/; docs/PILOTO_MYSQL.md | VALIDATED no escopo experimental; 3 BENCH, 111005 nós/555005 arestas; run 46838868698 |
| E04 | Diagnóstico externo | [Web #550](https://github.com/jam2peter/JamPeter-Web-Infrastructure/pull/550) | CI PASS, runtime TCP falhou |
| E05 | Governança autônoma | arquivos raiz e CHECKPOINTS/ | Documentos conferidos e agendamento ativo; primeira execução agendada ainda não verificada |
| E06 | Modelo definitivo e aplicação | fases F02–F11 | Pendentes |
| E07 | ECC AgentShield e práticas de engenharia | docs/ECC.md, AGENTS.md, .github/workflows/ecc-agentshield.yml, PR #6 | Integrada; auditoria inicial PASS com cobertura limitada |
| E08 | Contrato lógico v1 e testes | docs/CONTRATO_DADOS.md, experiments/ontology/contract.py, tests/estudos/test_knowledge_contract.py, PR #8 | Integrado; 16 testes novos PASS, escopo sintético |
| E09 | Extensão de diagnóstico host-side | PR central #551 | Fonte validada, 7 workflows PASS; draft, sem instalação real |
| E10 | Diretório independente Google Drive | Pasta Sinapses da Eternidade na raiz do Drive do proprietário | VALIDATED: criação, readback, acesso privado; URL não publicada |
| E11 | Backup e restauração experimental | docs/PILOTO_RECUPERACAO.md, experiments/mysql-graph/backup_restore.php, PR #11 | VALIDATED: oito tabelas, digest, rollback e restauração exata; sem produção |
| E12 | Homologação MariaDB | docs/HOMOLOGACAO_MARIADB.md, .github/workflows/mariadb-homologation.yml, PR #13 | VALIDATED: grafo, recuperação, autenticação local; sem persistência durável ou produção |
| E13 | Editor protegido inicial | docs/EDITOR_CONHECIMENTO.md, app/admin/knowledge.php, PR #21 | VALIDATED no escopo inicial; matriz 46925792430 PASS; sem produção |
Atualize o inventário com caminho, SHA, testes, escopo e limitações a cada entrega. Nenhuma implantação da nova aplicação ocorreu.


## Revisão 002
Marcos cumulativos M01–M05 e G01, com estados e evidências não duplicados: [PROGRESS.md](PROGRESS.md). O inventário E00–E13 é histórico, não confundir com o módulo atual. Staging #23/#24 integrado; quatro marcos funcionais de código ativo no Sinapses 1.3.0.


Rev002 M06 — app/manager/SchemaV1.php e VersionedStore.php, #25, CI 47259944682. M05 ampliado — Web #578 manifesto e recuperação de 18 SVG, sem novo marco duplicado. Ver PROGRESS.md.


Rev002 M07 — galeria 1.4.0 com 18 SVG no módulo autocontido, seis visíveis, Web #580 e #583, CI 47261648092/47262218177, núcleo publicado em 47261945487, seleção ativa bloqueada por 503. M05 staging mantém contagem única; detalhes em PROGRESS.md.

Rev002 **M08 — dossiê interno de investigação orientada à pergunta**: Web PR #595 merge `86ce741ffb2df1ed0db73457920f3f343e6c7260`; arquivos `deployments/jpm-independent/modules/sinapses.php`, `test-sinapses-interface.php`, `catalog.json`, `VERSION`; versão Sinapses 1.5.0 / Manager 0.3.58. Implementação, teste e integração da funcionalidade concluídas no escopo de leitura; CI 47276476589, galeria 47276476480, ECC 47276476483 PASS. **Código ativo selecionado em produção**, prova 47276653888 `JPM_MODULE_SYNC_LIVE=PASS`, `JPM_MODULE_SELECTION sinapses 1.5.0 1.5.0 True False`, hash íntegro. Registro conceitual Sinapses #27 merge `6463de96913561a4aa696cff246e5609f79ba131`. M07 galeria **não foi reimplementado**, passou apenas a ter seleção ativa comprovada no mesmo release. M08 não completa R10/R07, sem SQL/CRUD/autenticação paralela. Contar M01–M08 em [PROGRESS.md](PROGRESS.md), checkpoint em [CHECKPOINTS/2026-12-04-m08-investigacao-release-150.md](CHECKPOINTS/2026-12-04-m08-investigacao-release-150.md).

## Rev002 M09 — serviço funcional em desenvolvimento
M09 R10: PR #29 merge 774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c; SchemaV1::inspect somente leitura e InvestigationService interno com identidade/ACL injetadas, janelas privadas, evidências pró/contra, revisão otimista e histórico. CI MariaDB/MySQL 47278660803 PASS (SINAPSES_INVESTIGATION_STORE=PASS), CI geral 47278660929 PASS, ECC 47278660819 PASS. Sem bundle ou publicação do Manager neste ciclo, sem conexão Wiki real, grants, DDL/DML em produção, novo login ou autorização editorial. Sinapses 1.5.0 continua última seleção ativa comprovada (47276653888). Acumulado M01-M09 9 implementados, 9 testados, 9 integrados main, 6 com código ativo comprovado; requisitos integrais 1/18 (5,56%) histórico, +0,00 p.p. Próximo READY: integrar serviço ao módulo Manager e callbacks reais de sessão/ACL/CSRF/auditoria, pré-vistoria Wiki e instalação limpa, sem migração automática. Ver PROGRESS.md e CHECKPOINTS/2026-12-04-m09-r10-store-gate.md. Tempo ativo não mensurado.
Arquivos app/manager/InvestigationService.php (novo), app/manager/SchemaV1.php, tests/manager/schema.php, .github/workflows/manager-schema-v1.yml, docs/INVESTIGATION_SERVICE.md e docs/MANAGER_SCHEMA_V1.md. Não contar duas vezes M06 Store ou M08 dossiê.

## Rev002 M10 — diagnóstico de estrutura e incorporação autossuficiente
M10 04/12/2026: Web PR #599, merge e1b6184817bc08f880e5019a3c2cdcc8ec6ea173. Módulo sinapses 1.6.0 incorpora SchemaV1/VersionedStore/InvestigationService por build (sem include/runtime externo) e botão interno de diagnóstico de Wiki e esquema versionado, somente leitura e protegido por CSRF. CI interface 47315282865 PASS (JPM_SINAPSES_STORE_PREFLIGHT), galeria 47315282744 PASS (JPM_SINAPSES_STORE_BUNDLE e sala limpa de mídia), ECC 47315282894 PASS. OIDC release 47315377059 completed/success, JPM_RELEASE_READBACK=PASS 0.3.65 hash 7666e85cb0961d3798fd18fa4ca80862c0e4845d34d3db4bdc20e82e0d1af831; JPM_MODULE_SYNC_LIVE=PASS HTTP200, JPM_MODULE_SELECTION sinapses 1.6.0 1.6.0 True False; integridade 17/19. M09 CRUD ainda não está ligado à sessão/ACL/auditoria real e nenhum banco Wiki foi migrado ou testado nesta sessão. Implementados/testados/main 10/10/10, ativos por seleção verificada 7. R01–R18 integral 1/18=5,56%, +0,00 pp; não houve ACCEPTED novo. Duração ativa desconhecida. PROGRESS.md e CHECKPOINTS/2026-12-04-m10-storebundle-160.md.
Arquivos Web alterados: deployments/jpm-independent/sinapses-store.inc, modules/sinapses.php, build.py, test-sinapses-interface.php, test-sinapses-store-bundle.php, catalog.json, VERSION, workflows sinapses-interface-ci, sinapses-gallery-ci, jpm-release. M09 continua o mesmo serviço de CRUD, não contar implementações duplicadas. M10 é diagnóstico/empacotamento funcional novo com status read-only, integrado/ativo, sem migração.
