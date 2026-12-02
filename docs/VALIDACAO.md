# Validação
V-001 (02/12/2026): get_repo confirmou nome correto, ID 1480227654, private, main, push. ID anterior 1480209155 e nome antigo retornaram 404.
V-002: protocolo mestre restaurado no commit e4fe9880399038830889babe7d80efc4697f623b. Readback exato do texto original, 24 seções, blob 7c518e29799f3bd9076a1f047a001bfd467a23cc.
V-003: inspeção estática seletiva dos arquivos listados em REQUISITOS.md; 34 chaves do seed e arrays do catálogo verificados por parsing JSON. Workflow e testes encontrados, não executados. Não equivale a CI PASS nem homologação.
V-004: testes de aplicação, autorização, privacidade, carga, backup, restauração, integração, deploy e HTTPS pendentes. Nenhuma migração ou deploy realizado.

V-005: readback dos 13 arquivos de governança e integração no commit 762aabdeb9f89a5931f4e047e3d50f33fc3ef016 confirmado; todos não vazios e protocolo com blob original. README e AGENTS preservaram o conteúdo existente com seção adicional. F00 documental validada; testes de aplicação não executados.

V-006: comparação tecnológica e diagnóstico de infraestrutura publicados e readback exato confirmado no ciclo F01 (f053b928b7d43f047dd76ba3cc21324e39437a47). Status combinado sem registros; runs via integração limitados a PR e vazios; CI não verificado. Web não acessou endpoint público; não há código HTTP confirmado. Não houve teste de carga, medição do host ou deploy.

V-007: teste real /site health via issue #1 central, run 46813864868, job 143230527174, success, HTTP 200, database=PASS, OIDC, SECRET_EXPOSED=NO, 02/12/2026 05:00 UTC. https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/46813864868. Confirma acesso indireto; não valida grants DDL, versão, isolamento, CI do Sinapses nem dados vivos. Campo executor=NOT_INSTALLED observado no health; investigar separadamente. Nenhuma escrita SQL.

V-008: CI existente do PR #3, run 46814882422/job 143233927938, completed/success, lint PHP/JS, catálogo e teste lifecycle/projection; logs confirmam Snapshot integrity PASS e unittest OK. https://github.com/jam2peter/Sinapses-da-Eternidade/actions/runs/46814882422. Não é teste do novo schema MySQL.
V-009: schema.sql, pilot.php e workflow registrados no head 1e24d48c348d808845635523d088c96f7caf2a80; pilot.php e workflow conferidos por leitura exata, schema por leitura a conferir. Workflow específico ainda sem run recuperado. Métricas e testes MySQL não verificados. Nenhuma alteração em produção.

V-010: inventário importado do repositório Web, commit fonte 0152bf20c9a449ab3ca0257222997466b7132794; readback exato confirmado em 4d613a7b9997acd0d5a92857f215f02f850a48a1. V-011: /site deploy.status via OIDC, run 46815885924/job 143237259525 completed/success; HTTP 200; executor_installed=true; allowed_prefixes apps/ e projetos/; SECRET_EXPOSED=NO. https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/46815885924. Campo de health anterior divergente; diagnóstico específico confirma instalação do executor, não deploy do Sinapses nem grants SQL. PR #3 ainda sem evidência do workflow MySQL específico nesta consulta.

V-012: PR Web #550 validado (ECC 46822727844, Publisher 46822728139, Publisher V2 46822727845, diagnóstico 46822727922: success). Log de self-test MYSQL_DIAGNOSTIC_SELF_TEST=PASS. Merge b6baf006f72ab776b5d561ffeb92242ceaece5c0; execução autenticada solicitada na issue Web #549. Self-test não acessa banco real. Nenhuma alteração SQL, deploy de aplicação ou transferência de valores executada neste ciclo. Resultado do diagnóstico real a reconciliar com a issue.
