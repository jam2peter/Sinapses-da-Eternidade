# Histórico cronológico
- 02/12/2026: F00 governança restaurada e validada; 13 arquivos (762aabd). F01 inventário e matriz comparativa registrados.
- 02/12/2026: Site Control health PASS (Web run 46813864868); deploy.status PASS (46815885924). Inventário Web importado (4d613a7).
- 02/12/2026: piloto de oito tabelas em PR #3, head 1e24d48; CI existente PASS (46814882422); teste específico MySQL pendente.
- 02/12/2026: diagnóstico autenticado Web #550 integrado b6baf00; execução 46822844014 falhou na conexão TCP externa sem escrita ou exposição; checkpoint técnico 4136cee.
- 02/12/2026 03:26 BRT: proprietário instituiu execução autônoma contínua, retomada horária e persistência; issue #4. Protocolo original e complementar publicados, fila e plano inicializados.
Registre cada ciclo com horário, tarefa, ação, resultado, SHA/evidências, impedimento e próximo passo. Não estimar atividade anterior como tempo contínuo.
- 02/12/2026 03:31 BRT: criação do agendamento horário confirmada, próxima execução prevista 04:31 BRT. Readback de 15 arquivos no commit f0cbd4c72ee23efcf3e77b16c079e51579e76f31; PROMPT.md tem o mesmo blob do mestre. T02 retomada imediatamente: PR #3 head fd54f3b1bc70b439eba7c01ab2e147d9667651a1, verificações cumulativas e eventos CI/concurrency ajustados; resultado do novo workflow ainda não recuperado. Sem produção alterada.

- 02/12/2026 04:11 BRT: integração ECC em PR #6, merge 9eba0ced4cbc7d541c95f19f7e1dd7ff1ac41158; CI e AgentShield PASS; um arquivo examinado, zero achados; nenhum deploy. T02/T03/T04/T06 continuam; T15 ampliação de cobertura.

- 02/12/2026 04:34 BRT: primeira execução horária concluída em aproximadamente 18s de duração registrada; sem implementação. Ciclo manual independente T04: PR #8 integrado 60279a77fd2015fd18f3d82009c14090f1640c46, 16 novos testes PASS, ECC PASS; documentação e estado atualizados; sem mudança em produção.

- 02/12/2026 05:11 BRT: T02 concluída, PR #9 integrado 05ce334c9522f14b70351b7e6ff78b901cbe5da9; MySQL local no runner Ubuntu 24.04, 111005 nós/555005 arestas acumulados, 3 BENCH e MYSQL_GRAPH_PILOT PASS; CI/ECC success; visibilidade pública confirmada. Sem escrita em produção.

- 02/12/2026: T03 extensão host-side preparada e QA específica aprovada, PR central #551 com 7 workflows success. Bloqueio de instalação legítima permanece. T06 executada independentemente: pasta própria criada no Drive, readback e acesso privado confirmados. Sem arquivos importados, segredos ou alterações em produção.

- 02/12/2026 11:09 BRT: T16 PASS em runner MySQL 8.0.46, run 46899303531, PR #11 integrado 1850ad3c4192ed65b90199e8287c2d5e56ee7c2e; 8 tabelas, 10 registros, 1397 bytes, 8 verificações PASS, CI/ECC success. T03 segundo HTTPS inconclusivo, sem SQL. Próxima frente T15/persistência versionada. Tempo ativo não medido.

- 02/12/2026 12:03 BRT: T17 MariaDB 10.11.14 PASS, run 46909703836/job 143561449917; SELECT 1, 111005 nós/555005 arestas, três BENCH, oito tabelas restauradas; CI/ECC success, PR #13 integrado a49680514db52b11b64c28844ed07d3f21c4a42f. D-014: desenvolvimento MariaDB, integração definitiva diferida; T18 READY. Automação horária atualizada, execução produtiva ainda não comprovada. Tempo ativo não medido.

