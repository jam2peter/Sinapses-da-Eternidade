# Planejamento dinâmico
Revisão operacional 001 — 02/12/2026. Especificação: [PROMPT.md](PROMPT.md) e [protocolo vigente](docs/PROTOCOLO_MESTRE.md); rotina: [execução autônoma](docs/PROTOCOLO_EXECUCAO_AUTONOMA.md). Roadmap detalhado em [docs/ROADMAP.md](docs/ROADMAP.md), requisitos R01–R18 em [docs/REQUISITOS.md](docs/REQUISITOS.md). A execução segue dependências, não datas arbitrárias.

| Fase | Entrega | Dependência | Situação |
|---|---|---|---|
| F00 | Governança, repositório, protocolo | — | Validada |
| F01 | Requisitos, comparação, piloto, diagnóstico host | F00 | Em andamento |
| F02 | Ontologia, modelo e ambiente independente | F01 para arquitetura final; desenho reversível pode avançar | Pendente |
| F03 | CRUD de nós e sinapses com histórico e ACL | F02 | Pendente |
| F04 | Biblioteca multimídia | F02–03 | Pendente |
| F05 | Bibliografia interoperável | F03–04 | Pendente |
| F06 | Pesquisa e caminhos | F03–05 | Pendente |
| F07 | Visualização 3D/2D responsiva | F03, F06 | Pendente |
| F08 | IA e agentes rastreáveis | F03–07 | Pendente |
| F09 | Janelas de investigação | F03–06 | Pendente |
| F10 | Editorial e importação controlada | F03–09 | Pendente |
| F11 | Segurança, restauração, mobile, auditoria, aprovação e publicação | F02–10 | Pendente |
| F12 | Evolução pós-MVP | F11 | Futuro |

Frentes atuais independentes: diagnóstico host-side e CI do piloto; ontologia/contrato de dados preliminar sem provisionamento; organização de documentação/Drive sem dados privados compartilhados. Priorizar desbloqueio crítico e entregas verificáveis. A cada ciclo revisar critérios, dependências e lacunas. Conclusão inicial exige R01–R18 e critérios das seções 20, 23, auditoria e aprovação aplicável, não apenas código.

Atualização 02/12/2026: T04 entregue no escopo preliminar, PR #8; F02 definitiva permanece pendente dos resultados de T02/T03 e provisionamento T05. Próximas frentes: recuperar evidência específica do piloto MySQL, diagnóstico host-side, diretório Drive independente (T06) e ampliação ECC (T15). A primeira retomada agendada foi registrada, mas não produziu entrega; corrigir efetividade do ciclo T13 sem criar automações duplicadas.

Atualização: T02 validada no escopo experimental; T03 código e QA aprovados, instalação legítima pendente; T06 diretório Drive validado. Priorizar T15 e desenho/testes reversíveis de persistência e recuperação enquanto T03 estiver bloqueada; T05 real depende de host, isolamento e backup/restore.

T16 validada: backup e restauração experimental no MySQL descartável (PR #11). F02 definitiva e T05 continuam bloqueadas. Próxima entrega independente: T15 ou persistência versionada do contrato T04 em runner hospedado, sem produção.

Decisão do proprietário 02/12/2026: MariaDB para desenvolvimento e homologação, migração ao banco definitivo após implementação. T17 validada (PR #13). F02 de desenvolvimento iniciada; T18 READY, T07 depende de T18 e não do banco real. T03/T05 integração final diferida; F11 mantém gates de implantação, isolamento, recuperação e autorização. Próximo ciclo T18.
