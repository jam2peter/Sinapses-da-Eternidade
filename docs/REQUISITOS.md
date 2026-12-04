# Inventário de requisitos e análise inicial de lacunas

> **Vigência:** [Revisão 002 — transição normativa](REVISAO_002.md) e PDC-001 prevalecem sobre disposições anteriores conflitantes. Registros históricos não autorizam implantação paralela, novo login ou credenciais fora do cofre Manager.

Data: 02/12/2026. Fase 01. Issue #2. Fonte normativa: [protocolo mestre revisão 001](PROTOCOLO_MESTRE.md), commit e4fe9880399038830889babe7d80efc4697f623b. Base técnica: snapshot inicial 51b447f41d850ed583f23671eda942e9ec6a13f3. Auditoria estática seletiva, não teste funcional. "Parcial" indica evidência no código, não homologação; "não verificado" não implica inexistência. Prioridade P0 = integridade e fundação; P1 = produto operacional; P2 = evolução. Priorização proposta, sem reduzir o escopo normativo.

| ID | Requisito | Seção | Prioridade | Estado inicial | Critério de aceite |
|---|---|---|---|---|---|
| R01 | Projeto independente, esquema de dados, arquivos, Drive e interface | 1–3 | P0 | Repo privado confirmado; demais pendentes de verificação | Isolamento comprovado e recuperação documentada |
| R02 | Nós de conhecimento com IDs, metadados, conteúdo, tipos extensíveis, tags e traduções | 4–6 | P1 | Catálogo de estudos, parcial | CRUD de nó de tipo configurável; ID estável |
| R03 | Histórico, edição em massa, deduplicação, visibilidade, revisão | 6,19 | P0/P1 | Portas têm histórico JSON e controle otimista de versão | Restaurar versões e auditar alterações; testar concorrência |
| R04 | Biblioteca de arquivos, imagens, links, áudio, vídeo, documentos, modelos | 7 | P1 | Não verificado | Upload e URL, metadados, integridade, licença e vínculo N:N sem duplicar conteúdo |
| R05 | Bibliografia com DOI, ISBN, autoria, páginas, trechos, ABNT, RIS, BibTeX e CSL-JSON | 8 | P1 | Não verificado | Importar/exportar registro e citar nó e sinapse |
| R06 | Sinapse identificável, tipada, direção, justificativa, fontes, evidência e validade | 9 | P1 | Relações de estudos projetadas; não se constatou ID próprio no retorno das relações | CRUD de sinapse independente; validar referências e direcionalidade |
| R07 | Classificação epistemológica e aprovação distintas, refutação preservada | 10 | P0 | Quatro classes nas portas; duas classes nas relações projetadas | Classificar fatos, hipóteses, analogias, evidências, etc.; preservar refutações |
| R08 | Universo 3D, seleção, filtros, caminhos, histórico e visões alternativas | 11 | P1 | Modelo 3D e teste JS encontrados; execução não verificada | Navegar e filtrar subgrafo, mostrar proveniência; alternativa 2D/tabela |
| R09 | IA, agentes, GraphRAG, ingestão e sugestões rastreáveis | 12–13 | P1/P2 | Não verificado | Sugestão com fonte, modelo, data e revisão humana; sem autoaprovação |
| R10 | Janelas de investigação, perguntas derivadas, evidências pró/contra | 14 | P1 | Portas de investigação editáveis em PHP; 34 registros no seed | Abrir janela vinculada a nós; registrar fontes, hipóteses e conclusão |
| R11 | Busca textual, hebraico, semântica, arquivos, similaridade e caminhos | 15 | P1 | Não verificado | Consultas reproduzíveis com caminho, fonte e classificação |
| R12 | Publicações rastreáveis e impacto de revisão, aprovação explícita | 16 | P1 | Catálogo e regras editoriais existentes | Vínculo a versões de nós; identificar impacto sem alterar aprovado |
| R13 | Administração responsiva, PWA e módulos do protocolo | 17 | P1 | Administração de portas e API PHP encontradas; PWA não verificada | Testes mobile, permissões e módulos necessários |
| R14 | Arquitetura comparada, licenças, custo, desempenho e portabilidade | 18 | P0 | PHP/JS/Python do snapshot; escolha definitiva pendente | Matriz de opções e decisão fundamentada após avaliar host |
| R15 | Autenticação, autorização, privacidade, validação de arquivos e auditoria | 19 | P0 | Guardas de autorização e CSRF referenciados no admin; auditoria chamada | Testar acesso negado, arquivos maliciosos, segredos, separação público/privado |
| R16 | Integridade, exportação, backup, restauração e migração versionada | 19 | P0 | Escrita atômica e histórico de portas; dados vivos não migrados | Exportar e restaurar ambiente de teste; provar integridade |
| R17 | CI, testes, critérios de aceite e aprovação antes de deploy | 20–23 | P0 | Workflow CI e testes encontrados; execução não verificada | CI PASS, homologação, autorização e evidência de release/HTTPS |
| R18 | Gestão permanente: decisões, problemas, aprovações, versões e continuidade | 21–22 | P0 | Documentação em restauração e issues #1/#2 | Registros versionados, link por ciclo e próximos passos |

## Evidências do snapshot

- deployments/estudos-organizacao/synapses-seed.json: 34 chaves de portas de investigação, não equivalentes a 34 nós nem ao estado vivo.
- deployments/estudos/catalog.json: arrays com 2 artigos internos e 20 externos; não inferir quantidade de estudos únicos/ativos sem validar o catálogo.
- synapses.php: leitura de synapses.json ou seed, estados de portas, validação de destino, tags, gravação atômica, histórico e versão; projeção de estudos ativos, portas e relações.
- synapses-admin.php: formulário de portas, chamada de autorização/CSRF e auditoria; alerta de que resposta pode ser pública. Verificar tratamento de rascunhos e visibilidade antes de importar investigações privadas.
- synapses-api.php: resposta JSON pública projetada; tratamento de erro 503; exige testes de visibilidade e leitura HTTPS.
- tests/estudos/universe.test.mjs: teste de nós ativos, arestas e projeção; .github/workflows/ci.yml: lint PHP/JS, integridade e unittest. Não foi executado nesta sessão.
- scripts/check_snapshot.py: valida JSON, hashes de artigos externos e 34 portas no seed; teste de integridade declarado, execução pendente.
- docs/INTEGRATION.md: autoridade de produção ainda central; transição por PR e homologação; sem copiar segredos.

## Próximo ciclo

1. Validar CI e inventariar estado vivo apenas por leitura autorizada (#1).
2. Confirmar recursos do host, versão de PHP/DB, limites de upload, armazenamento, execução de jobs, HTTPS, backup e acesso autorizado.
3. Comparar SQL relacional com modelo de grafo, banco nativo e RDF; motores de busca, visualização e bibliografia; medir com amostra representativa e cenários de carga definidos, não prometer escala sem teste.
4. Definir contrato de dados e arquitetura depois de evidências. Não alterar produção nem migrar dados antes de aprovação e validação.