- 02/12/2026 16:47 BRT: T07b VALIDATED no escopo inicial de desenvolvimento (02/12/2026, 16:47 BRT): PR #21 integrado 72f15fdcd8f8f0f12771542bb8ad0111e0d691da, head df938c826163987641ca4d9c2df778917b494b3a; matriz 46925792430, jobs 143620117964 MariaDB e 143620118821 MySQL, ambos success, KNOWLEDGE_EDITOR_FLOW=PASS e WEB_ADMIN_FLOW=PASS; CI 46925792368 e ECC 46925792673 success. Cadastro/edição protegidos, revisão otimista, histórico, restauração como nova revisão privada, integridade de sinapses, autoria do servidor, rejeição de escalada e escape HTML verificados por HTTP loopback sintético. Sem ACL multiusuário, auditoria durável, produção ou TLS real. T07 integral continua IN_PROGRESS; próximo T07c auditoria de operações e ACL, T15 READY. T20 permanece BLOCKED (Web #556, HTTP 503 em admin.status e deploy.inspect; PR #557 draft), sem novo teste idêntico nem deploy. Aceite integral 1/18 (5,6%).

- 04/12/2026: rebase #574 sobre Manager 0.3.47, publicação 0.3.48/Sinapses 1.3.0 verificada (47257492156); #23/#24 staging/validação de mídia integrados; ledger cumulativo instituído. Ver checkpoint 2026-12-04-release-130-acervo.md e PROGRESS.md.


- 04/12/2026: M06 #25 merge 3a7eb307724b2595152ed3e0382d0bfe80122c9a, CI 47259944682 PASS ambos motores. M05 Web #578 merge 0c7bd3490507250d5ca755390358784c131b218d, 18 SVG verificados e regressão mídia PASS. Sem deploy novo; PROGRESS.md e checkpoint.


- 04/12/2026: galeria SVG autoportante M07 Web #580 merge bb832685205f09a56b35bdcbe8cd16fcc65698b6; 18 arquivos compilados, 6 visíveis da amostra. Sala limpa Web #583 merge 26bafd80ade6207396002b1ef5f7e29fc947bc4a, 47262218177 PASS. Release Manager 0.3.51 47261945487 readback PASS, modules.sync 503; nenhuma ativação de 1.4.0 comprovada. 7 marcos main, 4 ativos confirmados; homologação 1/18.

- 04/12/2026: revisão da finalidade do produto documentada, Sinapses issue #26 e PR #27 merge `6463de96913561a4aa696cff246e5609f79ba131`. M08 dossiê de investigação implementado/testado e integrado no Web PR #595 merge `86ce741ffb2df1ed0db73457920f3f343e6c7260`, interface 47276476589, galeria 47276476480, ECC 47276476483 PASS. Release OIDC 47276653888: Manager 0.3.58 readback PASS, modules.sync HTTP200/PASS, seleção sinapses 1.5.0 habilitada/íntegra, monitor 76 PASS. Cumulativo implementação/testes/main 8/8/8; código selecionado ativo 6 (M07 ganha prova de seleção, M08 novo), 1/18 histórico e +0,00pp, R07/R10 parciais. Sem DDL/DML Wiki ou aprovação editorial. Tempo ativo não medido. Ver [checkpoint M08](CHECKPOINTS/2026-12-04-m08-investigacao-release-150.md).

- 04/12/2026 — M09 R10: PR #29 merge 774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c; SchemaV1::inspect somente leitura e InvestigationService interno com identidade/ACL injetadas, janelas privadas, evidências pró/contra, revisão otimista e histórico. CI MariaDB/MySQL 47278660803 PASS (SINAPSES_INVESTIGATION_STORE=PASS), CI geral 47278660929 PASS, ECC 47278660819 PASS. Sem bundle ou publicação do Manager neste ciclo, sem conexão Wiki real, grants, DDL/DML em produção, novo login ou autorização editorial. Sinapses 1.5.0 continua última seleção ativa comprovada (47276653888). Acumulado M01-M09 9 implementados, 9 testados, 9 integrados main, 6 com código ativo comprovado; requisitos integrais 1/18 (5,56%) histórico, +0,00 p.p. Próximo READY: integrar serviço ao módulo Manager e callbacks reais de sessão/ACL/CSRF/auditoria, pré-vistoria Wiki e instalação limpa, sem migração automática. Ver PROGRESS.md e CHECKPOINTS/2026-12-04-m09-r10-store-gate.md. Tempo ativo não mensurado.
