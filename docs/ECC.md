# ECC / AgentShield no Sinapses

Data: 02/12/2026. Issue #5. Protocolo mestre revisão 001. Referência de integração: [ECC Web Security](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/main/docs/ECC-WEB-SECURITY.md), ECC 2.2.3 e AgentShield 1.6.0 já adotados no ecossistema. Fonte upstream [ECC](https://github.com/affaan-m/ECC/tree/76aaa77df6adc5b889e689007bf99b9a4f74af34) e [AgentShield](https://github.com/affaan-m/agentshield/tree/b0891303bdcd6037376a94263d45cfd2ff3dfb98).

## Integração
- Workflow independente .github/workflows/ecc-agentshield.yml, eventos PR, push main e manual, runner efêmero, contents:read, checkout sem persistência de credenciais.
- Instalação de ecc-agentshield@1.6.0 fora do checkout, sem scripts de instalação. Não requer secrets, modelo pago, --fix, --opus, deploy ou acesso ao MySQL.
- Checkout esparso e diretório temporário de entrada com AGENTS.md e workflows YAML. Exclui acervo, estudos, dados de pesquisa e arquivos de produção. Scanner tem acesso somente aos arquivos selecionados por desenho do escopo; não é sandbox de rede ou filesystem.
- Apenas contagens e estado sanitizado; não imprime relatório bruto ou stderr do scanner. Zero arquivos examinados é falha de cobertura. PASS significa execução válida, não ausência de vulnerabilidades. Achados exigem triagem e validação; não publicar correções automaticamente.
- Versão npm fixa, mas tarball e dependências transitivas ainda não verificados contra fonte upstream/lockfile. Tratar como auditoria complementar de confiança limitada. Não transformar em gate obrigatório de produção até validar integridade e cobertura.

## Método de trabalho inspirado no ECC
1. Planejamento e contrato de aceite antes de implementar; casos de teste positivos, negativos e de regressão.
2. TDD: escrever teste que falhe pelo motivo esperado, implementar mudança mínima, refatorar mantendo testes e documentação.
3. Revisão independente por função: arquitetura, código, segurança/privacidade, acessibilidade, integridade de dados e validação. Não afirmar execução de agentes independentes quando foram apenas funções da sessão.
4. Segurança: mínimo privilégio, prepared statements, CSRF, validação de upload, autorização por entidade, nenhuma publicação automática de hipóteses ou conteúdo.
5. Validar fonte/CI, cobertura específica, ambiente de destino e critérios do protocolo separadamente.
6. Registrar decisão, teste, SHA e resultado em TASKS.md, VALIDATION.md e CHECKPOINTS/; corrigir ou bloquear com evidência.

## Limites
Nenhum ECC ou agente instalado na Locaweb, Dell-Jam ou MARK1. Não substitui Quality Gate, Site Control, CI existente ou aprovação editorial. Scan de configurações não audita toda a aplicação PHP/JS, banco, dependências ou site vivo. O painel ECC existente é informativo.
