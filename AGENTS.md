# Instruções para agentes

> **Vigência:** [Revisão 002 — transição normativa](docs/REVISAO_002.md) e PDC-001 prevalecem sobre disposições anteriores conflitantes. Registros históricos não autorizam implantação paralela, novo login ou credenciais fora do cofre Manager.

- Múltiplas entregas verificáveis por ciclo quando houver capacidade, com issue, commit, testes e evidências; não encerrar após uma única entrega se houver tarefas executáveis.
- EST-000 é o alicerce; não inventar conexões. Distinguir fonte, tradição, análise e hipótese.
- Preservar histórico, IDs, revisões, aprovação editorial e links. Não incluir EST-022 ou EST-023 em novas publicações; os registros históricos permanecem preservados.
- Seguir studies/estudos/AGENTS.md e PUBLICATION_STANDARD.md.
- Não expor credenciais nem depender de hosts locais ou Docker. Não declarar deploy válido sem evidência de release e leitura HTTPS.
- O repositório central ainda controla a produção; não criar deploy concorrente.

## Governança do projeto — módulo sinapses do JamPeter Manager
Antes de qualquer atividade substantiva, leia integralmente `INSTRUCOES_DO_PROJETO_SINAPSES.md` e `docs/PROTOCOLO_MESTRE.md` na branch oficial; confirme identidade, revisão e commit, consulte estado, roadmap, requisitos, continuidade e issues relevantes. Preserve as regras editoriais e de produção acima. Não considere uma hipótese validada por inferência. Não declare testes ou publicação sem evidências.

## Execução autônoma e retomada
Rotina padrão aprovada em 02/12/2026: docs/PROTOCOLO_EXECUCAO_AUTONOMA.md. Consulte PLAN.md, STATE.md, TASKS.md e último registro em CHECKPOINTS/. Avance automaticamente nas tarefas independentes, preserve evidências, atualize registros, não aguarde comandos ordinários. Cada ciclo deve verificar concorrência, autorização, SHA, testes e impedimentos. Não presumir disponibilidade contínua de executor nem afrouxar gates de segurança/publicação.

## Engenharia de agentes e qualidade (ECC)
Aplicar os procedimentos de TDD, revisão, mínimo privilégio e validação descritos em `docs/ECC.md`. A auditoria AgentShield é complementar, limitada a configurações selecionadas, sem autofix ou segredos; não substitui testes funcionais, Quality Gate, autorização ou readback. Não declarar execução de agentes independentes se foram apenas funções da sessão.

## Desenvolvimento contínuo — PDC-001 (03/12/2026)
Aplicar obrigatoriamente [PDC-001, revisão 001](docs/PROTOCOLO_DESENVOLVIMENTO_CONTINUO.md). A Revisão 002 aprovada pelo proprietário em 03/12/2026 prevalece sobre referências anteriores à implantação independente: módulo autossuficiente `sinapses` no JamPeter Manager, sem aplicação paralela. O PDC-001 prevalece sobre limites de uma entrega por ciclo: criar, testar, corrigir, validar, integrar e repetir; avançar frentes independentes simultaneamente quando suportado ou intercalá-las quando não. Não reduzir os critérios R01–R18. Registrar SHAs de leitura integral e reler documentos alterados; preservar os gates editoriais, de segurança e produção. A revisão integral dos documentos legados permanece tarefa explícita de reconciliação, não presumida como concluída por este adendo.

## Interface e atualização do módulo (decisão de 03/12/2026)
Manter uma única entrada `sinapses` no catálogo Manager. Estudos, investigações, biblioteca, pesquisa, editorial e administração são navegação interna, nunca páginas adicionais do Manager. Cada release superior homologada deve substituir automaticamente o código da versão anterior (`auto_replace=1`), sem seleção manual; histórico de código no GitHub. Preservar desativação/exclusão explícitas e dados de negócio no banco próprio; não reintroduzir índice de referências legado. Validar readback da versão ativa e ausência de submenus externos.
