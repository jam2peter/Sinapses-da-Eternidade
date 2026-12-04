# Evolução acumulada — Sinapses da Eternidade
**Referência:** 04/12/2026 (BRT). **Normas:** Revisão 002 / PDC-001. Contar marcos distintos da versão atual, sem somar rebase, reteste, documentação ou checkpoint. Teste não equivale a implantação, e release do núcleo não equivale à seleção ativa do módulo.

| Indicador | Ciclo anterior | Diferença | Acumulado |
|---|---:|---:|---:|
| Marcos funcionais distintos implementados | 6 | +1 | 7 |
| Marcos funcionais testados | 6 | +1 | 7 |
| Marcos funcionais integrados em main | 6 | +1 | 7 |
| Marcos funcionais ativos comprovados em produção | 4 | +0 | 4 |
| Marco normativo separado | 1 | 0 | 1 |
| Requisitos integrais homologados (histórico) | 1/18 | +0 | 1/18 |
| Homologação integral | 5,56% | +0 p.p. | 5,56% |

M05 (staging de 18 SVG) não é contado novamente como M07; M07 é o recurso funcional novo da galeria no módulo, com 6 SVG associados à amostra ativa. O teste de sala limpa é evidência adicional do M07, não outro marco. O código foi enviado por OIDC, mas `modules.sync` retornou HTTP 503; por isso M07 ainda não aumenta o contador de módulos ativos.

| Marco | Estado acumulado | Evidência |
|---|---|---|
| M01 — interface e entrada única 3D/2D | Ativo comprovado anteriormente em 1.3.0 | Web #569/#570, 47257492156 |
| M02 — pesquisa textual PT/HE | Ativo comprovado anteriormente em 1.3.0 | Web #574, 47257492156 |
| M03 — caminhos e metadados | Ativo comprovado anteriormente em 1.3.0 | Web #574, 47257492156 |
| M04 — preflight Wiki pelo cofre | Código ativo 1.3.0; conexão real não testada no módulo | Web #575/#574, 47257492156 |
| M05 — staging do acervo | 23 textos e 18/18 SVG recuperados no CI, main | Sinapses #23/#24, Web #578, 47260330553 |
| M06 — schema e store sinapses_ versionados | CI MariaDB/MySQL PASS, main Sinapses, fora do runtime Manager | Sinapses #25, 47259944682, 47260691196 |
| M07 — galeria SVG autoportante | main Web; 18 no bundle, 6 para estudos ativos, CI e sala limpa PASS; seleção 1.4.0 não comprovada | Web #580 merge bb832685205f09a56b35bdcbe8cd16fcc65698b6, Web #583 merge 26bafd80ade6207396002b1ef5f7e29fc947bc4a, runs 47261648092/47261875735/47262218177, release 47261945487 |
| G01 — governança Rev002 | main e CI | Sinapses #22, 2f8aea7ca9ddc6cb7a52250216155fcb89715127 |

