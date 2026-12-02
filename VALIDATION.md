# Validação e evidências
Registro técnico histórico em [docs/VALIDACAO.md](docs/VALIDACAO.md), V-001 a V-013. Manter evidência por requisito e SHA, distinguindo fonte, CI, teste funcional, runtime e auditoria.
- F00: 13 documentos conferidos, protocolo 001 integral.
- Web MySQL: health interno PASS; diagnóstico externo TCP_CONNECTION_FAILED, sem confirmação de versão/grants.
- CI existente Sinapses: run 46814882422 PASS; piloto SQL específico não confirmado.
- Progresso de aceite conservador inicial: R18 validado quanto a registros versionados, links e continuidade; R01–R17 ainda sem aceite integral. 1/18 = 5,6%, não percentual de implementação.
- Governança autônoma: protocolo, arquivos, agendamento e primeira execução devem ser verificados separadamente. Agendamento criado não prova que uma execução futura tenha ocorrido.
Critérios finais: todos requisitos, testes de privacidade, integridade, concorrência, exportação, restauração, mobile, IA, auditoria e aprovação/publicação aplicáveis. Não marcar concluído sem evidência.
- V-A01: 15 arquivos conferidos por leitura remota no SHA f0cbd4c72ee23efcf3e77b16c079e51579e76f31; PROMPT.md blob igual ao mestre (7c518e29799f3bd9076a1f047a001bfd467a23cc). Criação do agendamento horário retornou sucesso e is_enabled=true; primeira execução futura não confirmada. T02: dois arquivos revisados com readback exato no head fd54f3b1bc70b439eba7c01ab2e147d9667651a1; consulta de runs sem resultado, não declarar PASS.

- V-A02: PR #6 head 9b8192c440321b34f6b7acef841670598fd1e47e, CI 46830606169 success e AgentShield 46830606297/job 143286438109 success; logs: FILESSCANNED=1, CRITICAL/HIGH/MEDIUM/LOW/INFO=0, READ_ONLY, REPORT_EXPORTED=NO, AUTOFIX=DISABLED, STATUS=PASS. Merge 9eba0ced4cbc7d541c95f19f7e1dd7ff1ac41158. Cobertura limitada a configuração reconhecida; não certifica aplicação, host ou dependências. Não altera percentual de aceite integral.

- V-A03: T04, PR #8, merge 60279a77fd2015fd18f3d82009c14090f1640c46; CI run 46833986063/job 143297734836 PASS, 16 testes novos, 17 Python no total. ECC 46833985961 PASS. Contrato sintético e filtragem de IDs, não CRUD, autenticação, persistência ou publicação; sem aceite integral adicional.
- V-A04: consulta do agendamento confirmou primeira execução recorded_status=completed, 04:34:15–04:34:33 BRT; resultado declarou somente leitura e ausência de checkpoint/escrita. Confirma disparo, não retomada produtiva. T13 permanece em andamento.

- V-A05: T02 PR #3 head 9e289efb7b80760bb5290c7af7c75c43e32c4e6c, ECC 46837063446 success; sem teste MySQL recuperado. PR #9 head 6b92a4c195d4f456a58b28399d50a3be20f0cf5f, base atual bf8e34be; blobs schema/pilot idênticos e workflow CI revisado. A execução SQL ainda não comprovada. Não contar como validação T02. Visibilidade private confirmada pelo get_repo; alteração não executada.

- V-A06: T02 VALIDATED no escopo experimental, PR #9 head 68b18074f3bd846edff7d063422680f82a4b598c, merge 05ce334c9522f14b70351b7e6ff78b901cbe5da9; run 46838868698/job 143314029070 success, MYSQL_GRAPH_PILOT PASS, 3 BENCH, 111005 nós/555005 arestas acumulados, p95 0,533/0,470/0,588 ms; source-quality success, ECC 46838868881 success. Blobs SQL/PHP/workflow idênticos pós-merge. Não valida host, carga real, ACL completa, concorrência ou restauração. Evidências e limites em docs/PILOTO_MYSQL.md.

- V-A07: T03 fonte testada no PR Web #551 head 42cc09ae838dd316ec79d4b9cee9bafea8d5c5fd, run 46840765757/job 143320499688 success, DATABASE_CAPABILITIES_SOURCE_QA=PASS. Fixtures, sem banco real ou deployment. Instalação e diagnóstico real pendentes; T03 não validada integralmente.

- V-A08: T06 VALIDATED no escopo de diretório independente. Busca Drive por nome/termos sem resultados; criação e readback autenticados confirmaram pasta e shared=false, permissão owner somente. Sem importação ou alteração de compartilhamento. Identificador e URL restritos ao proprietário, omitidos deste repositório público.
- Complemento V-A07: sete workflows do PR central #551 success, incluindo QA específica, ECC e regressões; sem merge ou instalação, diagnóstico real não validado.

- V-A09: PR central #552 head fbc6aa9a9cf5e55a318c6f136ca37a038b51850f, self-test run 46848665028/job 143347376002 success (MYSQL_DIAGNOSTIC_SELF_TEST=PASS), diagnose skipped em PR. DNS local indisponível, sem autenticação nova ou armazenamento de Secrets. Não valida T03/T05.

- V-A10: custódia dedicada concluída, PR central #597, merge a69110773c722aed932fcba0e8f02f49cff65c08; Quality Gate 46891789617 PASS, REQUIRED_FAILURES=0, QUALITY_REPORT_VERIFY=PASS. Preflight 46891971853 PASS; run 46892137234/job 143498775138, quatro HTTP 201, quatro metadados PASS. PR #598 retirou gatilho/job com token, QA/Quality Gate PASS, merge b8b2722b12c8194b361ec64f9abc5a98d67f5ddd, readback confirmado. Nenhuma alteração em Secrets legados. Novo diagnóstico real 46892249366/job 143499150322: SELF_TEST PASS, TCP_CONNECTION_FAILED, REMOTE_WRITES=NO, SECRETS_PRINTED=NO. Sem autenticação ou validação de host. T03 BLOCKED.

- V-A11: acesso HTTPS administrativo, PR Web #553, merge 29ec65ba919d4b0d9fcf219971cb8e9b8fa0e9f9; quatro workflows PASS. Run 46895463529/job 143510517361: PMA_SELF_TEST=PASS, PMA_SECRET_BINDING=PASS, PMA_LOGIN_FORM=PASS, PMA_AUTH=REDIRECT_DENIED, SQL_EXECUTED=NO, SECRETS_PRINTED=NO. POST efetuado; resultado da autenticação não confirmado. PR #554 integrado 115320e7aa7eb001f96f47b6a7a484d2301d91af após quatro CI PASS, distingue motivo do redirect sem registrar URL ou segredos; nova tentativa com mudança material acionada na issue privada #549, comentário 7347566289. Não permitir HTTP, outro host ou reenvio inseguro do POST.
