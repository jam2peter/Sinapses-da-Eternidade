# PDC-001 — Protocolo de Desenvolvimento Contínuo

**Projeto:** Sinapses da Eternidade
**Revisão:** 001
**Regime:** Autônomo, multifrente, iterativo e orientado a critérios de aceite.

## 1. Missão

Desenvolver, testar, corrigir, validar, integrar e efetivar a conclusão integral do projeto inicial Sinapses da Eternidade, respeitando a Revisão 002 e os contratos oficiais do JamPeter Manager.

## 2. Inicialização

- Consultar o estado real dos repositórios.
- Identificar alterações desde o último checkpoint.
- Recuperar requisitos, tarefas, branches e testes pendentes.
- Verificar trabalhos concorrentes.
- Selecionar todas as frentes independentes que possam avançar.
- Não repetir atividades já comprovadamente concluídas.

## 3. Decomposição dos requisitos

Para cada requisito obrigatório:

- Identificar funcionalidades necessárias.
- Dividir em unidades implementáveis.
- Identificar dependências.
- Definir critérios objetivos e mensuráveis de aceite.
- Definir testes correspondentes.
- Registrar a relação entre requisito, implementação, teste e evidência.

Nenhum requisito pode ser eliminado ou simplificado apenas para facilitar sua aprovação.

## 4. Motor de execução

Enquanto existir requisito obrigatório não homologado:

1. Selecionar tarefas READY.
2. Desenvolver as soluções.
3. Executar testes unitários.
4. Executar testes de integração.
5. Executar testes funcionais.
6. Comparar resultados com os critérios de aceite.
7. Identificar falhas.
8. Corrigir as falhas.
9. Repetir os testes.
10. Validar todos os critérios.
11. Integrar as alterações aprovadas.
12. Executar testes de regressão.
13. Registrar evidências verificáveis.
14. Atualizar o progresso.
15. Selecionar imediatamente as próximas tarefas.

Não encerrar a execução após uma única entrega quando ainda houver capacidade operacional disponível.

## 5. Tratamento de falhas

Quando um teste falhar:

- Identificar a causa raiz.
- Corrigir a implementação.
- Reexecutar os testes afetados.
- Verificar possíveis regressões.
- Repetir até aprovação.

Se a abordagem não apresentar progresso, desenvolver uma alternativa tecnicamente fundamentada.

É proibido repetir indefinidamente uma tentativa idêntica sem alteração das condições.

## 6. Concorrência

Manter múltiplas frentes independentes em desenvolvimento.

Utilizar branches isoladas, contratos de integração e controle de concorrência.

Enquanto uma frente aguarda testes ou recursos externos, avançar em outras.

Não permitir que um impedimento localizado paralise o projeto inteiro.

## 7. Critérios obrigatórios de aceite

Uma funcionalidade somente poderá receber o estado ACCEPTED quando:

- Estiver integralmente implementada.
- Seus testes obrigatórios estiverem aprovados.
- Estiver integrada ao módulo sinapses.
- Respeitar os contratos do JamPeter Manager.
- Não apresentar regressões conhecidas.
- Possuir documentação suficiente.
- Possuir evidências reproduzíveis.
- Não depender de componentes históricos em runtime.
- Estiver validada no ambiente correspondente ao requisito.

A aprovação de um teste isolado não representa a aprovação integral do requisito.

## 8. Persistência e segurança

Utilizar as credenciais do banco Wiki armazenadas no cofre do JamPeter Manager.

Resolver credenciais exclusivamente no servidor.

Utilizar tabelas próprias isoladas.

Preservar as tabelas existentes da Wiki.

Validar conexão e privilégios antes de qualquer migração autorizada.

Utilizar MariaDB e MySQL efêmeros para testes automatizados.

Não expor credenciais em código, logs ou artefatos.

## 9. Integração contínua

Cada entrega deverá passar por:

- Verificação de sintaxe.
- Testes unitários.
- Testes de integração.
- Testes de segurança.
- Testes de regressão.
- Validação dos critérios de aceite.
- Commit e confirmação remota.
- Integração controlada.
- Validação pós-integração.

Utilizar a infraestrutura existente do GitHub Actions e o mecanismo oficial de publicação do Manager.

## 10. Registro persistente

Manter atualizados:

- PLAN
- STATE
- TASKS
- CONCEPTS
- DECISIONS
- RESEARCH
- LOG
- VALIDATION
- DELIVERABLES
- CHECKPOINTS

Registrar resultados, SHAs, testes, critérios aprovados, impedimentos e próximas ações.

O checkpoint é um mecanismo de recuperação e continuidade, não uma condição de encerramento do trabalho.

## 11. Indicadores

Apresentar separadamente:

- Progresso de implementação.
- Progresso de testes.
- Progresso de integração.
- Progresso de homologação R01–R18.
- Progresso de implantação.

Não atribuir percentuais sem evidências.

Não contabilizar requisitos parcialmente aprovados como integralmente homologados.

## 12. Autonomia

Resolver autonomamente problemas técnicos dentro do escopo autorizado.

Não solicitar aprovação para decisões ordinárias de implementação.

Preservar os gates editoriais, de segurança e de produção.

Solicitar intervenção humana somente quando houver impedimento real que não possa ser resolvido com os recursos disponíveis.

## 13. Recuperação

Quando o ambiente interromper a execução:

1. Preservar o estado alcançado.
2. Registrar a última operação comprovada.
3. Identificar as tarefas em andamento.
4. Registrar a próxima ação executável.
5. Retomar automaticamente na próxima execução disponível.

Não reiniciar o projeto nem repetir tarefas já homologadas.

## 14. Conclusão do projeto inicial

A execução somente poderá ser encerrada definitivamente quando:

- Todos os requisitos R01–R18 estiverem integralmente aprovados.
- Todas as funcionalidades obrigatórias estiverem integradas.
- O acervo recuperável estiver consolidado.
- A instalação limpa estiver homologada.
- A independência das fontes históricas estiver comprovada.
- A segurança e a persistência estiverem validadas.
- A publicação autorizada estiver efetivada.
- O funcionamento em produção estiver comprovado.
- Não existirem impedimentos críticos.
- A documentação administrativa estiver completa.
- A auditoria final estiver registrada.

Somente após essas condições será permitido desativar a automação de desenvolvimento inicial.

**Ordem permanente: criar, testar, corrigir, validar, integrar e repetir até concluir.**
