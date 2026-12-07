# R10 — Serviço interno de investigações versionadas (candidato de desenvolvimento)

**Governança:** Revisão 002, PDC-001, requisito R10, complementar a R07/R15/R16. **Código:** `app/manager/InvestigationService.php`, `SchemaV1.php`, `VersionedStore.php`. **Tarefa:** [#26](https://github.com/jam2peter/Sinapses-da-Eternidade/issues/26). **Não implantado no Manager**; implementação de backend independente e verificável em CI MariaDB/MySQL efêmero.

## Motivo e escopo

A UI 1.5.0 exibe dossiês de portas do catálogo em modo somente leitura. Este incremento implementa a primeira camada de **investigações persistíveis e revisáveis** em tabelas `sinapses_`: perguntas, premissas, fontes verificadas e argumentos favoráveis/contrários. Não importa portas antigas nem altera os estudos.

Não usar outro login. A classe é uma biblioteca PHP **interna**, sem endpoint, rota, formulário ou execução de migração. Não importar a classe diretamente na produção sem o adaptador oficial de autenticação, CSRF, cofre, ACL e auditoria do Manager. O repositório Sinapses não pode ser dependência operacional: o futuro build do Manager deve incluir o código aprovado como parte do módulo autossuficiente, com hashes.

## Gate de banco: zero mutação

`SchemaV1::inspect(PDO, expectedDatabase)` rejeita sessão dentro de transação, banco divergente, esquema não instalado ou parcialmente instalado, engine/colunas/chaves divergentes e ledger com checksum incorreto. Faz consultas de identidade (`SELECT DATABASE()`, `SELECT 1`) e metadados do esquema; não adquire lock nem executa DDL/DML.

Antes de construir o serviço, a integração deve resolver **exclusivamente no servidor** o perfil Wiki inequívoco pelo cofre Manager, validar identidade/SELECT 1 e privilégios efetivos, observar backup e autorização específica para futura migração. `inspect` confirma integridade do esquema existente, **não** prova grants, isolamento físico, backup ou capacidade de executar DDL. `SchemaV1::apply` continua separado e somente para autorização explícita. As tabelas Wiki permanecem intocadas.

## Contrato de identidade e ACL (incompleto na integração)

O construtor recebe duas funções do **código confiável do Manager**:

- `principal(): string`: resolve o principal autenticado a cada operação, apenas no servidor, nunca via formulário/URL/cookie customizado;
- `allow(principal, action, record|null): bool`: aplica permissões por ação e por entidade. **Somente `true` estrito autoriza.** Ações: `window.create`, `window.read`, `window.write`, `window.history`.

A classe **não** autentica o usuário e **não** substitui verificação de sessão, CSRF, auditoria durável ou rate limit do Manager. A identidade é reconsultada por operação; nenhum campo do payload permite mudar `created_by`, `visibility`, `approval` ou `updated_by`. Em read/revise/history, o callback recebe o registro corrente para negar acesso a investigações alheias. A chamada a `VersionedStore` isoladamente não é uma fronteira de autorização.

## Estrutura do rascunho

`create(payload)` gera UUID v4 e revisão 1. `revise(id, expected, payload)` exige revisão atual e preserva autor, com histórico append-only. `read(id)` e `history(id)` exigem ACL.

Campos editáveis: `title` (até 300 bytes), `question` (1.500), `basis` (5.000), `origins` (de 1 a 16 UUIDs de nós existentes), `evidence_for` e `evidence_against` (até 64 itens por direção), `conclusion` (até 5.000), `status` (`open`, `in_progress`, `provisional`). Uma evidência é `{reference_id, argument}`, com referência UUID existente e argumento até 2.000 bytes. IDs repetidos de referência são consolidados no vínculo; argumentos não são apagados. `provisional` exige texto de conclusão; não indica aceite.

Campos controlados pelo servidor: `type_id=question`, `epistemic=open_question`, `grounding=unverified`, `origin=human`, `visibility=private`, `approval=draft`, `created_by`, `updated_by`, carimbos UTC. Nenhuma evidência ou conclusão aprova uma hipótese automaticamente. Outros campos são recusados; dependências inválidas provocam rollback transacional. Os UUIDs do novo contrato **não são** os IDs editoriais EST-*-P*; mapeamento/migração exigem projeto específico com proveniência preservada.

## Testes reproduzíveis

`.github/workflows/manager-schema-v1.yml`: GitHub-hosted Ubuntu, motores MySQL 8 e MariaDB nativos, banco descartável `sinapses_manager_ci`, credencial sintética local, sem Secrets de produção. `tests/manager/schema.php` cobre: esquema ausente, parcial e divergente, verificação não-mutante, identidade, criação de nó/aresta/referência, janela privada, evidência, revisão otimista, histórico, recusa de autoaprovação/forja, ACL negada, ator ausente, falta de origem, erro de dependência, ausência de órfãos, sentinela Wiki intacta, ledger adulterado. Marcadores esperados: `SINAPSES_INVESTIGATION_STORE=PASS` e `SINAPSES_MANAGER_SCHEMA_V1=PASS` em ambos os motores.

## Pendências para integração no Manager

1. Incorporar esta implementação ao bundle do módulo `sinapses` por release superior aprovada, sem import em runtime do repositório.
2. Ligar o adaptador à sessão Manager, permissões granulares e auditoria append-only, comprovando CSRF, negação, autorização por entidade e proteção de credenciais.
3. Expor CRUD autenticado e responsivo de janelas, com paginação e ligações ao grafo/dossiê; preservar original EST-000 e exclusões editoriais.
4. Validar perfil Wiki real, privilégios, backup/restore, instalação limpa, rollback de versão, testes de concorrência, segurança e readback do módulo ativo.
5. Somente então solicitar homologação integral dos critérios R10/R07/R15/R16/R17. **Este incremento não autoriza migração ou publicação editorial.**

## Atualização M10 — código incorporado, operações ainda não expostas (04/12/2026)
O serviço passou a fazer parte do **bundle do módulo sinapses 1.6.0** por compilação local (Web PR #599, merge e1b6184817bc08f880e5019a3c2cdcc8ec6ea173), sem exigir o repositório Sinapses em runtime. As classes foram prefixadas Sd* para o escopo global do módulo. A UI atual só adicionou **diagnóstico somente leitura** em Administração: não há formulário nem ação de escrita que invoque SdInvestigationService. O usuário autenticado precisa executar o preflight no painel para obter prova de conexão real; release OIDC 47315377059 prova apenas versão selecionada e integridade. ACL/CSRF dos futuros CRUD, backups, grants e migração autorizada permanecem exigências, sem qualquer aprovação automática de R10/R15/R16. Ver [M10_STORE_BUNDLE.md](M10_STORE_BUNDLE.md).
