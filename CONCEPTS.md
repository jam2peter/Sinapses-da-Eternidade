# Conceitos e conexões
Índice conceitual operacional; ontologia canônica em [docs/ONTOLOGIA.md](docs/ONTOLOGIA.md). Não registrar relações de pesquisa como fatos sem evidência.
| Conceito | Conexão | Natureza |
|---|---|---|
| Torá | fundamenta o projeto | Premissa filosófica explícita |
| Eternidade | núcleo inicial do universo; EST-000 | Premissa de organização do projeto |
| Nó | representa unidade de conhecimento | Modelo técnico |
| Sinapse | conecta dois nós e tem identidade, justificativa e proveniência próprias | Modelo técnico |
| Fonte / referência | fundamenta nó ou sinapse, com trecho | Modelo técnico |
| Recurso digital | associa-se N:N a informações e relações | Modelo técnico |
| Classificação epistemológica | distingue hipóteses, evidências e refutações | Regra epistemológica |
| Janela de investigação | origina perguntas, hipóteses e possíveis nós/sinapses | Modelo técnico |
| Revisão | preserva histórico e impactos editoriais | Modelo técnico |
| Visibilidade e ACL | restringem acesso a nós, relações e recursos | Requisito de segurança |
| Grafo | representação lógica; visualização 3D é camada separada | Decisão preliminar |
| IA | sugere relações, não aprova automaticamente | Regra normativa |

Lacunas: tipos extensíveis, cardinalidades, taxonomia formal, distinção classificação/aprovação, regras de visibilidade transitiva, mapeamento do catálogo sem alterar originais.

## Contrato lógico v1
Cinco classes executáveis: nó, sinapse, referência, recurso, janela. Tipos configuráveis por classe; UUID e revisão sequencial; classificação epistemológica (13 categorias), fundamentação, aprovação, visibilidade e origem independentes. Projeção pública conservadora por dependências em ponto fixo antes da travessia, com IDs apenas. Ver [docs/CONTRATO_DADOS.md](docs/CONTRATO_DADOS.md). Não confundir metadado reviewer com autenticação; publicação e metadados completos ainda pendentes.

## Evolução 04/12/2026 — dossiê de investigação (M08)
O **dossiê** é uma projeção de leitura de uma janela/porta cadastrada, ligada ao estudo de origem (ID e revisão), pergunta, premissa, referências do estudo e sinapses explicitamente existentes. A fonte do estudo **não** prova automaticamente a hipótese da porta; uma resposta textual **não** equivale a conclusão homologada. R07/R10 seguem parciais até evidências por janela, revisão crítica, CRUD, histórico e ACL. Projeto ancorado em EST-000; Torá premissa metafísica, sem inferência científica. Formulação e critérios em [EVOLUCAO_INVESTIGACAO_ORIENTADA](docs/EVOLUCAO_INVESTIGACAO_ORIENTADA.md).

## Conceito M09: janela versionada
Uma janela tem UUID próprio, nó de origem, pergunta, premissa, evidências a favor/contra com referência UUID verificável, conclusão apenas provisória, revisão imutável, draft/private/unverified. Não converter fonte catalogada automaticamente em prova. IDs EST-* históricos não são migrados por este serviço. Fonte: docs/INVESTIGATION_SERVICE.md. M09 R10: PR #29 merge 774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c; SchemaV1::inspect somente leitura e InvestigationService interno com identidade/ACL injetadas, janelas privadas, evidências pró/contra, revisão otimista e histórico. CI MariaDB/MySQL 47278660803 PASS (SINAPSES_INVESTIGATION_STORE=PASS), CI geral 47278660929 PASS, ECC 47278660819 PASS. Sem bundle ou publicação do Manager neste ciclo, sem conexão Wiki real, grants, DDL/DML em produção, novo login ou autorização editorial. Sinapses 1.5.0 continua última seleção ativa comprovada (47276653888). Acumulado M01-M09 9 implementados, 9 testados, 9 integrados main, 6 com código ativo comprovado; requisitos integrais 1/18 (5,56%) histórico, +0,00 p.p. Próximo READY: integrar serviço ao módulo Manager e callbacks reais de sessão/ACL/CSRF/auditoria, pré-vistoria Wiki e instalação limpa, sem migração automática. Ver PROGRESS.md e CHECKPOINTS/2026-12-04-m09-r10-store-gate.md. Tempo ativo não mensurado.

## M10 — prontidão de persistência não equivale a autorização de escrita
SchemaV1::inspect existe no pacote Sinapses via build, mas somente diagnostica identidade/grants/ledger e integridade de esquema já instalado. A inspeção não executa DDL/DML, não substitui backup, não aprova conteúdo, não configura ACL nem torna o serviço de janelas acessível por HTTP. Distinguir do M04 (cofre/conexão), M06 (store), M09 (serviço interno) e do M08 (dossiê). Fonte docs/M10_STORE_BUNDLE.md. 04/12/2026, M10: Web PR #599 merge e1b6184817bc08f880e5019a3c2cdcc8ec6ea173, Sinapses 1.6.0 compilou código de SchemaV1/VersionedStore/InvestigationService no módulo único (sem runtime include) e expôs diagnóstico autenticado/CSRF, somente leitura, de identidade/SELECT 1/grants/schema. CI interface 47315282865, galeria 47315282744, ECC 47315282894 PASS; OIDC release 47315377059 completed/success: JPM_RELEASE_READBACK=PASS Manager 0.3.65, JPM_MODULE_SYNC_LIVE=PASS HTTP200, JPM_MODULE_SELECTION sinapses 1.6.0 1.6.0 True False, JPM_MODULE_INTEGRITY_LIVE=PASS 17/19. Código M09 incluído, mas CRUD vivo NÃO habilitado. Sem conexão real Wiki testada, DDL/DML, migração, alteração editorial, novo login ou custo. Marcos acumulados 10 implementações/10 testados/10 main/7 com código ativo comprovado; homologação integral histórica 1/18=5,56% (+0,00 pp). Duração ativa desconhecida. Matriz R01–R18 e limites em PROGRESS.md e CHECKPOINTS/2026-12-04-m10-storebundle-160.md.
