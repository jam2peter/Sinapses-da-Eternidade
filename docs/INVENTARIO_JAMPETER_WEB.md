# Inventário importado — infraestrutura JamPeter.com.br
Data de importação: 02/12/2026. Autorização expressa do proprietário nesta sessão para importar informações do repositório Web e prosseguir na avaliação do MySQL. Protocolo mestre revisão 001, base 2d50c25127da4ea7f9daa6bc5d59acc642e3d378.
Fonte oficial: jam2peter/JamPeter-Web-Infrastructure, main, commit 0152bf20c9a449ab3ca0257222997466b7132794. Este documento é uma projeção sanitizada da documentação central, não uma cópia de configuração privada nem autorização genérica de escrita. A autoridade da infraestrutura permanece no repositório Web.

## Inventário técnico
| Recurso | Informação importada | Fonte / estado |
|---|---|---|
| Domínio e hospedagem | jampeter.com.br, Locaweb | README.md, documentado |
| Runtime | PHP, PDO MySQL | README.md, docs/ARCHITECTURE.md e docs/JAMPETER-SERVICOS.md; versão efetiva não confirmada |
| Persistência | MySQL comercial existente; control plane e demais aplicações têm escopos próprios | README.md e docs/JAMPETER-SERVICOS.md; conectividade central confirmada |
| Controle | Site Control em /agent/control-v1/ | docs/operations.md; OIDC autenticado verificado |
| Identidade máquina-a-máquina | GitHub Actions OIDC, audiência e trust policy fixas ao repositório Web e workflow autorizado | docs/ACCESS-MODEL.md |
| Execução | Runners GitHub-hosted, sem dependência de computadores locais | docs/JAMPETER-ACTIONS.md e issue Web #467 |
| Publicação | Deploy Executor com boundaries apps/<slug> e projetos/<slug>, manifesto SHA-256, staging privado, checkpoint e rollback | README.md e docs/operations.md; executor instalado confirmado por operação específica |
| Transporte | Publisher SFTP autenticado com host key fixada; FTPS condicionado à capacidade e TLS | docs/LOCAWEB-PUBLISHER.md |
| Administração | Web Admin com sessão HTTPS, CSRF, rate limit e reautenticação | docs/ARCHITECTURE.md e docs/ACCESS-MODEL.md |
| Motor cloud | PHP/MySQL com tarefas controladas, leases e OIDC | docs/CLOUD-ENGINE-OPERACAO.md; não equivale a executor SQL arbitrário |
| Segredos | Configuração privada fora do webroot; tokens não versionados; recovery separado | docs/ACCESS-MODEL.md e docs/JAMPETER-SERVICOS.md |
| Restrições | Sem shell livre, SQL livre, filesystem arbitrário ou alterações fora dos boundaries | docs/operations.md |

## Evidência atual, 02/12/2026
- /site health: GitHub Actions run 46813864868 / job 143230527174, HTTP 200, database=PASS, GET, OIDC, SECRET_EXPOSED=NO. https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/46813864868
- /site deploy.status: run 46815885924 / job 143237259525, completed/success, HTTP 200, GET, OIDC, SECRET_EXPOSED=NO. Log estruturado: executor_installed=true, allowed_prefixes=["apps/","projetos/"]. https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/46815885924
- Divergência: health anterior retornou executor=NOT_INSTALLED; diagnóstico específico posterior confirma executor_installed=true. Preservar ambas as evidências; usar deploy.status para capacidade do executor, sem extrapolar para SQL ou deploy efetivo do Sinapses. Comentário oficial: https://github.com/jam2peter/JamPeter-Web-Infrastructure/issues/1#issuecomment-7335763080
- Versão efetiva de PHP/MySQL, grants do Sinapses, quotas, configuração privada exclusiva, backup/restore e dados vivos continuam não confirmados. MySQL 8 em CI de outros projetos não comprova versão do host.

## Contrato proposto para o Sinapses (não provisionado)
1. Banco ou esquema exclusivo e usuário de runtime com privilégio mínimo; usuário de migração separado quando possível. Prefixo fixo sde_ como organização adicional, não como substituto de isolamento por grants. Não reutilizar usuário privilegiado do control plane nem credenciais da Wiki/SaaS.
2. Aplicação independente com PHP/PDO, API autenticada, persistência relacional e visualização desacoplada; URL candidata https://jampeter.com.br/apps/sinapses-da-eternidade/ (não publicada). Preservar app e publicações legadas.
3. Arquivos privados fora do webroot, metadados e hash no banco, links/autorização de acesso; limites e backup a confirmar. Nenhuma credencial ou caminho privado de outro app foi importado.
4. Publicação pela autoridade central após validação de pacote, CI, aprovação e readback. OIDC do Sinapses não é automaticamente aceito pela trust policy central. Não copiar secrets nem afrouxar trust policy.
5. Antes de provisionar, obter capacidade de diagnóstico sanitizado (versão, charset, InnoDB, CTE, permissões para schema exclusivo, quotas). Operação específica ainda não existente no parser pesquisado. Usar mecanismo autorizado; não executar DDL em produção para testar privilégios. Validar backup e restauração. A autorização de prosseguir não substitui critérios de aceite do protocolo.
6. PR #3 piloto MySQL ainda em rascunho. CI existente run 46814882422 PASS; workflow específico ainda não recuperado. Não confundir resultados. Não aplicar schema experimental ao host.
7. Atualizar este inventário por referência ao SHA da origem e evidência operacional datada sempre que mudar infraestrutura. Não replicar valores de secrets ou exportar dados vivos para o Git.

## Referências primárias fixadas ao commit
- [README.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/README.md)
- [INDEX.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/INDEX.md)
- [docs/ARCHITECTURE.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/ARCHITECTURE.md)
- [docs/ACCESS-MODEL.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/ACCESS-MODEL.md)
- [docs/RUNBOOK.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/RUNBOOK.md)
- [docs/operations.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/operations.md)
- [docs/JAMPETER-SERVICOS.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/JAMPETER-SERVICOS.md)
- [docs/LOCAWEB-PUBLISHER.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/LOCAWEB-PUBLISHER.md)
- [docs/JAMPETER-ACTIONS.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/JAMPETER-ACTIONS.md)
- [docs/CLOUD-ENGINE-OPERACAO.md](https://github.com/jam2peter/JamPeter-Web-Infrastructure/blob/0152bf20c9a449ab3ca0257222997466b7132794/docs/CLOUD-ENGINE-OPERACAO.md)
- [Issue Web #467](https://github.com/jam2peter/JamPeter-Web-Infrastructure/issues/467) — cloud sem hosts locais.
- [Issue Web #70](https://github.com/jam2peter/JamPeter-Web-Infrastructure/issues/70) — evidência histórica de aplicação SaaS; não concede acesso ao Sinapses.
