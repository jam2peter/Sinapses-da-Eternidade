# Evolução acumulada — Sinapses da Eternidade
**Data de referência:** 04/12/2026 (BRT). **Revisão normativa:** 002 / PDC-001. Marcos únicos; reteste, correção, rebase e checkpoint não contam como nova funcionalidade. Implantação exige release e seleção/hash confirmados. CI não equivale a uso real.

| Indicador | Anterior | Variação | Acumulado |
|---|---:|---:|---:|
| Marcos funcionais distintos implementados | 5 | +1 | 6 |
| Marcos funcionais testados | 5 | +1 | 6 |
| Marcos funcionais integrados em main | 5 | +1 | 6 |
| Marcos funcionais implantados/ativos | 4 | 0 | 4 |
| Marco normativo separado | 1 | 0 | 1 |
| Requisitos integrais aceitos (histórico) | 1/18 | 0 | 1/18 |
| Homologação integral | 5,56% | 0 p.p. | 5,56% |

M05 ampliado pela recuperação de 18 figuras, sem contagem duplicada. M06 é novo marco de código testado em CI e integrado em main do Sinapses, ainda não no runtime. Contagens não são percentual de implementação.

| Marco | Estado acumulado | Evidência |
|---|---|---|
| M01 — interface e entrada única 3D/2D | Produção 1.3.0 | Web #569/#570; 47249420755, 47257492156 |
| M02 — pesquisa textual PT/HE | Produção 1.3.0 | Web #574; 47253300737, 47257492156 |
| M03 — caminhos e metadados de figuras | Produção 1.3.0 | Web #574; 47255220156, 47257492156 |
| M04 — diagnóstico Wiki pelo cofre | Código ativo 1.3.0; prova real pendente | Web #575/#574; 47255554610, 47257492156 |
| M05 — staging de textos e mídias | main; 23 textos históricos e 18/18 SVG recuperados em staging privado | Sinapses #23/#24; Web #578 merge 0c7bd3490507250d5ca755390358784c131b218d, run 47260330553, regressão 47260426314 |
| M06 — schema sinapses_ v1 e store versionado | main; CI MariaDB/MySQL PASS no PR; ainda não integrado ao runtime Manager | Sinapses #25 merge 3a7eb307724b2595152ed3e0382d0bfe80122c9a; 47259944682; regressão 47260242465 |
| G01 — transição normativa Rev002 | main, CI/regressão | Sinapses #22, 2f8aea7ca9ddc6cb7a52250216155fcb89715127 |

## Histórico anterior à Revisão 002
Não somar protótipos legados como funcionalidades da versão atual. Inventário E00–E13 e VALIDATION.md preservados. Nove marcos experimentais de código/validação integrados e testados na arquitetura anterior: T02 piloto SQL (#9), T04 contrato (#8), T14 ECC (#6), T16 backup/restore (#11), T17 MariaDB (#13), T18 persistência versionada (#15), T19 admin (#17), T07a interface (#19) e T07b editor (#21). T03 diagnóstico host-side candidato, QA histórica; não homologado nem integrado na arquitetura atual. T06 diretório Drive é infraestrutura histórica, não função do módulo. E00–E02 documentação e E05 governança não entram nos marcos funcionais. Autenticação paralela anterior não será reutilizada. As evidências históricas não são prova de implantação funcional no Manager.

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

## Acervo recuperável
23 textos em staging (5 amostra, 16 estado vivo pendente, 2 excluídos EST-022/023). 18 SVG anteriormente ausentes agora recuperados byte a byte em runner privado com os hashes do catálogo. 18 arquivos únicos, 4 testes de recuperação PASS. Não foram importados em produção nem copiados para o repositório público; origem imutável central, manifesto e recuperador versionados. Não interpretar recuperação dos SVG como recuperação de todas as imagens originais de Drive/Fotos.

## Regressões e próximos passos
Schema: 47260242453 completed/success; 47260242484 completed/success; 47260242465 in_progress/pendente. Mídia: 47260426417 completed/success; 47260426314 completed/success. Próximo: incorporar schema/store ao módulo Manager via build sem login paralelo, diagnóstico Wiki real, ACL e autorização de migração, integração do staging de mídias ao pacote autossuficiente; reconciliar situação ativa dos 16 estudos. Sem DDL/DML em produção.
