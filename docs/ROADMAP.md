# Roadmap — revisão inicial
Data: 02/12/2026. Governado pelo protocolo mestre revisão 001.
- F00: identidade e governança — restauração documental no novo ID; conferir readback.
- F01: requisitos, pesquisa tecnológica e avaliação do host — em andamento (#2); inventário inicial entregue, CI e estado vivo (#1) pendentes.
- F02: ontologia, modelo de dados e ambiente independente.
- F03: cadastro de informações e sinapses.
- F04: biblioteca de arquivos, imagens e links.
- F05: bibliografia.
- F06: busca e relacionamentos.
- F07: universo 3D/2D e navegação.
- F08: IA e agentes.
- F09: janelas de investigação.
- F10: integração editorial.
- F11: validação, aprovação, implantação.
- F12: evolução contínua.
O snapshot anterior é referência reutilizável, não homologação. Gates de segurança, integridade, compatibilidade e aprovação em cada fase; sem cronograma ou stack definitivos.

Atualização F01: inventário, diagnóstico documental e matriz comparativa entregues. Restam evidências de CI/host/estado vivo (#1) e piloto técnico isolado (#2). F02 não iniciada formalmente.

Atualização 02/12/2026: por decisão do proprietário, F02–F10 podem avançar com MariaDB em ambiente de desenvolvimento/homologação independente (T17 validada). T18 inicia modelo de dados versionado. A conexão ao banco definitivo, migração e gates de integração permanecem em F11, sem bloquear desenvolvimento. Não equivale a aprovação de produção.

## Rev002 — evolução F02/F09 (M09, 04/12/2026)
Serviço de janelas versionadas com inspeção somente leitura aprovado em PR #29, merge 774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c, CI SQL MariaDB/MySQL 47278660803 PASS. Próximo F03: integrar pacote Manager com sessão/ACL/CSRF/auditoria e CRUD por janela; F11 continua gate para diagnóstico Wiki real, migração autorizada, recuperação e produção. Homologação integral R01–R18 inalterada 1/18. Ver PROGRESS.md.

## Rev002 M10 — backend incorporado ao Manager (04/12/2026)
PR Web #599 merge e1b6184817bc08f880e5019a3c2cdcc8ec6ea173, release OIDC 47315377059 success Sinapses 1.6.0 / Manager 0.3.65. F02/F09 incluem agora código compilado e preflight R10 do schema, mas **sem rota CRUD ou migração SQL real**. Próximos gates F03/F09: identidade/ACL/auditoria de janelas, edição otimista e integração com cofre sem segunda autenticação. F11 permanece exigindo grants, backup/restore, instalação limpa e aceite. Histórico R01–R18 1/18, 5,56%. Ver PROGRESS.md.
