# Ciclo manual 04/12/2026 — schema Rev002 e recuperação de mídia

HEAD de partida Sinapses 60a089bc8540ef9fbfda81a1892e80b048d6dd80 e Web 5deef3dafa551fa6a0fe97fc39dc56b646dd6ce2; PR/issue/runs consultados. Acesso GitHub restabelecido após ciclo impedido. Sem lease global durável; branches próprias, atualização condicionada ao SHA e merge após gates. Duração ativa desconhecida.

- Sinapses #25, head b758b48aa4f79acb7b469bba4041f0ff244b2a67, merge 3a7eb307724b2595152ed3e0382d0bfe80122c9a. Schema blob a6c4e7d614560564b5154c7cd35ae10166813e1d; store 7657572958fcf8d5156c1bc017868c1d5ad84c68; teste 1bdc641b7185dca00221f2fe5bd5f07e43489b10. Matriz 47259944682/jobs 144796631436 MySQL 8.0.46 e 144796631841 MariaDB 10.11.14: 16 verificações por motor, SINAPSES_MANAGER_SCHEMA_V1=PASS; CI 47259944656/ECC 47259944514 success. Regressão 47260242453 completed/success; 47260242484 completed/success; 47260242465 in_progress/pendente. Cinco tabelas fixas, identidade, autorização do chamador, lock, colunas/PK/FK/engine/checksum, falha parcial fechada, revisão otimista, histórico e restauração privada, Wiki sintética preservada. Não prova grants reais, todos detalhes de schema ou isolamento de privilégios; sem aplicação real de migração.
- Web #578, head original b2150ca91ff14dd6e0435ce9560192bde9900f5d, run 47260195149/job 144797472175: 4 testes PASS e SINAPSES_MEDIA_RECOVERED 18 18, STAGING PASS; ECC/QA success. Main concorrente mudou; compare mostrou mudanças apenas no Manager. Recomposto sobre 43d62d2ee183c5bbf10336e5ccf1f49818101797 em cfe9b0f86488bf4ae5723c26c5c4dd39553643ba; CI 47260330553, ECC 47260330557, editorial 47260330592 success. Merge 0c7bd3490507250d5ca755390358784c131b218d; manifesto 6c61ff1fef4845eeb1c45c9f78c724403a8b1d54; recuperador cf772dbb501f09cdefd37a0a98d8b52c5c9b9a41. Regressão 47260426417 completed/success; 47260426314 completed/success. 18 originais referenciados recuperados por SHA-256 em staging privado descartável, não runtime ou publicação.
- Sinapses 1.3.0 ativo na última release comprovada 47257492156; nenhuma publicação do novo código neste ciclo. O Manager teve atualização concorrente 0.3.49; não atribuir seu avanço ao Sinapses.

Leitura: PDC d5db05a9a51986eff4029e29bb52fbfb2eeaaf8e, Rev002 e355dc73be1167d93328433c92149c2c15e0e0ff, instruções 314d5c6523be7426b6edd091f3454ebfdafe8a7f, AGENTS c10a615e178d74e1b4c163a57ffa38a9cab4e036, mestre 431ba973e1f34a00a01258eeea481922105e93ba, autônomo 20568e7394d029f88bbcba433e7f11491c6a0c80, arquitetura b7cc59233eb3d5d2aa0d8b61a76b6d0002c592b1, ontologia f6b1562c7fe3c228602fbd4eb995ce46a32aa941, checkpoint f0b4eafa4a01fae470ee1842f4773c52e62e72fb, PROGRESS 173894ef84bb6bec2c267fec0c2fe56dd9578f0a; PLAN c534f25a33d92c23e339dc8c45eb516cea302f1d, TASKS 60608d3115e0e0154e8d63dbbb61ad98299eaa6d, LOG 79f5d228ad1e63fe777a32a3a73b249fd2ad793c, DELIVERABLES c9413388788d999463830b604ec8cbf7fbece36a, DECISIONS 0a75144872f1335930a7905c52a3df5b447737c5, CONCEPTS eb80c83b5c50945f97320c0361ea43ca2f6fc6d9, RESEARCH ddb8ad957c18327eb2ba26a6141d7b7527ff1e44 lidos. STATE 781a92eb9df30c330e59aa80327e49b33ef19508 e VALIDATION 9b370409a0358326de8d1cbef3dc37c647c7e249 recuperados com trechos exibidos; leitura semântica integral não comprovada. Manual/core/build/release Manager já registrados no checkpoint anterior; SHA do manual mudou com frente concorrente, releitura da revisão final obrigatória antes de release, não realizada integralmente neste ciclo.

