# Estado atual
02/12/2026 — Fase 01 iniciada (#2), F00 em conferência final.
Repo privado correto ID 1480227654; main; snapshot de código 51b447f41d850ed583f23671eda942e9ec6a13f3. Antigo ID indisponível. Protocolo mestre revisão 001 restaurado, commit e4fe9880399038830889babe7d80efc4697f623b, blob 7c518e29799f3bd9076a1f047a001bfd467a23cc; comparação exata realizada.
Inventário inicial de 18 grupos de requisitos em REQUISITOS.md. Auditoria seletiva encontrou 34 portas no seed, catálogo, API PHP, histórico JSON, modelo de visualização e CI. Testes, dados vivos, host e integração não validados. Issues #1 (integração) e #2 (requisitos) abertas.
Próxima atividade: validar CI e estado vivo em leitura autorizada, pesquisar opções e documentar matriz tecnológica. Nenhuma aplicação nova implantada.

## Encerramento do ciclo
F00 documental concluída: 13 arquivos conferidos no commit 762aabdeb9f89a5931f4e047e3d50f33fc3ef016. F01 em andamento: inventário inicial publicado; comparação tecnológica, CI, estado vivo e host pendentes. A prioridade é #1 e continuidade de #2.

## Ciclo F01 — pesquisa tecnológica
Diagnóstico documental e matriz publicados e conferidos em f053b928b7d43f047dd76ba3cc21324e39437a47. Candidato preferencial: PHP/PDO e MySQL/MariaDB InnoDB, condicionado ao host, com grafo lógico e visualização desacoplada. CI sem resultado recuperável; API pública inacessível pela ferramenta; estado vivo e limites do host pendentes. Próxima atividade: obter evidências somente leitura de CI/host e preparar piloto isolado com dados sintéticos, sem provisionar produção.

## Atualização — acesso MySQL
Conectividade do banco da infraestrutura JamPeter confirmada por Site Control /site health, run 46813864868 (database=PASS, HTTP 200, GET OIDC). Acesso indireto por operações allowlisted, não SQL livre. Permanecem pendentes versão, grants/esquema exclusivo, limites e CI do Sinapses. F01 em andamento; ver INFRAESTRUTURA.md e VALIDACAO.md.

## Ciclo F01 — piloto de persistência
PR #3 em rascunho: esquema experimental de oito tabelas e testes MySQL 8 descartável em branch pilot/f01-mysql-graph, head 1e24d48c348d808845635523d088c96f7caf2a80. CI existente validada no run 46814882422 (success); teste MySQL específico sem resultado recuperável. Versão e grants da hospedagem ainda pendentes; não foi localizada operação allowlisted de diagnóstico detalhado. Ver PILOTO_MYSQL.md. F01 continua; sem merge, banco de produção ou migração.

## Ciclo F01 — importação da infraestrutura Web
Inventário sanitizado importado e conferido em 4d613a7b9997acd0d5a92857f215f02f850a48a1; fontes fixadas ao commit Web 0152bf20c9a449ab3ca0257222997466b7132794. Site Control e executor confirmados por health e deploy.status (run 46815885924, executor_installed=true). Autorização do proprietário para prosseguir e importar registrada. PR #3 continua em rascunho; somente CI existente confirmada. Versão/grants/isolamento do MySQL do Sinapses e teste específico do piloto ainda pendentes. Nenhum banco provisionado, código publicado ou dado migrado.

## Ciclo F01 — diagnóstico autenticado
PR Web #550 integrado (b6baf006f72ab776b5d561ffeb92242ceaece5c0); quatro CI PASS. Comando em Web #549 executado, run 46822844014: TCP_CONNECTION_FAILED, sem escrita ou exposição. Parâmetros protegidos presentes no gate, validade não verificada. MySQL acessível pelo Site Control, mas conexão direta do runner não confirmada. Versão, privilégios e isolamento ainda pendentes; schema não criado. Próximo caminho: diagnóstico fixo host-side por canal oficial, sem contornar controles. F01 em andamento; PR #3 piloto ainda sem run específico recuperado.

## Ciclo T04 — contrato lógico verificável
Implementação preliminar independente de persistência integrada em 60279a77fd2015fd18f3d82009c14090f1640c46 (PR #8), 16 testes sintéticos novos aprovados, CI e ECC PASS. T04 concluída no escopo preliminar; F01 segue em andamento, F02 definitiva pendente de T02/T03/T05. Primeira retomada agendada registrada como concluída, sem implementação ou checkpoint; T13 permanece em andamento. Sem alteração do host ou MySQL.

## T02 — piloto MySQL validado
PR #9 integrado 05ce334c9522f14b70351b7e6ff78b901cbe5da9; execução MySQL específica 46838868698/job 143314029070 success, MYSQL_GRAPH_PILOT PASS; três cenários e 111005 nós/555005 arestas acumulados, p95 máximo 0,588 ms. F01 ainda em andamento; T03 diagnóstico do host pendente, T05 bloqueada. Repositório público confirmado pelo GitHub, alteração não executada pelo assistente. Sem mudança em produção. Ver PILOTO_MYSQL.md.

## T03 e T06
T03: extensão de diagnóstico interno em PR central #551, QA específica e sete workflows PASS; fonte pronta para revisão, instalação não realizada, diagnóstico real bloqueado. T06: diretório independente no Google Drive criado, existência e acesso privado confirmados; sem importação e sem publicação do link. T02/T04 preservadas. Nenhuma alteração na hospedagem.

## T16 — recuperação experimental
PR #11 integrado 1850ad3c4192ed65b90199e8287c2d5e56ee7c2e; MySQL 8.0.46, oito tabelas, 10 registros, comparação integral, digest, adulteração e rollback PASS. Ver PILOTO_RECUPERACAO.md. F01 ainda em andamento, T03 bloqueada por TCP e redirect HTTPS não reconhecido; login não confirmado. T05 pendente de isolamento, produção e recuperação integral.

## T17 — ambiente MariaDB validado
Proprietário autorizou desenvolvimento com MariaDB e mudança de banco posterior. PR #13 integrado a49680514db52b11b64c28844ed07d3f21c4a42f, run 46909703836 PASS em MariaDB 10.11.14; grafo e backup/restore T02/T16 aprovados sem alteração de código. F02 de desenvolvimento iniciada; T18 READY; T03/T05 diferidas para integração final. Sem deploy, banco persistente ou acervo real.

T19 VALIDATED: PR #17 integrado 4113a2e5864dc6ef0a22afdd7acc080540844a1f; matriz 46917219937 PASS em MySQL/MariaDB; ADMIN_FIRST_LOGIN=PASS e VERSIONED_STORAGE=PASS; CI/ECC success. T07a interface inicial implementada no PR #19, head e707736bff90e8b35c811bdb39e1b0d429c54a1a. Run inicial 46920495993 encontrou interpretação incorreta da expiração de cookie no cliente de teste; corrigido para Max-Age=0. Nova matriz 46920664077, job MySQL 143600867342: 22 verificações web PASS, WEB_ADMIN_FLOW=PASS, incluindo revogação de sessões; CI 46920664092 e ECC 46920664289 success. Job MariaDB 143600866680 ainda preparando pacotes; não integrar até ambos PASS. HTTP loopback sintético, não valida TLS real ou navegador. Sem conta durável, CRUD, auditoria integral, recuperação administrativa ou deploy.

T07a VALIDATED: PR #19 integrado bb150011e770d99841689641479ba37d17907a04, matriz 46920664077, jobs MySQL 143600867342 e MariaDB 143600866680, 22 verificações web PASS por engine, WEB_ADMIN_FLOW=PASS; CI 46920664092/ECC 46920664289 success. Primeiro teste falhou na interpretação de expiração de cookie pelo cliente; correção confirmada em ambos engines. HTTP em loopback, não TLS real/navegador. Sem conta durável ou deploy; T07b CRUD protegido READY. T03/T05 diferidas. Aceite integral 1/18 (5,6%).

## Rev002/PDC-001 — ciclo M09 (04/12/2026)
Sinapses PR #29 merge 774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c: serviço interno InvestigationService de janelas com ACL injetada, histórico e evidências com referências; SchemaV1::inspect somente leitura. CI MySQL/MariaDB 47278660803, CI geral 47278660929 e ECC 47278660819 PASS. Somente desenvolvimento, não implantado no Manager. 9 marcos implementados/testados/main, seis com código ativo; 1/18 requisitos (5,56%) integralmente homologados. Próximo: integrar identidade/cofre/ACL/auditoria ao módulo, validar Wiki real sem DDL, reconciliar acervo. Referências PROGRESS.md e CHECKPOINTS/2026-12-04-m09-r10-store-gate.md.

## Rev002 / PDC-001 — ciclo M10 (04/12/2026)
Novo registro de precedência sobre as fases históricas. Web PR #599, merge e1b6184817bc08f880e5019a3c2cdcc8ec6ea173: backend M09 compilado no módulo único sinapses 1.6.0 e botão de prontidão do schema Wiki, somente leitura. Release OIDC 47315377059: Manager 0.3.65 readback PASS, module sync HTTP200 PASS, seleção sinapses 1.6.0 PASS, integridade 17/19. CI 47315282865, 47315282744 e ECC 47315282894 success. M10 novo marco, 10 implementados/10 testados/10 main/7 ativos por seleção, R01–R18 homologação histórica 1/18 = 5,56% (+0 pp). **Sem CRUD real, sem teste do banco Wiki produtivo, sem migração**. Próximo: identidade/ACL/auditoria Manager, concessões e recuperação autorizadas, acervo. Ver PROGRESS.md e CHECKPOINTS/2026-12-04-m10-storebundle-160.md.
