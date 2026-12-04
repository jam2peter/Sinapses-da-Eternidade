# Checkpoint — interface candidata Sinapses 1.1.0

- Data de referência: 03/12/2026 (BRT).
- Escopo solicitado: interface do módulo primeiro, validação do software de persistência depois.
- Contrato: módulo único `sinapses` no JamPeter Manager; versão própria; autenticação, navegação e CSP do núcleo; sem nova aplicação.
- Infraestrutura: base 317f126a61e357ad1b54d4e4acff9e9baa8dfc39; PR [#568](https://github.com/jam2peter/JamPeter-Web-Infrastructure/pull/568); merge 431bfb6088707d933d652551c876e1ec9a9956fc.
- Módulo: 1.1.0; blob 1af90f7db674a9bc90311bf58c247881c07495d9. Manager candidato 0.3.43.
- CI [47246560193](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47246560193), job 144751190553: success; JPM_SINAPSES_INTERFACE=PASS, JPM_MODULE_AUTONOMY_BOUNDARY=PASS 19, JPM_MODULE_BUNDLE=PASS 19, render sinapses e sinapses-acervo PASS.
- Release [47246732877](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47246732877): job publish 144751786908 success; JPM_RELEASE_READBACK=PASS 0.3.43 36681b9aef53e2c50618347c8abf8edacaf1b6684a320b118351a8bb064e33b1; JPM_MODULE_SYNC_LIVE=PASS 0.3.43 19; JPM_MODULE_INTEGRITY_LIVE=PASS 19 19. Sinapses 1.1.0 disponível no catálogo, seleção ativa 1.0.0 (active_compatible). A ativação individual permanece pendente pelo gestor autenticado. Monitoramento ainda em andamento na última consulta.
- Interface: sete áreas, universo neural com modelo original de projeção, zoom, rotação, seleção, filtros, leitura e pesquisa, TTS nativo quando suportado, bibliografia e consulta editorial. Dados de referência incorporados no próprio PHP: EST-000 rev15, EST-008/024 rev2, EST-002/003, 16 portas e 9 relações. EST-009/022/023 ausentes da amostra ativa. Domínios classificados provisoriamente.
- Limites: acervo parcial, não é confirmação de estado editorial vivo; mídias/tabelas especiais, CRUD, persistência via cofre Wiki, ACL granular, IA, PWA, exportação e notificações pendentes. Não houve intervenção no banco ou mudança de aprovação editorial. CI verificou render e sintaxe JS, não interação real de navegador ou dispositivos.
- Próxima ação: confirmar release/ativação, revisar visual em sessão autenticada; incorporar o acervo restante e implementar back-end pelos contratos Manager. Não duplicar trabalho nem alterar semver sem novos bytes.
- R01–R18: sem novos aceites integrais comprovados; manter histórico separado. Duração ativa mensurável: desconhecida.
