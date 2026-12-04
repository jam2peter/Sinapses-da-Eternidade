# Evolução acumulada — Sinapses da Eternidade
**Data de referência:** 04/12/2026 (BRT). **Revisão normativa:** 002 / PDC-001. **Método:** acompanhar marcos únicos com evidência, sem somar rebase, correção, reteste ou checkpoint como nova funcionalidade. Implantação = release autenticada e seleção/hash do módulo comprovados; não equivale a uso humano real, conexão SQL específica ou aceite integral.

## Indicadores comparáveis — Revisão 002
| Indicador | Até o ciclo anterior | Variação neste ciclo | Acumulado |
|---|---:|---:|---:|
| Marcos funcionais distintos implementados | 4 | +1 | 5 |
| Marcos funcionais com testes aprovados | 4 | +1 | 5 |
| Marcos funcionais integrados em main | 1 | +4 | 5 |
| Marcos funcionais com código implantado/ativo | 1 | +3 | 4 |
| Marco normativo documentado/integrado (separado) | 1 | 0 | 1 |
| Requisitos integrais aceitos (indicador histórico) | 1/18 | 0 | 1/18 |
| Homologação integral | 5,56% | 0 p.p. | 5,56% |

Escopo do denominador de marcos: somente entregas distintas da Revisão 002 listadas abaixo; não é estimativa do percentual de implementação do projeto. O R18 é aceite histórico preservado, ainda não representa auditoria final. Não contar testes de mídia como uma segunda entrega de acervo.

| Marco | Estado acumulado | Evidência |
|---|---|---|
| M01 — interface e entrada única 3D/2D, amostra com 5 estudos e lifecycle | Produção 1.2.0, preservado em 1.3.0 | Web #569/#570, run 47249420755; novo run 47257492156 |
| M02 — pesquisa textual PT/HE em acervo, referências, portas e relações | Produção 1.3.0 | Web #574; runs 47253300737, 47257492156 |
| M03 — caminhos classificados e metadados de figuras | Produção 1.3.0 | Web #574; runs 47255220156, 47257492156 |
| M04 — diagnóstico Wiki pelo cofre, POST/CSRF e grants conservadores | Código ativo 1.3.0, testes específicos sintéticos; consulta real pendente | Web #575 incorporado em #574, runs 47255554610, 47257492156 |
| M05 — staging de textos completos e mídias verificáveis | main, CI e regressão; ainda fora do runtime Manager | Sinapses #23/#24, runs 47257108096, 47257664745, 47257724926 |
| G01 — transição normativa Rev002 | main, CI e regressão | Sinapses #22, 2f8aea7ca9ddc6cb7a52250216155fcb89715127 |

## Histórico anterior à Revisão 002
Não somar protótipos legados como funcionalidades da versão atual. Inventário E00–E13 e VALIDATION.md preservados. Nove marcos experimentais de código/validação integrados e testados na arquitetura anterior: T02 piloto SQL (#9), T04 contrato (#8), T14 ECC (#6), T16 backup/restore (#11), T17 MariaDB (#13), T18 persistência versionada (#15), T19 admin (#17), T07a interface (#19) e T07b editor (#21). T03 diagnóstico host-side candidato, QA histórica; não homologado nem integrado na arquitetura atual. T06 diretório Drive é infraestrutura histórica, não função do módulo. E00–E02 documentação e E05 governança não entram nos marcos funcionais. Autenticação paralela anterior não será reutilizada. As evidências históricas não são prova de implantação funcional no Manager.

## Matriz de requisitos (estado anterior → incremento → estado acumulado)
| ID | Estado até ciclo anterior | Incremento atual | Estado acumulado e lacuna |
|---|---|---|---|
| R01 | Entrada única e amostra ativa; preflight candidato | Preflight ativo; staging em main | Parcial; isolamento, acervo/mídias e instalação limpa |
| R02 | CRUD preliminar histórico, catálogo atual leitura | Sem novo CRUD | Parcial; tipos/CRUD no Manager |
| R03 | Revisões e restore em CI histórico | Sem mudança | Parcial; histórico/edição em massa/dedup/concorrência real |
| R04 | Biblioteca visual e metadados candidatos | Staging, hashes, deduplicação de mídia testada | Parcial; 18 figuras ausentes, upload e vínculos N:N |
| R05 | Referências e busca candidata | Busca de referências publicada | Parcial; import/export RIS, BibTeX, CSL-JSON, citações |
| R06 | Relações/CRUD preliminar, caminhos candidatos | Caminhos ativos | Parcial; CRUD independente e integridade de fontes |
| R07 | Classificação preliminar e hipóteses distintas | Caminhos classificados ativos | Parcial; aprovação/refutação e persistência integral |
| R08 | Grafo 3D/2D ativo, caminhos candidatos | Caminhos publicados | Parcial; histórico, filtros completos, proveniência e carga |
| R09 | IA opcional não conectada | Sem implementação nova | Pendente; ingestão/GraphRAG/agentes rastreáveis |
| R10 | Portas leitura, busca candidata | Busca publicada | Parcial; CRUD, evidências, hipóteses e conclusões |
| R11 | Texto, referências, caminhos e figuras em candidato aprovado | Código publicado e selecionado | Parcial; semântica, similaridade, arquivos, fonte por aresta |
| R12 | Estudos/TTS leitura, editorial não completo | Staging preserva revisões | Parcial; vínculos versionados, aprovação e impacto |
| R13 | Sete áreas responsivas, entrada única ativa | Regressão e atualização verificadas | Parcial; PWA, mobile real e todos módulos necessários |
| R14 | Matriz e pilotos SQL históricos | Sem decisão final nova | Parcial documental/experimental; host, stack definitiva e escala |
| R15 | Login Manager, preflight sintético | Preflight ativo e CSRF testado | Parcial; ACL granular, auditoria durável, validação de uploads |
| R16 | Backup/restore e storage em CI, preflight candidato | Staging íntegro e preflight ativo | Parcial; migração real autorizada, recuperação completa |
| R17 | CI/releases e gates existentes | CI, integração, OIDC, hash e seleção confirmados | Parcial; homologação integral/instalação limpa e gates editoriais finais |
| R18 | 1/18 histórico, norma Rev002 integrada | Checkpoint e ledger acumulado | Aceite histórico; auditoria final pendente |

## Acervo recuperável (snapshot histórico)
CI 47257664745/job 144788960573 executou staging integral em diretório privado descartável: 23 estudos (5 amostra confirmada, 16 aguardam reconciliação de estado vivo, 2 excluídos históricos EST-022/023), 18 figuras referenciadas ausentes, 0 figuras reais verificadas. Fixture separada prova deduplicação de duas referências ao mesmo binário, modo 0700 e rejeição de adulteração; não prova existência das mídias reais. EST-009 não consta no catálogo recuperado. Não publicar automaticamente os 16 e não reintroduzir os excluídos. Staging não é importação em produção.

## Próxima ação executável
Validar preflight Wiki em ambiente real por rota autorizada, sem alterar Wiki; construir migrações versionadas prefixadas sinapses_ com teste MariaDB/MySQL efêmero; recuperar 18 mídias e estado vivo de 16 estudos por fontes autorizadas; prosseguir CRUD Manager, ACL, busca semântica e bibliografia em frentes independentes.
