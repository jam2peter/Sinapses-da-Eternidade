# MariaDB — homologação de desenvolvimento (T17)

D-014 — Proprietário determinou em 02/12/2026 o uso de MariaDB para concluir desenvolvimento antes da mudança de banco. MariaDB 10.11 no runner hospedado, PHP/PDO e SQL portável como base de desenvolvimento; manter testes MySQL 8 e exportação/migração. T03 fica diferida para integração real; separar T05-dev/T18 (persistência versionada homologada) de T05-prod (schema/usuário exclusivo, backup, restore, grants, migração e aprovação). Não bloquear desenvolvimento por falta de acesso à Locaweb. Não declarar produção concluída sem teste e aprovação. Decisão técnica de usar runner efêmero sem serviço novo pago, não criar armazenamento durável em Git público.

T17 VALIDATED: PR #13 integrado a49680514db52b11b64c28844ed07d3f21c4a42f, workflow blob 52b17f00aaa29f37d6c6e78b085dd77c1c4471dd. Run 46909703836/job 143561449917, MariaDB 10.11.14-MariaDB-0ubuntu0.24.04.1 nativo no Ubuntu 24.04 GitHub-hosted. SELECT 1 autenticado PASS; piloto T02 inalterado PASS, três BENCH, 111005 nós/555005 arestas acumulados, p95 0,662/0,683/2,872 ms; piloto T16 inalterado PASS, oito tabelas/10 registros/1397 bytes, hash e rollback confirmados; MARIADB_HOMOLOGATION=PASS às 15:03:50 UTC. CI 46909703811/ECC 46909703776 success. Sem Secrets, dados vivos, hosts locais, Docker ou deploy. Resultados sintéticos, não prova carga real, segurança ou produção. Banco efêmero termina com runner.

## Evidências
- [PR #13](https://github.com/jam2peter/Sinapses-da-Eternidade/pull/13)
- [Run 46909703836](https://github.com/jam2peter/Sinapses-da-Eternidade/actions/runs/46909703836)

## Próximo ciclo
T18: persistência versionada portável alinhada ao contrato T04, migrações em esquema independente e testes de histórico/concorrência/visibilidade, depois CRUD T07. Manter critérios do mestre para publicação e recuperação real. As medições de MariaDB e MySQL ocorreram em runners distintos, sem comparação controlada de hardware; não concluir superioridade.
