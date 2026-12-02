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
