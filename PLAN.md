# Planejamento dinâmico

> **Vigência:** [Revisão 002 — transição normativa](docs/REVISAO_002.md) e PDC-001 prevalecem sobre disposições anteriores conflitantes. Registros históricos não autorizam implantação paralela, novo login ou credenciais fora do cofre Manager.
Revisão operacional 001 — 02/12/2026. Especificação: [PROMPT.md](PROMPT.md) e [protocolo vigente](docs/PROTOCOLO_MESTRE.md); rotina: [execução autônoma](docs/PROTOCOLO_EXECUCAO_AUTONOMA.md). Roadmap detalhado em [docs/ROADMAP.md](docs/ROADMAP.md), requisitos R01–R18 em [docs/REQUISITOS.md](docs/REQUISITOS.md). A execução segue dependências, não datas arbitrárias.

| Fase | Entrega | Dependência | Situação |
|---|---|---|---|
| F00 | Governança, repositório, protocolo | — | Validada |
| F01 | Requisitos, comparação, piloto, diagnóstico host | F00 | Em andamento |
| F02 | Ontologia, modelo e ambiente independente | F01 para arquitetura final; desenho reversível pode avançar | Pendente |
| F03 | CRUD de nós e sinapses com histórico e ACL | F02 | Pendente |
| F04 | Biblioteca multimídia | F02–03 | Pendente |
| F05 | Bibliografia interoperável | F03–04 | Pendente |
| F06 | Pesquisa e caminhos | F03–05 | Pendente |
| F07 | Visualização 3D/2D responsiva | F03, F06 | Pendente |
| F08 | IA e agentes rastreáveis | F03–07 | Pendente |
| F09 | Janelas de investigação | F03–06 | Pendente |
| F10 | Editorial e importação controlada | F03–09 | Pendente |
| F11 | Segurança, restauração, mobile, auditoria, aprovação e publicação | F02–10 | Pendente |
| F12 | Evolução pós-MVP | F11 | Futuro |

Frentes atuais independentes: diagnóstico host-side e CI do piloto; ontologia/contrato de dados preliminar sem provisionamento; organização de documentação/Drive sem dados privados compartilhados. Priorizar desbloqueio crítico e entregas verificáveis. A cada ciclo revisar critérios, dependências e lacunas. Conclusão inicial exige R01–R18 e critérios das seções 20, 23, auditoria e aprovação aplicável, não apenas código.

Atualização 02/12/2026: T04 entregue no escopo preliminar, PR #8; F02 definitiva permanece pendente dos resultados de T02/T03 e provisionamento T05. Próximas frentes: recuperar evidência específica do piloto MySQL, diagnóstico host-side, diretório Drive independente (T06) e ampliação ECC (T15). A primeira retomada agendada foi registrada, mas não produziu entrega; corrigir efetividade do ciclo T13 sem criar automações duplicadas.

Atualização: T02 validada no escopo experimental; T03 código e QA aprovados, instalação legítima pendente; T06 diretório Drive validado. Priorizar T15 e desenho/testes reversíveis de persistência e recuperação enquanto T03 estiver bloqueada; T05 real depende de host, isolamento e backup/restore.

