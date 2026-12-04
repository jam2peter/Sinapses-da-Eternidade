# Revisão 002 — regra de transição normativa

Aprovada pelo proprietário em 03/12/2026. Complementa o mestre 001 preservado como histórico e aplica PDC-001 revisão 001. Em conflito, prevalecem estas disposições sem reduzir funcionalidades ou critérios R01–R18.

- Produto: módulo único autossuficiente `sinapses` no JamPeter Manager, autenticação e autorização oficiais, navegação interna e release OIDC. Repositório exclusivo para desenvolvimento, não dependência operacional. Drive, Fotos e legados somente como fontes de migração. Sem login paralelo.
- Persistência: credencial Wiki do cofre Manager exclusivamente no servidor, tabelas `sinapses_` próprias, SELECT 1 e privilégios antes de migração autorizada. Nunca modificar tabelas Wiki. CI efêmero MariaDB/MySQL sem dados vivos ou secrets. Rotas históricas de Secrets/SSH não autorizadas para a nova produção.
- Acervo: estudos e mídias integrais com proveniência, EST-000 preservado, EST-022/023 excluídos de mapas e publicações ativos, histórico preservado. Torá fundamento metafísico, Eternidade núcleo. Seis domínios: fundamento, criação, humanidade, arquitetura da vida, identidade e propósito.
- Execução: meta mínima de um requisito integral homologado por ciclo; continuar outros READY enquanto houver capacidade, inclusive durante CI. Checkpoint não equivale a entrega. ACCEPTED somente com critérios completos, integração, regressão e readback. Progresso histórico 1/18 (5,56%) não aumenta por entregas parciais.
- R01: independência lógica de dados, arquivos, código e funcionamento dentro do Manager; Drive opcional, sem dependência em runtime. R15: identidade Manager, ACL/auditoria próprias, sem autenticação concorrente. R17: CI e release oficiais, gates editoriais e produção. Preservar demais critérios.
- Conclusão: instalação limpa sem fontes históricas, auditoria integral, produção comprovada, sem novos custos. Só então desativar automação.
