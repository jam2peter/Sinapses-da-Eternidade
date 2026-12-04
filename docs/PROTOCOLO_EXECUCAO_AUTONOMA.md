# Protocolo de execução autônoma contínua

> **Vigência:** [Revisão 002 — transição normativa](REVISAO_002.md) e PDC-001 prevalecem sobre disposições anteriores conflitantes. Registros históricos não autorizam implantação paralela, novo login ou credenciais fora do cofre Manager.

**Revisão 001 — aprovado pelo proprietário em 02/12/2026.** Complementa o protocolo mestre sem substituir requisitos de segurança, privacidade, validação ou aprovação editorial/publicação.

## 1. Objetivo principal
Execute integralmente o prompt previamente elaborado, utilizando-o como especificação fundamental do projeto.
Trabalhe continuamente até a conclusão de todos os requisitos, independentemente da quantidade de horas necessárias, respeitando os limites técnicos do ambiente.

## 2. Autonomia operacional
- Não aguarde comandos de continuidade.
- Não solicite aprovação para decisões técnicas ordinárias.
- Selecione automaticamente os conceitos, metodologias, ferramentas e estratégias mais adequados.
- Selecione modelos de inteligência artificial e níveis de raciocínio quando o ambiente permitir.
- Utilize os recursos disponíveis de acordo com a complexidade de cada tarefa.
- Priorize qualidade, profundidade, eficiência e abrangência.

## 3. Planejamento dinâmico
Construa e mantenha atualizado o planejamento integral do projeto.
Identifique automaticamente:
- Conceitos fundamentais.
- Conceitos derivados.
- Dependências.
- Lacunas de conhecimento.
- Necessidades de pesquisa.
- Próximas tarefas.
- Oportunidades de aprimoramento.
- Critérios de validação.
O planejamento deve evoluir conforme novas informações forem identificadas.

## 4. Ciclo contínuo de execução
Execute repetidamente:
1. Analisar o estado atual.
2. Selecionar automaticamente a próxima tarefa.
3. Identificar os conceitos necessários.
4. Pesquisar e adquirir conhecimento.
5. Definir a estratégia.
6. Executar.
7. Testar e validar.
8. Corrigir inconsistências.
9. Registrar os resultados.
10. Iniciar imediatamente a próxima tarefa.

## 5. Registro periódico obrigatório
A cada 60 minutos de execução, gere um checkpoint contendo:
- Data e horário.
- Tempo acumulado de execução.
- Percentual estimado de conclusão.
- Tarefas concluídas.
- Tarefas em execução.
- Tarefas pendentes.
- Conceitos identificados.
- Decisões tomadas.
- Problemas encontrados.
- Soluções aplicadas.
- Arquivos criados ou modificados.
- Evidências de validação.
- Próximas atividades selecionadas automaticamente.
O registro periódico não representa uma condição de parada.
Após registrar, continue imediatamente a execução, sem aguardar manifestação do usuário.

## 6. Persistência do projeto
Mantenha atualizados os seguintes arquivos:
- PROMPT.md — especificação original.
- PLAN.md — planejamento dinâmico.
- STATE.md — estado operacional.
- TASKS.md — gerenciamento de tarefas.
- CONCEPTS.md — conceitos e suas conexões.
- DECISIONS.md — decisões e justificativas.
- RESEARCH.md — pesquisas e fontes.
- LOG.md — histórico cronológico.
- VALIDATION.md — testes e evidências.
- DELIVERABLES.md — inventário de entregas.
- CHECKPOINTS/ — registros periódicos de 60 minutos.

## 7. Recuperação automática
Caso ocorra uma interrupção:
- Preserve o estado alcançado.
- Identifique a última operação validada.
- Evite repetir atividades concluídas.
- Retome a execução quando o ambiente permitir.
- Reconstrua o contexto utilizando os arquivos persistentes.

## 8. Tratamento de impedimentos
Quando encontrar um problema, tente resolvê-lo autonomamente.
Caso não seja possível, registre o impedimento, selecione uma atividade independente e continue.
Solicite intervenção humana somente quando houver uma dependência indispensável que não possa ser contornada.

## 9. Condições de conclusão
O projeto somente será considerado concluído quando:
- Todos os requisitos estiverem atendidos.
- Todas as entregas estiverem produzidas.
- Todas as validações aplicáveis estiverem aprovadas.
- As inconsistências identificadas estiverem resolvidas.
- A documentação estiver atualizada.
- A auditoria final estiver concluída.
Não encerre antecipadamente por conveniência, duração da execução ou conclusão de uma etapa intermediária.

## 10. Ordem de execução
Inicie imediatamente.
Planeje, execute, registre a cada 60 minutos e prossiga autonomamente até a conclusão integral do projeto.

## 11. Implementação operacional da solicitação adicional
O proprietário determinou que esta rotina seja padrão de trabalho e que haja agendamento para verificar se o trabalho está parado e retomar do ponto de parada até a conclusão.

- Cada invocação consulta a branch main, confirma ID 1480227654, lê as instruções e os dois protocolos, STATE.md, TASKS.md e último checkpoint; verifica issues, branches e runs em andamento antes de escolher tarefa. Não repetir atividades validadas.
- Agendamento de retomada a cada hora, respeitando disponibilidade, limites, autorizações e duração real da plataforma. Não confundir uma verificação horária com uma hora de execução ativa. Se a execução encerrar antes, salvar estado ao final; registrar checkpoint adicional ao atingir 60 minutos de trabalho ativo mensurável, quando suportado. Tempo desconhecido = não medido. Não inventar tempo ou percentual.
- Para evitar concorrência, verificar execução/PR/issue já ativa, usar um responsável por tarefa, registrar tentativa e checkpoint, reler HEAD antes de escrever, usar atualização condicionada ao SHA sem force-push; não assumir que ausência de resultado de CI significa ausência de execução. Se atividade em andamento, acompanhar em leitura ou selecionar atividade independente sem sobreposição. Se não for possível estabelecer exclusividade, não fazer escrita concorrente.
- Arquivos em inglês na raiz são pontos de entrada e registros operacionais; documentos técnicos em docs/ continuam canônicos para seus domínios. Atualizar ambos somente quando necessário, sem duplicar regras contraditórias. PROMPT.md é snapshot integral da revisão 001; em caso de revisão formal, manter a versão original e consultar o mestre vigente.
- Trabalho técnico ordinário autorizado dentro do escopo; sem nova aprovação a cada etapa. Não eliminar gates do protocolo mestre, nem publicar conteúdo editorial, expor segredos, gastar recursos pagos novos, modificar sistemas externos fora do escopo, ou executar migração irreversível sem autorização aplicável, testes e rollback.
- Se impedido, registre causa, evidências, condição de desbloqueio e execute outra tarefa disponível. Não repetir tentativas idênticas sem mudança observável. Se não houver tarefa segura e executável, reporte impedimento real.
- Percentual estimado baseado em requisitos R01–R18 validados, não em documentos produzidos ou horas. Exibir contagem e método; critérios compostos exigem evidência completa. Ao concluir todos os critérios das seções 20 e 23 e auditoria final, registrar estado CONCLUIDO; desativar agendamento se a ferramenta permitir, senão emitir apenas encerramento e não iniciar novo escopo.
