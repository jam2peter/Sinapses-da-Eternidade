# Evolução cumulativa — Sinapses da Eternidade

**Ciclo M10 (04/12/2026, BRT)** — backend M09 incorporado e inspeção segura do armazenamento no Manager. Revisão 002 e PDC-001 revisão 001 vigentes; nenhum critério relaxado. **Web PR #599**, merge `e1b6184817bc08f880e5019a3c2cdcc8ec6ea173`, módulo `sinapses 1.6.0`, Manager `0.3.65`. [Readback OIDC 47315377059](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315377059) **success** com `JPM_MODULE_SELECTION sinapses 1.6.0 1.6.0 True False`. **M10 não significa CRUD produtivo ou migração Wiki.**

## Contagem cumulativa de marcos distintos

| Indicador | Anterior M09 | Avanço neste ciclo | Acumulado M10 |
|---|---:|---:|---:|
| Marcos funcionais implementados | 9 | +1 (M10) | 10 |
| Marcos com testes aprovados | 9 | +1 (M10) | 10 |
| Marcos integrados à main Sinapses ou Web | 9 | +1 (M10) | 10 |
| Marcos funcionais com código selecionado/ativo comprovado no Manager | 6 | +1 (M10) | 7 |
| Marco normativo G01 (separado) | 1 | +0 | 1 |
| Requisitos integralmente homologados | 1/18 | +0 | 1/18 |
| Homologação integral | 5,56% | +0,00 ponto percentual | 5,56% |

**Escopo:** M10 é a inspeção autônoma de **estrutura versionada de investigações** e o empacotamento do backend do módulo, diferente do M04 (verificação básica de conexão e grants), M06 (SchemaV1/VersionedStore de desenvolvimento), M08 (dossiê legível) e M09 (CRUD de biblioteca somente em desenvolvimento). O empacotamento do M09 **não conta outra vez** como CRUD criado. Seleção ativa atesta presença/execução do módulo 1.6.0, mas o fluxo de escrita e conexão real Wiki não foram exercitados.

## Marcos M01–M10 — estado acumulado

| Marco | Estado em M10 | Evidência |
|---|---|---|
| M01 — universo 3D/2D | Código ativo preservado | release Web 47315377059 |
| M02 — pesquisa PT/HE | Código ativo preservado | release Web 47315377059 |
| M03 — caminhos e proveniência | Código ativo preservado | release Web 47315377059 |
| M04 — preflight Wiki anterior | Código ativo, conexão real não homologada | Web #575 e 47315377059 |
| M05 — staging 23 textos/18 SVG | Main, não runtime dependente | Sinapses #23/#24 e Web #578 |
| M06 — SchemaV1/VersionedStore | Integrado/testado em desenvolvimento | Sinapses #25, 47259944682 |
| M07 — galeria autoportante | Código ativo da 1.6.0 | Web #580/#583, 47315376292 |
| M08 — dossiê de leitura | Código ativo da 1.6.0 | Web #595, 47315377059 |
| M09 — CRUD interno VersionedStore/InvestigationService | Código de backend agora embarcado, **sem UI ou mutação ativa** | Sinapses #29, 47278660803; Web #599 |
| M10 — inspeção versionada e pacote único | **Integrado, testado, selecionado em produção**; diagnóstico requer POST autenticado, ainda não executado no Wiki real | Web #599, runs 47315282865/47315282744/47315282894 e 47315377059 |

## Matriz cumulativa R01–R18 — anterior, delta e estado acumulado

