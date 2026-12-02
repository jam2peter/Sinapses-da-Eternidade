# T16 — Backup lógico e restauração do piloto MySQL

T16 VALIDATED no escopo experimental: PR #11 integrado 1850ad3c4192ed65b90199e8287c2d5e56ee7c2e, run 46899303531/job 143524175245, MySQL 8.0.46 em Ubuntu 24.04 GitHub-hosted. Oito tabelas, 10 registros sintéticos, 1397 bytes; BACKUP_EIGHT_TABLES, TAMPER_REJECTED, UNKNOWN_TABLE_REJECTED, ORPHAN_ROLLBACK, RESTORE_EXACT_ROWS, RESTORE_DIGEST_MATCH, NONEMPTY_DESTINATION_REJECTED, SOURCE_UNCHANGED PASS; MYSQL_BACKUP_RESTORE_PILOT=PASS. CI 46899303289 e ECC 46899303358 success. SHA-256 de JSON determinístico, não assinatura. Restauração transacional em schema vazio descartável, limite de 10 mil linhas/tabela na entrada; sem produção, arquivos binários, histórico integral, autenticação ou concorrência. T05/R16 integral continuam pendentes.

## Contrato
Arquivo `experiments/mysql-graph/backup_restore.php`, workflow `.github/workflows/mysql-backup-restore.yml`. O export é JSON em memória com envelope versionado, SHA-256 do payload, lista fixa de tabelas/colunas e ordenação bytewise. Transação REPEATABLE READ na origem; restore preparado e transacional em destino vazio, FK ativa, verificação integral antes do commit. Teste usa schemas descartáveis fixos no loopback de runner hospedado, somente credenciais sintéticas, nenhum Secret. Não é rotina de backup ou restore de produção. O digest não autentica autor nem impede adulteração acompanhada de recálculo; não há streaming, assinatura, criptografia do backup, retenção, arquivos externos, versão completa do contrato T04 ou teste de escritor concorrente. A proteção de destino vazio não é lock de exclusão para escritores externos. 

## Evidências
- [PR #11](https://github.com/jam2peter/Sinapses-da-Eternidade/pull/11)
- [Run 46899303531](https://github.com/jam2peter/Sinapses-da-Eternidade/actions/runs/46899303531)

Próximo: persistência versionada alinhada ao contrato T04 em ambiente isolado e ampliação da cobertura ECC T15. R16 não concluído integralmente.