## Histórico anterior à Revisão 002
Não somar protótipos legados como funcionalidades da versão atual. Inventário E00–E13 e VALIDATION.md preservados. Nove marcos experimentais de código/validação integrados e testados na arquitetura anterior: T02 piloto SQL (#9), T04 contrato (#8), T14 ECC (#6), T16 backup/restore (#11), T17 MariaDB (#13), T18 persistência versionada (#15), T19 admin (#17), T07a interface (#19) e T07b editor (#21). T03 diagnóstico host-side candidato, QA histórica; não homologado nem integrado na arquitetura atual. T06 diretório Drive é infraestrutura histórica, não função do módulo. E00–E02 documentação e E05 governança não entram nos marcos funcionais. Autenticação paralela anterior não será reutilizada. As evidências históricas não são prova de implantação funcional no Manager.

## Matriz de requisitos (estado anterior → avanço do ciclo → estado acumulado)
| ID | Estado anterior | Avanço deste ciclo | Estado acumulado e pendências |
|---|---|---|---|
| R01 | Parcial: módulo único e schema/staging preparados | Imagens passam a integrar o pacote do módulo, sem fontes no runtime | Parcial; instalação limpa completa e SQL real |
| R02 | Parcial: store testado e catálogo somente leitura | Sem CRUD adicional | Parcial; editor e tipos configuráveis no Manager |
| R03 | Parcial: versionamento experimental testado | Sem atualização funcional | Parcial; deduplicação, edição em massa, concorrência e ACL |
| R04 | Parcial: 18 figuras recuperadas em staging | 18 SVG incorporados no pacote; 6 vinculados à amostra exibíveis | Parcial; módulo 1.4.0 sem seleção ativa comprovada, upload/licença/N:N |
| R05 | Parcial: referências pesquisáveis | Sem atualização | Parcial; import/export bibliográfico e citação |
| R06 | Parcial: sinapses e caminhos, store em main | Sem atualização | Parcial; CRUD ligado ao banco vivo |
| R07 | Parcial: classificação epistemológica | Sem atualização | Parcial; aprovação/refutação e persistência real |
| R08 | Parcial: 3D/2D e caminhos | Sem atualização | Parcial; filtros, histórico e carga |
| R09 | Pendente | Sem atualização | Pendente; IA/GraphRAG/agentes rastreáveis |
| R10 | Parcial: portas e estrutura SQL | Sem atualização | Parcial; gestão completa de investigações |
| R11 | Parcial: pesquisa de texto/caminhos e metadados | Imagens disponíveis em pacote; não há indexação semântica de binários | Parcial; similaridade e indexação do conteúdo de arquivos |
| R12 | Parcial: TTS, amostra editorial, staging | Galeria filtra pela amostra editorial ativa; 12 ficam reservadas | Parcial; aprovações, histórico de impacto e ferramentas editoriais |
| R13 | Parcial: interface responsiva | Galeria em cartões responsivos com texto alternativo | Parcial; PWA, testes móveis e administração completa |
| R14 | Parcial: pilhas e benchmarks prévios | Sem atualização | Parcial; stack final e desempenho real |
| R15 | Parcial: autenticação Manager, preflight e guarda SQL | Filtro de XML/atributos no build, hash runtime, CSP data: sem conexões remotas | Parcial; ACL granular/auditoria durável e segurança de uploads |
| R16 | Parcial: schema versionado e staging | Mídia no pacote sem fonte histórica em runtime; teste em sala limpa PASS | Parcial; migração, backup/restore integral e banco Wiki vivo |
| R17 | Parcial: CI, release OIDC e integridade prévios | CI tripla PASS, readback 0.3.51; modules.sync HTTP503 | Parcial; seleção ativa, instalação completa e homologação final |
| R18 | Aceite histórico 1/18 | Ledger/checkpoint cumulativos deste ciclo | Aceite histórico preservado; auditoria final pendente |

## Acervo e instalação

23 textos no staging (5 da amostra, 16 aguardando reconciliação, EST-022 e EST-023 apenas históricos). 18 SVG recuperados por hash exato e incorporados ao PHP compilado Sinapses 1.4.0; seis correspondem aos estudos EST-002, EST-003 e EST-008 presentes na amostra; outras doze não são renderizadas. CI inspeciona XML, atributos e hash, preserva CSP `default-src 'none'` e permite apenas `img-src data:`. A sala limpa com open_basedir, apenas PHP do módulo e script de verificação, obteve `SINAPSES_CLEAN_ROOM_MEDIA=PASS`; não constitui instalação limpa de todas as funcionalidades.

## Produção e bloqueios

Release OIDC Manager 0.3.51 no run 47261945487: `JPM_RELEASE_READBACK=PASS`, hash 7b97972a6b200f6eaf8dd2e7c0fe637f0391520abad2eacc236305247f87b23a; módulo galeria testado `JPM_SINAPSES_GALLERY=PASS`; `JPM_MODULE_SYNC=BLOCKED_HTTP_503`. Monitor `JPM_MONITOR_LIVE=PASS 60`. O gateway 503 já ocorria na 0.3.49 e 0.3.50; não deduzir causa sem diagnóstico autorizado. A publicação do núcleo foi verificada; versão Sinapses 1.4.0 ainda não tem seleção/hash em runtime comprovados. Não houve DDL/DML no banco Wiki ou publicação de estudo.

## Próximas tarefas

1. Diagnosticar o 503 do gateway sem expor caminhos/segredos e confirmar `JPM_MODULE_SELECTION sinapses 1.4.0` e integridade/versão ativa via método autorizado.
2. Incorporar SchemaV1/VersionedStore ao módulo Manager sem login paralelo; teste de instalação limpa total e teste real somente leitura do perfil Wiki antes de migração.
3. Reconciliar estado ativo dos 16 textos e recuperar fontes de imagens externas não presentes no inventário SVG.