| ID | Estado anterior | Avanço do ciclo | Estado acumulado e pendências |
|---|---|---|---|
| R01 | Parcial: módulo único, armazenamento M09 só em desenvolvimento | Cópia versionada do backend embutida no módulo sem fonte externa em runtime | Parcial: instalação limpa total e dados SQL vivos |
| R02 | Parcial: nós com persistência testada mas não UI Manager | Sem novo CRUD de nós | Parcial: CRUD de nós, tipos e metadados pela UI |
| R03 | Parcial: histórico e revisão esperada no store M09 | Classes de revisão entregues no bundle, sem rotas de escrita | Parcial: editar/restaurar e controlar concorrência em produção |
| R04 | Parcial: galeria offline 18 SVG/6 ativos | Bundle de mídia preservado; regressão sala limpa PASS | Parcial: uploads, licenças e vínculos N:N |
| R05 | Parcial: referências do estudo e evidência em M09 | Nenhuma importação/exportação nova | Parcial: DOI/ISBN, ABNT/RIS/BibTeX/CSL-JSON |
| R06 | Parcial: grafo e relações em interface | Store de sinapses empacotado, sem CRUD acessível | Parcial: CRUD de sinapses e revisão funcional |
| R07 | Parcial: separação de hipóteses/conclusões M08/M09 | No backend incluído, drafts seguem não aprovados | Parcial: refutação e revisão editorial reais |
| R08 | Parcial: grafo 3D/2D e caminhos | Sem alteração do grafo | Parcial: filtros, histórico e escala |
| R09 | Pendente: IA assistiva rastreável | Sem alteração | Pendente: sugestão com proveniência, revisão humana |
| R10 | Parcial: dossiê ativo e serviço de janela testado fora do módulo | Backend de janelas incorporado à 1.6.0; diagnóstico interno de prontidão adicionado | Parcial: CRUD com sessão, ACL e auditoria; SQL Wiki real |
| R11 | Parcial: busca PT/HE, caminhos | Sem alteração funcional | Parcial: semântica, indexação de arquivos e similaridade |
| R12 | Parcial: editorial/TTS | Sem mudança editorial | Parcial: aprovações e impacto de revisão |
| R13 | Parcial: UI única responsiva | Diagnóstico em Administração interna, sem submenu Manager | Parcial: PWA/móvel e CRUD responsivo |
| R14 | Parcial: stack experimental homologada em bancos efêmeros | Backend versão fixa no build, sem dependências remotas | Parcial: benchmark final e implantação por stack |
| R15 | Parcial: cofre Manager, preflight, ACL injetável ainda sem integração HTTP | Novo POST CSRF, status sanitizado, audit de diagnóstico; sem acesso a mutação | Parcial: ACL por registro e auditoria persistida das alterações |
| R16 | Parcial: schema/store em CI, sem Wiki real | SchemaV1::inspect disponível no bundle somente após identidade/grants; não executa DDL | Parcial: grants/backup/migração/restauração real |
| R17 | Parcial: CI/ OIDC e 1.5.0 ativa | 1.6.0 release OIDC, HTTPS readback, HTTP200 sync, integridade e seleção PASS | Parcial: CRUD, instalação limpa total e aceite integral |
| R18 | Aceite histórico R18 | Checkpoint e ledger M10 versionados; sem novo requisito concluído | Aceite histórico preservado; auditoria final pendente |

## Evidências M10 — desenvolvimento, integração, implantação

