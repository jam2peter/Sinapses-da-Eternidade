# Matriz tecnológica — F01
02/12/2026. Protocolo 001. Issues #1/#2. Comparação qualitativa baseada na documentação oficial e restrições conhecidas; nenhuma medição de desempenho nem cotação comercial. Custos operacionais relativos, sem assumir gratuidade da hospedagem.
| Opção | Capacidade e integridade | Operação/custo incremental | Portabilidade | Avaliação |
|---|---|---|---|---|
| JSON existente | Snapshot e histórico de portas; integridade/consultas complexas na aplicação | Baixo inicial; concorrência e consultas crescem em complexidade | Alta para exportação | Preservar como formato de importação e referência |
| MySQL/MariaDB + InnoDB | Nós e arestas com FK, transações, índices, caminhos por CTE recursiva se versão suportar | Menor potencial de mudança, PDO já usado; quotas/grants e backup pendentes | SQL e exportação JSON-LD; diferenças de dialeto exigem testes | Candidato preferencial ao piloto, condicionado ao host |
| Neo4j Community | Grafo de propriedades e Cypher; exploração de caminhos natural | Serviço Java e memória próprios; GPLv3, avaliar limitações de edição e operação/backup | Exportação por adaptador | Alternativa se testes SQL não atenderem ou host dedicado disponível |
| Apache Jena/Fuseki/TDB2 | RDF, SPARQL e armazenamento transacional; ontologias e interoperabilidade | Serviço Java adicional, Apache-2.0; administração e proteção do endpoint | Alta para RDF | Avaliar como projeção semântica, não requisito inicial |
## Componentes complementares
- Visualização: comparar modelo JS existente com 3D Force Graph (MIT, Three.js/WebGL) e Cytoscape.js (MIT, 2D/algoritmos). Separar layout do banco, paginar vizinhança, oferecer tabela acessível, evitar enviar grafo integral ou dados privados ao cliente.
- Bibliografia: metadados próprios e importação/exportação RIS, BibTeX, CSL-JSON compatível com Zotero. Estilos CSL/ABNT e licenças dos estilos a verificar; não exigir sincronização externa nem enviar acervo sem autorização.
- Semântica: JSON-LD 1.1 para exportação com IDs e contexto versionado; avaliar RDF/OWL/SPARQL na fase 02. Preservar identidade e proveniência de cada sinapse, não reduzir tudo a triplas sem identificação.
- Pesquisa: texto e filtros primeiro; testar acentos, hebraico e ranking. Vetores como índice derivado e reconstruível: MariaDB oferece recurso em versões recentes, mas versão e suporte reais precisam ser confirmados. Alternativa serviço vetorial separado somente se necessário.
- IA: GraphRAG como pipeline de extração e recuperação, não fonte de verdade. Executar piloto com documentos sintéticos/autorizados, limitar custo de indexação e registrar modelo/versão/fontes; sugestões em fila de revisão, sem publicação automática. Confirmar licença da versão e fornecedor/modelo antes de adoção.
- CI: GitHub Actions existente; confirmar execução e permissões; dependências fixadas, sem secrets em repositório.
## Hipótese de arquitetura (não aprovação definitiva)
PHP/PDO + SQL transacional em banco/esquema exclusivo como candidato inicial. Interface JS/3D desacoplada por API. Armazenamento de arquivos privado separado dos metadados e hash SHA-256, sem duplicação lógica; acesso autorizado e limites de upload. Busca e IA desacopladas, exportação estruturada. Nenhum serviço externo pago contratado.
## Plano de comparação empírica
Em ambiente descartável com dados sintéticos: 1k/10k/100k nós, 5 arestas por nó, testar consultas 1–3 saltos com ciclos, filtros de visibilidade antes de expansão, inserção/revisão concorrente, exportação/restore, tamanhos de arquivos e subgrafo 3D 100/500/1000 nós. Medir p50/p95, RAM, CPU, bytes, integridade e frame rate no celular. Metas propostas para piloto: p95 <= 500 ms para vizinhança limitada de 100 nós no servidor, zero vazamento de visibilidade, zero relação órfã, exportação/importação com IDs e hashes preservados. Ajustar metas depois de medir ambiente real. Não extrapolar milhões de nós sem carga representativa. Confirmar versão SQL e comparar alternativas quando limites forem atingidos.
## Fontes oficiais consultadas em 02/12/2026
- MariaDB InnoDB: https://mariadb.com/docs/platform/mariadb-faqs/storage-engines/innodb-storage-engine
- CTE recursiva: https://mariadb.com/docs/server/reference/sql-statements/data-manipulation/selecting-data/common-table-expressions/recursive-common-table-expressions-overview
- Licença MariaDB: https://mariadb.org/about/
- Vetores: https://mariadb.com/docs/server/reference/sql-structure/vectors/vector-overview
- Neo4j edições: https://neo4j.com/docs/operations-manual/current/introduction/
- Neo4j requisitos: https://neo4j.com/docs/operations-manual/current/installation/requirements/
- Jena: https://jena.apache.org/documentation/fuseki2/ e https://jena.apache.org/documentation/tdb2/index.html ; licença https://github.com/apache/jena/blob/main/LICENSE
- 3D Force Graph: https://github.com/vasturiano/3d-force-graph
- Cytoscape.js: https://js.cytoscape.org/
- Zotero formatos: https://www.zotero.org/support/dev/data_formats
- JSON-LD: https://www.w3.org/TR/json-ld11/
- GraphRAG: https://microsoft.github.io/graphrag/index/methods/ e https://microsoft.github.io/graphrag/index/overview/