## Evolução acumulada
Implementados 5→6 (+1); testados 5→6 (+1); integrados em main 5→6 (+1); implantados 4→4 (0). M05 ganhou 18 figuras sem duplicar marco. 1 marco normativo e 9 experimentais históricos separados. Homologação integral 1/18 histórico, 5,56%, delta 0 p.p. Nenhum novo ACCEPTED.

## Matriz de requisitos (estado anterior → incremento → estado acumulado)
| ID | Estado anterior | Incremento atual | Estado acumulado e lacuna |
|---|---|---|---|
| R01 | Parcial: entrada única, diagnóstico ativo e staging | Schema sinapses_ testado; 18 figuras verificadas | Parcial; integração SQL e instalação limpa |
| R02 | Parcial: CRUD experimental e catálogo leitura | Store Rev002: cadastro privado, revisão, leitura | Parcial; tipos configuráveis e interface Manager |
| R03 | Parcial: revisões/restore históricos | Histórico, restore e rejeição de revisão obsoleta em ambos motores | Parcial; edição em massa, dedup, ACL e concorrência real |
| R04 | Parcial: 18 figuras ausentes | 18/18 recuperadas por digest em staging privado | Parcial; biblioteca ativa, upload, licença, vínculos N:N |
| R05 | Parcial: busca de referências ativa | Sem entrega específica | Parcial; RIS/BibTeX/CSL-JSON e citações |
| R06 | Parcial: relações/caminhos ativos | Sinapses tipadas e FK no store Rev002 | Parcial; interface e fontes completas |
| R07 | Parcial: classificação no grafo | Store preserva dimensões e rascunhos privados | Parcial; revisão humana/refutação persistida e UI |
| R08 | Parcial: grafo 3D/2D e caminhos ativos | Sem novo recurso do grafo | Parcial; histórico, filtros, carga e proveniência |
| R09 | Pendente | Sem mudança | Pendente; IA, GraphRAG e agentes rastreáveis |
| R10 | Parcial: portas e busca ativa | Schema contempla tipo window; sem novo CRUD de investigação | Parcial; hipóteses, evidências, conclusões e interface |
| R11 | Parcial: texto e caminhos ativos | Figuras recuperadas; conteúdo binário não indexado | Parcial; semântica, similaridade, indexação de arquivos e fontes |
| R12 | Parcial: estudos/TTS e staging | Figuras originais recuperadas sem alteração editorial | Parcial; vínculos versionados, aprovação, impacto |
| R13 | Parcial: interface responsiva | Sem mudança | Parcial; PWA/mobile e administração completa |
| R14 | Parcial: matriz e pilotos | Compatibilidade do schema em MySQL 8.0.46 e MariaDB 10.11.14 | Parcial; host real, stack definitiva, carga |
| R15 | Parcial: login Manager e preflight | DDL fixo, identidade/lock, rascunho e rejeição de aprovação automática | Parcial; ACL/auditoria, grants e validação de uploads |
| R16 | Parcial: backup/restore histórico e staging | Schema v1 com checksum, idempotência, falha parcial bloqueada; mídia íntegra | Parcial; migração real, recuperação integral e runtime |
| R17 | Parcial: release/CI anteriores | CI de duas frentes, integração em main; regressões acompanhadas | Parcial; instalação limpa e validação final |
| R18 | Aceite histórico | Ledger e checkpoint atualizados | Aceite histórico 1/18; auditoria final pendente |

Próxima tarefa: integrar schema/store ao pacote Manager, validar preflight real autorizado, ACL e migração; incorporar mídias verificadas e reconciliar 16 estudos. Sem novos custos, sem segredos, sem alterações de tabelas Wiki ou publicação editorial.