- **Origem:** Sinapses `app/manager/SchemaV1.php` blob `5b70551e81c2765f1e49e0470aa7eba2ac3e3665`, `VersionedStore.php` blob `7657572958fcf8d5156c1bc017868c1d5ad84c68`, `InvestigationService.php` blob `16695b89ce5eebdf6873f14b9f2d647aefb90ab5`. Cópia compilável Web `sinapses-store.inc` blob `267e62cf58edde2d424f5c0f95c39ab7d7e85f6d`, injetada no build, não importada por runtime; requisitos de namespace adaptados.
- **CI de PR Web #599**, head `0bf5158a849970b1a79d29bc633a4cffc8d5144b`: [interface 47315282865](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315282865) success `JPM_SINAPSES_STORE_PREFLIGHT=PASS`, [galeria 47315282744](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315282744) success `JPM_SINAPSES_STORE_BUNDLE=PASS` e `SINAPSES_CLEAN_ROOM_MEDIA=PASS`; [ECC 47315282894](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315282894) success. Ausência/ambiguidade de cofre, grants insuficientes, identidade e `SELECT 1`, erros e XSS sanitizados, CSRF validado em fixtures.
- **Merge Web main:** `e1b6184817bc08f880e5019a3c2cdcc8ec6ea173`. **Release OIDC [47315377059](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315377059)** completed/success, `JPM_RELEASE_READBACK=PASS 0.3.65 7666e85cb0961d3798fd18fa4ca80862c0e4845d34d3db4bdc20e82e0d1af831`; `JPM_MODULE_SYNC_ATTEMPT=1 HTTP_200`; `JPM_MODULE_SYNC_LIVE=PASS 0.3.65 19`; `JPM_MODULE_SELECTION sinapses 1.6.0 1.6.0 True False`; `JPM_MODULE_INTEGRITY_LIVE=PASS 17 19`.
- **Limites:** teste da conexão Wiki real `SELECT 1`, grants e inspeção do esquema exigem acionar o botão na Administração autenticada; nenhum resultado vivo neste ciclo. Nunca executar DDL ou ativar escrita até backup, controle de privilégios, autorização e QA. **Não há CRUD das janelas habilitado no módulo**, nem ACL/auditoria por registro ativadas. Nenhuma modificação de tabela Wiki, dado editorial, origem EST-000, publicações EST-022/023 ou login. Duração ativa mensurada: desconhecida. Meta operacional de 1 requisito integral novo não atingida.

## Próximo READY

R10/R15/R16: conectar a `SdInvestigationService` à identidade/ACL/auditoria oficial do Manager e persistência Wiki somente após `SELECT 1`, grants, backup/restore e autorização explícita. Definir mapeamento de IDs editoriais para UUID sem falsificar fontes; implementar UI de CRUD/testes de segurança, concorrência e instalação limpa. Em paralelo, biblioteca e reconciliação de estudos/mídia com proveniência, seis domínios, EST-000 preservado, EST-022/023 excluídos do ativo. **R01–R18: 1/18, 5,56%, +0,00 p.p.**

---

## Histórico preservado — ciclo M09 e anteriores

