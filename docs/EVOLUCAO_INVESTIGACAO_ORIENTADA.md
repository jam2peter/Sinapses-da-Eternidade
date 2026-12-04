# Sinapses — finalidade do produto e investigação orientada à pergunta

**Data:** 04/12/2026 (BRT). **Normas:** Revisão 002, PDC-001 e mestre 001, sem nova alteração normativa. **Tarefa:** [#26](https://github.com/jam2peter/Sinapses-da-Eternidade/issues/26). **Candidato de código:** [Manager #595](https://github.com/jam2peter/JamPeter-Web-Infrastructure/pull/595).

## Perguntas de produto e respostas de trabalho

Estas respostas são interpretações da documentação aprovada, para validação contínua com o proprietário; não alteram ontologia ou doutrina.

| Pergunta | Resposta verificável no escopo da missão |
|---|---|
| Por que o software existe? | Para descobrir, investigar, documentar e revisar conexões entre conhecimentos, sem perder fontes ou histórico. |
| Que problema resolve? | Informações desconectadas não tornam visíveis as relações e não deixam reconstruir a formação de conclusões. |
| Por que a Torá? | É o fundamento metafísico declarado do projeto, não um substituto automático de demonstração científica. |
| Por que Eternidade e EST-000? | Núcleo inicial que organiza explorações sem restringir a expansão do grafo ou gerar ligações fictícias. |
| Qual a menor unidade verificável? | Informação/nó com identidade própria; uma relação/sinapse possui classificação e justificativa distintas. |
| Qual a tarefa essencial do investigador? | Perguntar → localizar fontes → examinar conceitos/relações → distinguir evidência/hipótese → confrontar alternativas → registrar conclusão provisória ou lacuna. |
| O que a visualização 3D representa? | Uma projeção interativa do grafo documentado, não validação epistemológica nem a própria razão de ser do produto. |
| O que a IA pode fazer? | Propor conexões e sínteses rastreáveis, sujeitas a crítica e revisão humana, sem homologação automática. |
| Como diferenciar o Sinapses de uma biblioteca? | As perguntas originam investigações ligadas a fontes e relações, cujo estado e justificativas evoluem com histórico. |
| Como avaliar sucesso? | Capacidade de recuperar uma pergunta, sua origem, evidência, lacunas e revisão, mantendo a distinção entre interpretação e fato. |

## Definição operacional de produto

**Sinapses da Eternidade** é um ambiente de investigação e construção contínua do conhecimento que transforma perguntas em caminhos de pesquisa, conecta fontes, evidências e hipóteses, preserva sua proveniência e permite revisar conclusões sem apagar sua história.

## Primeiro incremento executável — R10/R07 (parcial)

Amostra do módulo Manager: cinco estudos/artigos, dezesseis portas e nove relações, preservando EST-000. Não corresponde ao acervo completo.

- Abrir um dossiê por ID de porta, dentro de Investigações ou pelos resultados da pesquisa interna.
- Mostrar pergunta, estado, tipo epistemológico declarado, premissa, estudo de origem, revisão, fontes catalogadas naquele estudo e relações explícitas com classificação.
- Identificar ausência de conclusão validada quando a resposta está vazia. Se houver resposta registrada, exibir a ressalva de que não há homologação automática.
- Impedir estudos excluídos EST-022/023 (e EST-009 consolidado), portas descartadas, conexões a destinos invisíveis, identificadores desconhecidos/duplicados e conteúdo HTML ativo.
- Não inferir que uma referência bibliográfica do estudo prova automaticamente a hipótese da porta.
- Não alterar dados, tabelas Wiki, credenciais, login, permissões, aprovação editorial ou navegação externa do Manager.

**Limites:** leitura sobre a amostra embutida; não existe ainda CRUD/persistência das janelas, anexação de evidências por hipótese, refutação durável, ACL granular ou readback de nova versão ativa. R07 e R10 permanecem parciais. Outros R01–R18 não são afetados.

## Protocolo de validação

1. Lint PHP do módulo e do bundle; build do Manager e verificação do catálogo sinapses, página única, auto_replace=1, versão superior.
2. Teste de unidade com porta real EST-000-P001 e fonte inexistente, afirmando que nenhuma fonte é inventada.
3. Teste de dados sintéticos com fonte/questão/resposta maliciosas; verificar escape, rejeição de IDs desconhecidos, duplicatas, conteúdo descartado e conexões a estudos excluídos.
4. Testes funcionais de renderização da rota interna, regressões da busca, galeria e Manager.
5. CI do SHA exato no PR; somente então integração controlada em main.
6. Release OIDC oficial e readback de versão/hash do Manager. A seleção ativa do módulo requer evidência própria de modules.sync ou interface administrativa autenticada. HTTP 503 não equivale a sucesso.
7. Registrar os resultados e marcos distintos no ledger. **Sem homologação integral de R10/R07 até critérios completos do protocolo**.

## Ordem de evolução posterior

Persistência definitiva e CRUD de investigações no VersionedStore conectado pelo cofre Manager, evidências favoráveis/contrárias por porta, estado de conclusão revisável, ACL/auditoria, comparação de hipóteses e exploração de caminhos; IA opcional e rastreável apenas após base de proveniência consolidada. Não criar um segundo aplicativo.

**Referências técnicas:** [PROTOCOLO_MESTRE](PROTOCOLO_MESTRE.md), [REVISAO_002](REVISAO_002.md), [ONTOLOGIA](ONTOLOGIA.md), [REQUISITOS](REQUISITOS.md), [PROGRESS](../PROGRESS.md).
