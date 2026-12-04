# Inventário de entregas
| ID | Entrega | Local | Estado |
|---|---|---|---|
| E00 | Protocolo e governança | docs/PROTOCOLO_MESTRE.md, AGENTS.md, docs/CONTINUIDADE.md | Validada documentalmente |
| E01 | Inventário de requisitos e matriz | docs/REQUISITOS.md, docs/MATRIZ_TECNOLOGICA.md | Validada documentalmente |
| E02 | Inventário da infraestrutura | docs/INVENTARIO_JAMPETER_WEB.md, docs/INFRAESTRUTURA.md | Validada documentalmente |
| E03 | Piloto MySQL | PR #9 integrado; experiments/mysql-graph/; docs/PILOTO_MYSQL.md | VALIDATED no escopo experimental; 3 BENCH, 111005 nós/555005 arestas; run 46838868698 |
| E04 | Diagnóstico externo | [Web #550](https://github.com/jam2peter/JamPeter-Web-Infrastructure/pull/550) | CI PASS, runtime TCP falhou |
| E05 | Governança autônoma | arquivos raiz e CHECKPOINTS/ | Documentos conferidos e agendamento ativo; primeira execução agendada ainda não verificada |
| E06 | Modelo definitivo e aplicação | fases F02–F11 | Pendentes |
| E07 | ECC AgentShield e práticas de engenharia | docs/ECC.md, AGENTS.md, .github/workflows/ecc-agentshield.yml, PR #6 | Integrada; auditoria inicial PASS com cobertura limitada |
| E08 | Contrato lógico v1 e testes | docs/CONTRATO_DADOS.md, experiments/ontology/contract.py, tests/estudos/test_knowledge_contract.py, PR #8 | Integrado; 16 testes novos PASS, escopo sintético |
| E09 | Extensão de diagnóstico host-side | PR central #551 | Fonte validada, 7 workflows PASS; draft, sem instalação real |
| E10 | Diretório independente Google Drive | Pasta Sinapses da Eternidade na raiz do Drive do proprietário | VALIDATED: criação, readback, acesso privado; URL não publicada |
| E11 | Backup e restauração experimental | docs/PILOTO_RECUPERACAO.md, experiments/mysql-graph/backup_restore.php, PR #11 | VALIDATED: oito tabelas, digest, rollback e restauração exata; sem produção |
| E12 | Homologação MariaDB | docs/HOMOLOGACAO_MARIADB.md, .github/workflows/mariadb-homologation.yml, PR #13 | VALIDATED: grafo, recuperação, autenticação local; sem persistência durável ou produção |
| E13 | Editor protegido inicial | docs/EDITOR_CONHECIMENTO.md, app/admin/knowledge.php, PR #21 | VALIDATED no escopo inicial; matriz 46925792430 PASS; sem produção |
Atualize o inventário com caminho, SHA, testes, escopo e limitações a cada entrega. Nenhuma implantação da nova aplicação ocorreu.


## Revisão 002
Marcos cumulativos M01–M05 e G01, com estados e evidências não duplicados: [PROGRESS.md](PROGRESS.md). O inventário E00–E13 é histórico, não confundir com o módulo atual. Staging #23/#24 integrado; quatro marcos funcionais de código ativo no Sinapses 1.3.0.


Rev002 M06 — app/manager/SchemaV1.php e VersionedStore.php, #25, CI 47259944682. M05 ampliado — Web #578 manifesto e recuperação de 18 SVG, sem novo marco duplicado. Ver PROGRESS.md.


Rev002 M07 — galeria 1.4.0 com 18 SVG no módulo autocontido, seis visíveis, Web #580 e #583, CI 47261648092/47262218177, núcleo publicado em 47261945487, seleção ativa bloqueada por 503. M05 staging mantém contagem única; detalhes em PROGRESS.md.