**Ciclo:** 04/12/2026 BRT — persistência versionada de janelas (M09) em desenvolvimento. **Governança:** mestre 001, Revisão 002, PDC-001. **Código:** [Sinapses PR #29](https://github.com/jam2peter/Sinapses-da-Eternidade/pull/29), merge `774bc47f2d6c0a7b85caeb67b3fa5836f3349c1c`. Sinapses 1.5.0 continua a versão ativa comprovada no Manager pelo ciclo M08; **M09 não foi implantado nem conectado ao cofre Wiki vivo**.

## Indicadores cumulativos sem duplicação

| Indicador e escopo | Antes (M08) | Avanço do ciclo | Acumulado |
|---|---:|---:|---:|
| Marcos funcionais implementados | 8 | +1 (M09) | 9 |
| Marcos funcionalmente testados (escopo correspondente) | 8 | +1 (M09) | 9 |
| Marcos integrados na main de desenvolvimento ou runtime | 8 | +1 (M09) | 9 |
| Marcos de código com seleção ativa comprovada no Manager | 6 | +0 | 6 |
| Marco normativo G01 | 1 | +0 | 1 |
| Requisitos integralmente homologados | 1/18 | +0 | 1/18 |
| Homologação integral | 5,56% | +0,00 p.p. | 5,56% |

**M09** é o serviço funcional novo de investigação versionada e controlada por autorização injetada, **não** reimplementação do SchemaV1/VersionedStore (M06), nem do dossiê de leitura (M08). CI SQL efêmero não representa ativação do código no Manager ou permissão de migração. Critérios de R01–R18 preservados.

| Marco | Estado atual | Evidência |
|---|---|---|
| M01–M04 | Código ativo no Manager 1.5.0 (M04 preflight real não homologado) | Release 47276653888 |
| M05 | Staging independente do acervo | Sinapses #23/#24, Web #578 |
| M06 | SchemaV1/VersionedStore integrados e testados em desenvolvimento; fora do runtime | Sinapses #25, 47259944682 |
| M07 | Galeria do bundle 1.5.0 selecionada | 47276653888, 47276476480 |
| M08 | Dossiê de perguntas no módulo ativo 1.5.0 | Web #595, 47276653888 |
| M09 | Serviço de investigação versionada **em desenvolvimento**, não runtime Manager | Sinapses #29, 47278660803/47278660929/47278660819 |

## Matriz de requisitos R01–R18 — antes / avanço / acumulado

| ID | Estado anterior | Avanço deste ciclo | Estado acumulado e pendências |
|---|---|---|---|
| R01 | Parcial: módulo único e schema isolado em desenvolvimento | Serviço novo não cria app ou banco separado | Parcial: instalação limpa e integração Wiki real |
| R02 | Parcial: nós ainda sem CRUD no Manager | Serviço exige nós de origem tipados, não cria editor de nós | Parcial: CRUD de nós e tipos |
| R03 | Parcial: histórico em store de desenvolvimento | Revisões otimistas e histórico imutável das janelas testados em 2 bancos | Parcial: dedup, concorrência real, edição em massa, ACL no Manager |
| R04 | Parcial: 18 SVG e galeria 6 ativa | Sem avanço de mídia | Parcial: upload, vínculo N:N/licença |
| R05 | Parcial: referências pesquisáveis no dossiê | Evidências exigem referência UUID presente; evita referência fantasma | Parcial: interoperabilidade e citação formal |
| R06 | Parcial: sinapses com caminho em interface | Sem CRUD adicional | Parcial: persistência e tipos |
| R07 | Parcial: hipóteses distintas de fatos | Campo aberto não pode virar prova/approved automaticamente; refutação estruturada pendente | Parcial: revisão epistemológica e evidências duráveis no Manager |
| R08 | Parcial: 3D/2D e caminhos | Sem alteração visual | Parcial: filtros e carga |
| R09 | Pendente: IA rastreável | Sem inferência por IA | Pendente: sugestão com fonte e aprovação |
| R10 | Parcial: dossiês somente leitura em runtime | CRUD interno em CI: criar/revisar/ler/histórico, evidência pró/contra, ACL injetável | Parcial: formulário/rotas no Manager, grants Wiki, ACL/auditoria reais |
| R11 | Parcial: busca textual/caminhos | Sem novo motor de busca | Parcial: similaridade/semântica/arquivos |
| R12 | Parcial: editorial/TTS | Sem publicação automática | Parcial: aprovações e impacto |
| R13 | Parcial: navegação responsiva | Backend sem mudança de PWA | Parcial: móveis/PWA |
| R14 | Parcial: stack testada | Compatibilidade nova MariaDB e MySQL de serviço de janelas confirmada CI | Parcial: desempenho real e stack final |
| R15 | Parcial: identidade Manager e preflight | ACL deny-by-default injetável e provas negativas em CI; nenhuma sessão paralela | Parcial: identidade/CSRF/auditoria em runtime |
| R16 | Parcial: schema/store experimentais | Inspeção somente leitura de schema/ledger e rollback transacional CI PASS | Parcial: Wiki real, backup/restore integral e isolamento |
| R17 | Parcial: release runtime 1.5.0 e CI | Nova biblioteca PR #29 integrada; CI/ECC e matriz ambos bancos PASS | Parcial: integrar ao bundle, seleção/HTTPS e homologação |
| R18 | Aceite histórico 1/18 | Registros de governança deste ciclo | Aceite histórico preservado; auditoria final pendente |

## Evidência e bloqueios

- SchemaV1 agora possui `inspect` estritamente de leitura e fail-closed de integridade/ledger sem DDL.
- `InvestigationService` oferece CRUD interno de janelas privadas: cria UUID, questionamento, origens com FKs, argumentos pró/contra vinculados a referências, conclusão apenas provisória, histórico append-only e revisão esperada. Identidade e ACL são callbacks exigidos do Manager confiável; não contém autenticação ou endpoint público.
- GitHub Actions [schema MySQL+MariaDB 47278660803](https://github.com/jam2peter/Sinapses-da-Eternidade/actions/runs/47278660803): `SINAPSES_INVESTIGATION_STORE=PASS`, `SINAPSES_MANAGER_SCHEMA_V1=PASS`, verificadas autorização negada, identidade, não promoção a conhecimento aprovado, transações, hashes e sentinela Wiki de teste. [CI 47278660929](https://github.com/jam2peter/Sinapses-da-Eternidade/actions/runs/47278660929) e [ECC 47278660819](https://github.com/jam2peter/Sinapses-da-Eternidade/actions/runs/47278660819) success no SHA `2bc7294efd64cc50e3783d4298b47bd89b4b718d`.
- Sem nova versão Sinapses do bundle, sem sincronização em runtime do M09, sem SQL nem credencial Wiki real, sem publicação editorial, sem novo custo. O Manager main evoluiu paralelamente; não alterar produção para testar bibliotecas.
- Meta PDC de um requisito integral homologado por ciclo não atingida: **1/18, 5,56%**, 17 grupos sem homologação integral.

## Próximo READY

Integrar a classe aprovada ao pacote autossuficiente Manager sob autorização da sessão oficial, CSRF, ACL por registro e auditoria append-only; garantir build sem dependência runtime de GitHub/legado e teste de instalação limpa. Separadamente, pré-vistoria real do perfil Wiki (SELECT 1 e grants) sem DDL antes de migração autorizada; conciliação do acervo e bibliografia continuam. Ver [docs/INVESTIGATION_SERVICE.md](docs/INVESTIGATION_SERVICE.md).

---

## Registro histórico preservado — M08 / Sinapses 1.5.0 (não é o ciclo mais recente)

**Ciclo:** 04/12/2026 BRT — investigação orientada à pergunta, Manager 0.3.58 / Sinapses 1.5.0. **Normas:** Revisão 002 e PDC-001. **Registro de código:** [Web PR #595](https://github.com/jam2peter/JamPeter-Web-Infrastructure/pull/595), main `86ce741ffb2df1ed0db73457920f3f343e6c7260`; **governança:** [Sinapses PR #27](https://github.com/jam2peter/Sinapses-da-Eternidade/pull/27), main `6463de96913561a4aa696cff246e5609f79ba131`. A meta operacional de pelo menos um requisito **integralmente homologado** por ciclo **não foi cumprida**; entrega funcional M08 aprovada e ativada não é equivalente a R10 ACCEPTED.

## Indicadores cumulativos: marcos funcionais distintos

| Indicador e escopo | Antes (ciclo 1.4.0) | Avanço neste ciclo | Acumulado |
|---|---:|---:|---:|
| Marcos de implementação M01–M08 | 7 | +1 (M08) | 8 |
| Marcos com testes automatizados aprovados | 7 | +1 (M08) | 8 |
| Marcos integrados na main dos repositórios oficiais | 7 | +1 (M08) | 8 |
| Marcos de código com seleção ativa comprovada no Manager | 4 | +2 (M07, M08) | 6 |
| Marco normativo G01 separado | 1 | +0 | 1 |
| Requisitos integralmente homologados (histórico) | 1/18 | +0 | 1/18 |
| Percentual de homologação | 5,56% | +0,00 p.p. | 5,56% |

**Regra de contagem:** documentação, revisões de texto, commits, PRs, rebase, retestes, CI, hash, staging e checkpoint não criam marcos funcionais. M07 foi implementado/integrado/testado antes, e **apenas agora** entrou no contador de seleção ativa, sem somar implementação novamente. M08 é o dossiê de investigação, funcionalidade nova da versão 1.5.0. M05 staging não é contado como segunda biblioteca. “Código ativo” nesta matriz significa seleção `sinapses 1.5.0`, `enabled=True`, `deleted=False`, integridade aprovada, mais testes funcionais no CI. Não significa homologação de interação humana real em navegador, dados SQL vivos ou R01–R18.

## Marcos M01–M08 (estado cumulativo)

| Marco | Situação acumulada | Evidência representativa |
|---|---|---|
| M01 — interface única 3D/2D | Ativo, permanece em 1.5.0 | #569/#570, 47257492156; 47276653888 |
| M02 — pesquisa PT/HE | Ativo, permanece em 1.5.0 | #574, 47257492156; 47276653888 |
| M03 — caminhos/metadados | Ativo, permanece em 1.5.0 | #574, 47257492156; 47276653888 |
| M04 — preflight cofre Wiki | Código ativo; conexão real não homologada | #575, 47257492156; 47276653888 |
| M05 — staging de 23 textos e 18 SVG | Integrado, não é runtime independente | Sinapses #23/#24; Web #578, 47260330553 |
| M06 — SchemaV1 / VersionedStore | Testado MariaDB/MySQL, na main Sinapses; ainda fora do runtime Manager | Sinapses #25, 47259944682/47260691196 |
| M07 — galeria verificada 18 SVG/6 visíveis | Código ativo via módulo 1.5.0, testado incluindo sala limpa de mídia | Web #580/#583; 47276476480; 47276653888 |
| M08 — dossiê de investigação | Implementado, testado, main Web e código selecionado ativo na 1.5.0 | Web #595, merge 86ce741, 47276476589, 47276476483, 47276653888 |

## Matriz R01–R18 (anterior → avanço deste ciclo → acumulado)
| ID | Estado anterior | Avanço do ciclo | Estado acumulado e pendências |
|---|---|---|---|
| R01 | Parcial: módulo autossuficiente e schema em staging | Sem nova mudança de independência | Parcial: instalação limpa integral e SQL Wiki real |
| R02 | Parcial: catálogo e contrato SQL sem CRUD no Manager | Leitura da pergunta; sem criação/edição | Parcial: CRUD e tipos configuráveis |
| R03 | Parcial: versionamento experimental | Origem e revisão exibidas, sem operações de histórico | Parcial: deduplicação, edição em massa, concorrência e ACL |
| R04 | Parcial: 18 SVG no pacote, seis da amostra | Seleção 1.5.0 comprova código da galeria ativo; testes mantidos | Parcial: upload, licenças, N:N e mídia integral |
| R05 | Parcial: referências pesquisáveis | Referências do estudo exibidas no dossiê sem atribuí-las como prova da hipótese | Parcial: import/export BibTeX/RIS/CSL-JSON e citações |
| R06 | Parcial: sinapses e caminhos no catálogo | Dossiê lista somente sinapses explícitas por classificação | Parcial: CRUD integrado ao banco Wiki |
| R07 | Parcial: tipos epistemológicos no catálogo | Hipóteses discriminadas, ausência de conclusão explícita, regressão PASS | Parcial: refutação, evidências e aprovação persistidas |
| R08 | Parcial: grafo 3D/2D e caminhos | Sem mudança visual no grafo | Parcial: filtros, histórico e carga |
| R09 | Pendente: IA opcional | Nenhuma geração ou aprovação por IA | Pendente: sugestões rastreáveis, GraphRAG/agentes |
| R10 | Parcial: 16 portas e estrutura SQL | Dossiê interno por ID com pergunta/origem/fontes/sinapses; testes e seleção em produção PASS | Parcial: CRUD, evidências por hipótese, persistência e ACL |
| R11 | Parcial: texto/caminhos/metadados | Resultado de pesquisa direciona à pergunta exata | Parcial: semântica, arquivos e similaridade |
| R12 | Parcial: editorial/TTS e staging | Sem alteração de publicações ou aprovações | Parcial: fluxo editorial, impacto e aprovações |
| R13 | Parcial: interface responsiva | Rota de dossiê dentro da página única do Manager, render testado | Parcial: PWA e testes reais de dispositivos |
| R14 | Parcial: matriz tecnológica e benchmarks | Nenhuma mudança de stack nem benchmark produtivo | Parcial: desempenho/carga da solução final |
| R15 | Parcial: autenticação Manager e pré-vistoria SQL | Rejeição de IDs/duplicatas/arestas ocultas e HTML inseguro em testes | Parcial: ACL granular, auditoria persistida e uploads |
| R16 | Parcial: schema testado e acervo staged | Nenhuma DDL/DML ou migração Wiki real | Parcial: backup/restore completo, isolamento e banco vivo |
| R17 | Parcial: CI e OIDC; sync antes HTTP503 | CI/ECC PASS, release readback, modules.sync HTTP200, seleção 1.5.0 e integridade PASS | Parcial: instalação limpa total, workflow editorial e aceites integrais |
| R18 | Aceite histórico 1/18 | Continuidade documental/ledger atualizados; sem segunda homologação | Aceite histórico preservado; auditoria final pendente |

## Testes, integração e implantação verificados

- **PR Web #595** head `053960fd982c08bbab8c7eccfb39e09c7d879a6e` e merge na main `86ce741ffb2df1ed0db73457920f3f343e6c7260`. `JPM_SINAPSES_INVESTIGATION=PASS`: estudo EST-000/porta EST-000-P001; ausência de fontes não fabrica bibliografia; classificação de hipóteses; ID desconhecido e duplicado rejeitados; exclusões editoriais; não exibição de dados ocultos; escape de XSS; fluxo interno. `JPM_SINAPSES_INTERFACE=PASS`, `JPM_SINAPSES_SINGLE_ENTRY=PASS`, `JPM_SINAPSES_AUTO_REPLACE_TEST=PASS`.
- **CI de PR:** [interface 47276476589](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276476589) success; [galeria 47276476480](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276476480) success (`SINAPSES_CLEAN_ROOM_MEDIA=PASS`); [ECC 47276476483](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276476483) success. Sinapses documentação #27: CI 47276597362, ECC 47276597202, Schema v1 47276597256 success.
- **Release em produção pelo canal OIDC:** [run 47276653888](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47276653888) success, `JPM_RELEASE_READBACK=PASS 0.3.58 cd0dc6d6ef029c8877018ec15027f6b393bd24ec6a67742138b18f20be5a5601`, `JPM_MODULE_SYNC_ATTEMPT=1 HTTP_200`, `JPM_MODULE_SYNC_LIVE=PASS 0.3.58 19`, `JPM_MODULE_SELECTION sinapses 1.5.0 1.5.0 True False`, `JPM_MODULE_INTEGRITY_LIVE=PASS 17 19`. Galeria e investigação passaram no teste de fonte executado no release. Monitor `JPM_MONITOR_LIVE=PASS 76`. Gateway 503 do ciclo anterior deixou de bloquear esta sincronização: não inferir resolução de todas as causas históricas.
- **Limitações:** a UI administrativa autenticada em navegador não foi exercitada interativamente nesta sessão. Cofer Wiki: nem `SELECT 1` real nem privileges nem migração real do Sinapses; não declarar R16 ou R10 aceitos. EST-000 preservado; EST-022/023 continuam fora das listas ativas, arquivos históricos preservados. Sem nova credencial, tabela Wiki modificada, DDL/DML, novo custo, login paralelo ou publicação editorial.

## Próximas tarefas técnicas

1. Adaptar SchemaV1/VersionedStore ao módulo Manager com ACL Manager, backup e `sinapses_` em sandbox MariaDB/MySQL; somente após preflight real `SELECT 1` e privilégios estudar migração autorizada.
2. Evoluir M08 para CRUD de janelas e evidências favoráveis/contrárias, referências por hipótese, revisão crítica, concorrência, histórico e permissão.
3. Reconciliar 16 estudos ainda fora da amostra ativa e mídia histórica; preservar EST-000, excluir EST-022/023 dos mapas e publicações.
4. Executar instalação limpa completa sem fontes legadas e verificação funcional humana autenticada em computadores/celulares.

**Duração ativa do ciclo:** desconhecida (não mensurada). Nenhuma estimativa inferida a partir de horários de commits e CI.

---

## Registro histórico preservado do ciclo anterior — galeria 1.4.0 (não é o estado mais recente)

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
