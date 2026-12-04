# Arquitetura — diagnóstico preliminar

> **Vigência:** [Revisão 002 — transição normativa](REVISAO_002.md) e PDC-001 prevalecem sobre disposições anteriores conflitantes. Registros históricos não autorizam implantação paralela, novo login ou credenciais fora do cofre Manager.
Fase 01, 02/12/2026, #2. Não é uma decisão de stack.
Base existente: PHP/JSON para portas, catálogo e API de projeção; JavaScript para universo; Python para validação; CI GitHub. README declara PHP 8.2+, Node 22+, Python 3.11+, sem Docker/SSH; requisitos declarados, não confirmação do ambiente real. docs/INTEGRATION.md mantém produção central.
Arquitetura alvo: módulos independentes de nós, sinapses, recursos, bibliografia, investigações, classificação, pesquisa, visualização, revisão, IA e gestão editorial. API com controle de visibilidade e permissões; camada de persistência com IDs estáveis e integridade; armazenamento de binários separado dos metadados; histórico e exportação. Separar grafo lógico de posição 3D e carregar subgrafos sob demanda.
Opções a avaliar: SQL com tabelas de nós/arestas e consultas de caminho, Neo4j, RDF/Jena; visualização existente versus 3D Force Graph/Three.js; busca textual/vetorial; interoperabilidade Zotero/RIS/BibTeX/CSL-JSON; GraphRAG. Comparar licenças, custo, portabilidade, segurança, limites do host, backups e desempenho medido. Não selecionar nem implantar antes de avaliar.
Riscos: JSON como persistência concorrente de grande escala; dependência do catálogo de estudos; visibilidade pública de respostas das portas; ausência de inventário vivo. Não migrar nem expor dados.

## Decisão para desenvolvimento (D-014)
MariaDB 10.11 e PHP/PDO com SQL portável, schemas independentes e testes GitHub-hosted. Pilotos de grafo e recuperação T17 aprovados; manter compatibilidade MySQL 8, migrações versionadas e exportação canônica. Separar implementação/homologação da futura integração real. T18 deverá estabelecer persistência versionada; não assumir banco efêmero como armazenamento durável. Ver HOMOLOGACAO_MARIADB.md.
