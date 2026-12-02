# Integração

- Provisionamento: jam2peter/JamPeter-Infrastructure / Repository Admin.
- Código: jam2peter/Sinapses-da-Eternidade / main.
- Autoridade editorial e publicação: jam2peter/JamPeter-Web-Infrastructure.
- Pacote: deployments/estudos-organizacao; destino: apps/estudos-organizacao.
- Site Control: https://jampeter.com.br/agent/control-v1/.
- API pública a verificar: https://jampeter.com.br/apps/estudos-organizacao/synapses-api.php.

## Transição
1. Comparar snapshot ao estado persistente (portas, organização, revisões e histórico); não sobrescrever dados vivos.
2. Validar CI; integrar Project e gestão de tarefas.
3. Estabelecer sincronização por PR com origem editorial, antes de transferir autoridade.
4. Homologar API, interface e grafo. Na origem, o fluxo autorizado é /site deploy.stage estudos-organizacao apps/estudos-organizacao, seguido de /site deploy.apply <job_id> após validação.
5. Verificar HTTPS, release e dados. Não apagar o repositório anterior. Nenhum secret deve ser copiado para o novo repositório.