T16 validada: backup e restauração experimental no MySQL descartável (PR #11). F02 definitiva e T05 continuam bloqueadas. Próxima entrega independente: T15 ou persistência versionada do contrato T04 em runner hospedado, sem produção.

Decisão do proprietário 02/12/2026: MariaDB para desenvolvimento e homologação, migração ao banco definitivo após implementação. T17 validada (PR #13). F02 de desenvolvimento iniciada; T18 READY, T07 depende de T18 e não do banco real. T03/T05 integração final diferida; F11 mantém gates de implantação, isolamento, recuperação e autorização. Próximo ciclo T18.

T19 VALIDATED: PR #17 integrado 4113a2e5864dc6ef0a22afdd7acc080540844a1f; matriz 46917219937 PASS em MySQL/MariaDB; ADMIN_FIRST_LOGIN=PASS e VERSIONED_STORAGE=PASS; CI/ECC success. T07a interface inicial implementada no PR #19, head e707736bff90e8b35c811bdb39e1b0d429c54a1a. Run inicial 46920495993 encontrou interpretação incorreta da expiração de cookie no cliente de teste; corrigido para Max-Age=0. Nova matriz 46920664077, job MySQL 143600867342: 22 verificações web PASS, WEB_ADMIN_FLOW=PASS, incluindo revogação de sessões; CI 46920664092 e ECC 46920664289 success. Job MariaDB 143600866680 ainda preparando pacotes; não integrar até ambos PASS. HTTP loopback sintético, não valida TLS real ou navegador. Sem conta durável, CRUD, auditoria integral, recuperação administrativa ou deploy.


04/12/2026 — Planejamento Rev002 vigente: [PROGRESS.md](PROGRESS.md). Prioridade paralela: preflight Wiki real e migração/CRUD isolados, recuperação das 18 figuras e situação ativa de 16 estudos, busca semântica, bibliografia e ACL. Release 1.3.0 ativa; não repetir publicação de código idêntico. Sem novos custos, sem login paralelo.


Rev002: M06 schema/store integrado e M05 mídia recuperada. Prioridade: adaptador Manager, ACL e preflight real; pacote de mídia e reconciliação editorial. Ver PROGRESS.md.

## Prioridade atual — após deploy Sinapses 1.5.0 (04/12/2026)
Diagnóstico do gateway 503 deixou de bloquear a seleção no run 47276653888: `JPM_MODULE_SYNC_LIVE=PASS` e sinapses 1.5.0 ativo. Dossiê M08 R10/R07 entregue parcialmente; objetivo do produto respondido e documentado em [EVOLUCAO_INVESTIGACAO_ORIENTADA](docs/EVOLUCAO_INVESTIGACAO_ORIENTADA.md). Próximo READY: F02/F03/F09 — integrar persistência versionada e CRUD de investigações no único módulo Manager, com ACL/auditoria da identidade oficial e CI efêmero. Executar em paralelo F04/F05 reconciliação de acervo e bibliografia. F11 banco Wiki real, restore integral, sala limpa e mobile seguem bloqueados até prova específica; sem login paralelo, novos custos ou quebra de gates. Ver [PROGRESS](PROGRESS.md) e [checkpoint M08](CHECKPOINTS/2026-12-04-m08-investigacao-release-150.md). Meta de um requisito integral ACCEPTED por ciclo não atingida; não reduzir critérios.

## Plano Rev002 após M09 — 04/12/2026
M09 R10: PR #29 merge 774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c; SchemaV1::inspect somente leitura e InvestigationService interno com identidade/ACL injetadas, janelas privadas, evidências pró/contra, revisão otimista e histórico. CI MariaDB/MySQL 47278660803 PASS (SINAPSES_INVESTIGATION_STORE=PASS), CI geral 47278660929 PASS, ECC 47278660819 PASS. Sem bundle ou publicação do Manager neste ciclo, sem conexão Wiki real, grants, DDL/DML em produção, novo login ou autorização editorial. Sinapses 1.5.0 continua última seleção ativa comprovada (47276653888). Acumulado M01-M09 9 implementados, 9 testados, 9 integrados main, 6 com código ativo comprovado; requisitos integrais 1/18 (5,56%) histórico, +0,00 p.p. Próximo READY: integrar serviço ao módulo Manager e callbacks reais de sessão/ACL/CSRF/auditoria, pré-vistoria Wiki e instalação limpa, sem migração automática. Ver PROGRESS.md e CHECKPOINTS/2026-12-04-m09-r10-store-gate.md. Tempo ativo não mensurado.
Continuar F02/F03/F09 em ambiente efêmero, F11 para gates reais de banco, recuperação e produção.

## Ciclo M10, 04/12/2026 — plano vigente
04/12/2026, M10: Web PR #599 merge e1b6184817bc08f880e5019a3c2cdcc8ec6ea173, Sinapses 1.6.0 compilou código de SchemaV1/VersionedStore/InvestigationService no módulo único (sem runtime include) e expôs diagnóstico autenticado/CSRF, somente leitura, de identidade/SELECT 1/grants/schema. CI interface 47315282865, galeria 47315282744, ECC 47315282894 PASS; OIDC release 47315377059 completed/success: JPM_RELEASE_READBACK=PASS Manager 0.3.65, JPM_MODULE_SYNC_LIVE=PASS HTTP200, JPM_MODULE_SELECTION sinapses 1.6.0 1.6.0 True False, JPM_MODULE_INTEGRITY_LIVE=PASS 17/19. Código M09 incluído, mas CRUD vivo NÃO habilitado. Sem conexão real Wiki testada, DDL/DML, migração, alteração editorial, novo login ou custo. Marcos acumulados 10 implementações/10 testados/10 main/7 com código ativo comprovado; homologação integral histórica 1/18=5,56% (+0,00 pp). Duração ativa desconhecida. Matriz R01–R18 e limites em PROGRESS.md e CHECKPOINTS/2026-12-04-m10-storebundle-160.md.
F02/F09 têm versão de backend no pacote Manager, mas F11 não habilita CRUD sem credenciais do cofre (somente servidor), grants/SQL/backup e autorização. Intercalar a frente de acervo e bibliografia. Sem duplicar módulos ou identidade.
