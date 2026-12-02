# Estado operacional
Projeto: Sinapses da Eternidade. ID GitHub 1480227654; main. Protocolo mestre revisão 001; blob 7c518e29799f3bd9076a1f047a001bfd467a23cc.
Data base: 02/12/2026, BRT. Estado: EM_ANDAMENTO. Fase F01; F00 validada.
Último checkpoint técnico antes da rotina: 4136cee30c8cd00eaaa6dac454d212346a547dbe. [Estado técnico](docs/ESTADO_ATUAL.md), [continuidade](docs/CONTINUIDADE.md), [tarefas](TASKS.md).
Último resultado: MySQL host-side health PASS; conexão TCP direta do runner falhou (Web run 46822844014). Executor de publicação PASS. PR #3 piloto em rascunho, CI existente PASS; execução específica do banco não comprovada.
T02 em andamento: piloto atualizado no PR #3, head fd54f3b1bc70b439eba7c01ab2e147d9667651a1; CI novo ainda não recuperado. Próxima tarefa: conferir logs desse head; se estiver ativo, avançar T03 diagnóstico host-side fixo ou T04 ontologia reversível/T06 Drive sem sobreposição. Não repetir autorização ou teste externo sem mudança.
Controle de concorrência: nenhuma lease exclusiva durável confirmada; verificar PR/runs/issues e HEAD antes de assumir tarefa e escrever. Registre tentativa, responsável, estado e checkpoint; não assumir execução ativa a partir de plano.
Tempo acumulado anterior: não medido; a partir de agora registrar duração ativa verificável por ciclo quando disponível. Progresso conservador de aceite: 1/18 (5,6%), R18 governança operacional documentada e conferida, demais grupos ainda sem aceite integral. Não representa percentual de código ou esforço.
Agendamento: ATIVO, frequência horária, America/Sao_Paulo, primeira execução prevista 02/12/2026 04:31 BRT. Criação confirmada; primeira execução agendada ainda não comprovada. Issue #4. A execução manual inicial já avançou T02.
