# Diagnóstico de infraestrutura — F01
Data: 02/12/2026. Issues #1 e #2. Base: e64d1ab673d7dd707fb2133b12ccaf73862e33fd.
## Evidência documental (não é medição do host)
- README do Sinapses declara PHP 8.2+, Node 22+, Python 3.11+, CI hospedado, sem dependência de Docker/SSH. INTEGRATION.md mantém autoridade de produção no repositório central.
- JamPeter-Web-Infrastructure: docs/JAMPETER-SERVICOS.md documenta MySQL comercial existente; docs/LOCAWEB-PUBLISHER.md descreve migrações SQL via PDO na hospedagem; deployments/estudos-admin/index.php usa PDO mysql com utf8mb4; docs/CLOUD-ENGINE-OPERACAO.md descreve tarefas em PHP/MySQL e autenticação OIDC. Evidência de compatibilidade arquitetural, não de concessão de um banco novo.
- web/admin/index.php contém diagnóstico autenticado de PHP e SELECT VERSION(). Não foram consultadas credenciais ou dados privados.
## Verificações deste ciclo
- GitHub: ID 1480227654, main, privado, push confirmado. Status combinado do checkpoint retornou lista vazia. Consulta de runs da integração (limitada a PR) retornou vazia. Não prova sucesso, falha ou ausência de CI.
- Leitura pública https://jampeter.com.br/apps/estudos-organizacao/synapses-api.php: ferramenta web não conseguiu acessar. Sem status HTTP confirmado. Não afirmar indisponibilidade do site.
- Dados vivos, revisões, portas, arquivos, histórico e integração Project/Actions: não verificados. Não confundir seed de 34 portas com estado vivo.
## Gate antes de provisionamento
Obter diagnóstico autenticado, somente leitura, sem publicar endpoint novo: versão PHP e PDO, SELECT VERSION(), engine/transações, charset/collation, CTE recursiva, disponibilidade de banco e usuário exclusivos, limites de upload/post/memória/execução, quotas de arquivos, possibilidade de armazenamento privado fora do webroot, HTTPS, jobs e backups. Confirmar permissões mínimas e restauração em ambiente isolado. Não coletar secrets, host interno ou dados pessoais em logs. Solicitar evidência de CI do SHA exato por Actions e inventário vivo sanitizado (contagens, hashes, versões e release). Nenhuma alteração em produção.
