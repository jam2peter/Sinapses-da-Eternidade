# Sinapses — ciclo 04/12/2026 — galeria 1.4.0 e sala limpa parcial

## Base e concorrência
Sinapses main 14b9da0b954011bc5b8f1af2f9fc34e1b941660e; Web início 0c7bd3490507250d5ca755390358784c131b218d, atualizado por JPM 0.3.50 8ebca9b74a08214922f5a4e52ec3c01881ba6087, alteração concorrente no workflow recomposta em 596e172227de3fdc1b358878abe0f9453e50243f. Nenhum force push; CAS/PR e checks. Web main após integração da galeria bb832685205f09a56b35bdcbe8cd16fcc65698b6; PR de sala limpa #583 merge 26bafd80ade6207396002b1ef5f7e29fc947bc4a. Sem lease global durável; duração real ativa desconhecida, não computar como tempo contínuo.

## Implementação
- Web PR #580, commit inicial 9b47a0fbfb18915aad7cefaedf21932ca8e15d4b, recomposto 596e172227de3fdc1b358878abe0f9453e50243f, integrado bb832685205f09a56b35bdcbe8cd16fcc65698b6. Sinapses 1.4.0, Manager 0.3.51. Builder incorpora 18 SVG originais por SHA-256, validando XML permitido, sem arquivo/HTTP de outras aplicações no runtime. Galeria renderiza 6 da amostra; outras 12 permanecem fora do HTML. CSP altera somente img-src data:, preserva bloqueio padrão e scripts nonce. Tests 47261648092 (JPM_SINAPSES_GALLERY=PASS, 18 bundle, 6 visíveis), recomposto 47261875735, interface 47261875823, ECC 47261875726 success.
- Web PR #583, head 7937fadecee4e75c0398043618f8d6472c9e743d, merge 26bafd80ade6207396002b1ef5f7e29fc947bc4a. Teste de sala limpa de galeria com open_basedir restrito, PHP compilado e sem pastas históricas, `SINAPSES_CLEAN_ROOM_MEDIA=PASS`, run 47262218177; ECC 47262218169 PASS. Acrescentou gate ao CI específico e ao release oficial. Não é instalação limpa integral de Manager.
- Readback Manager release 47261945487: JPM_RELEASE_READBACK=PASS 0.3.51 SHA 7b97972a6b200f6eaf8dd2e7c0fe637f0391520abad2eacc236305247f87b23a, JPM_SINAPSES_GALLERY=PASS, JPM_MONITOR_LIVE=PASS 60. Mas modules.sync=BLOCKED_HTTP_503; nenhuma evidência de seleção ativa de Sinapses 1.4.0. Mesmo erro na release 0.3.50 run 47261360759. Não inferir funcionamento humano/ativação.
- Nova migração SQL: nenhuma. Credenciais cofre Wiki não lidas no chat, tabelas Wiki inalteradas. Qualidade restrita à CI e readback que de fato passaram.

## Documentos
Protocolos/revisão mantidos: PDC d5db05a9a51986eff4029e29bb52fbfb2eeaaf8e, Rev002 e355dc73be1167d93328433c92149c2c15e0e0ff, mestre 431ba973e1f34a00a01258eeea481922105e93ba. PROGRESS anterior c6511e1cab09d6f1e9fe235f9371b0e70d1fe7d8; HEAD manager após #580; manual Manager mudou no ciclo concorrente (blob 1381d8a58fb218979bf661b99b65794fe109f341), consulta parcial relevante, não reivindicar leitura semântica integral do manual de 98 KB. Versão fonte Sinapses 1.4.0 teve readback de blob 143d7a6762f5012f513edab547a582a8c7a7971f. Esta leitura não valida dados vivos.
## Evolução acumulada
Implementação 6→7 (+1), testes 6→7 (+1), integração main 6→7 (+1), implantação ativa comprovada 4→4 (+0). Normativo G01=1; experimentos legados=9 fora do comparativo. Homologação 1/18 histórico =5,56%, delta 0 pontos percentuais. Meta de um requisito integral/ciclo ainda não atingida. M05 não duplicado como M07, reteste não duplicado.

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

Próximo: obter diagnóstico do 503 por canal autorizado, confirmar seleção 1.4.0, integrar SchemaV1/Store no Manager, continuar acervo e ACL. Não desativar automação.
