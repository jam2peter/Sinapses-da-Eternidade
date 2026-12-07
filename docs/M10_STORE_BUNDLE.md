# M10 — Empacotamento autossuficiente e prontidão de armazenamento no Manager

**Ciclo:** 04/12/2026 (BRT). **Regras:** Revisão 002 e PDC-001 revisão 001. **Origem canônica:** M06/SchemaV1 + VersionedStore e M09/InvestigationService na main Sinapses. **Issue:** #26.

## Motivação

A versão ativa anterior (1.5.0) apresenta dossiês somente para leitura. A biblioteca M09 foi validada em MariaDB/MySQL efêmeros, mas ainda não era parte do módulo Manager. M10 torna seu código disponível **no bundle do módulo único** e fornece uma operação administrativa explícita, autenticada e sem escrita para diagnosticar quando o esquema versionado está pronto. A capacidade de editar janelas **ainda não é habilitada**.

## Implementação integrada no código

- [Web PR #599](https://github.com/jam2peter/JamPeter-Web-Infrastructure/pull/599), merge `e1b6184817bc08f880e5019a3c2cdcc8ec6ea173`, versão de catálogo `sinapses 1.6.0`, `auto_replace=1`, sem páginas/rotas extras, Manager `0.3.65`.
- `deployments/jpm-independent/sinapses-store.inc`: cópia técnica versionada de três fontes do repo oficial Sinapses, renomeadas para classes globais prefixadas `SdSchemaV1`, `SdVersionedStore`, `SdInvestigationService`, `SdStorageError`; não inclui namespace nem import em runtime.
- Blobs-fonte integrais: SchemaV1 `5b70551e81c2765f1e49e0470aa7eba2ac3e3665`, VersionedStore `7657572958fcf8d5156c1bc017868c1d5ad84c68`, InvestigationService `16695b89ce5eebdf6873f14b9f2d647aefb90ab5`. Blob da cópia compilável `267e62cf58edde2d424f5c0f95c39ab7d7e85f6d`.
- `build.py` substitui marcador único `__SD_STORE_BACKEND__` pelo código local durante a compilação e aplica a verificação de independência de runtime; o PHP final contém as classes e mídia offline.
- `modules/sinapses.php` implementa `sd_store_preflight` e diagnóstico administrativo. POST apenas com CSRF do Manager e resultado de auditoria sanitizado `sinapses.store.preflight`.
- `sd_store_preflight` lê somente o perfil Wiki inequívoco já cadastrado no cofre `jcv_read` (com fonte exacta prevista), confere `SELECT DATABASE()`, `SELECT 1` e `SHOW GRANTS` diretos; se não comprovados, falha fechada. Só então solicita `SdSchemaV1::inspect` que consulta metadados/ledger em leitura e verifica a estrutura previamente existente.
- Não há DDL/DML, instalação de tabelas, migração ou edição automática. Falhas de conectividade/estrutura geram mensagens fixas, nunca SQL/credenciais ou nomes de conexão.

## Testes e limites

- [CI interface PR 47315282865](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315282865): `JPM_SINAPSES_STORE_PREFLIGHT=PASS`, includes SQL permitido antes da inspeção, esquemas/grants ausentes, erros sanitizados, CSRF, UI interna, regressão de interface e módulos.
- [CI galeria PR 47315282744](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315282744): `JPM_SINAPSES_STORE_BUNDLE=PASS`, `JPM_SINAPSES_INTERFACE=PASS`, `SINAPSES_CLEAN_ROOM_MEDIA=PASS`; nenhuma importação em runtime e compilação do módulo único. Auditoria [ECC 47315282894](https://github.com/jam2peter/JamPeter-Web-Infrastructure/actions/runs/47315282894): success.
- O teste do preflight utiliza perfis e conexões sintéticas. A matriz MariaDB/MySQL do serviço de dados permanece [Sinapses 47278660803](https://github.com/jam2peter/Sinapses-da-Eternidade/actions/runs/47278660803); não constitui teste de SQL Wiki produtivo.
- O botão deve ser acionado pelo administrador autenticado no Manager; mera publicação do PHP **não prova** que o perfil Wiki real possui privilégios ou que a migração tenha sido autorizada. O serviço CRUD continua sem form/rota que o invoque, sem ACL por registro ligada à sessão e sem auditoria durável de mutações. Jamais expor método `SdSchemaV1::apply` em POST ou instalar tabelas silenciosamente.

## Gatilhos próximos para R10/R15/R16/R17

1. Validar preflight real Wiki via operação administrativa autorizada, sem exibir segredos, conferir grants/backup e planejamento da migração. Não inferir DDL autorizado a partir de SHOW GRANTS.
2. Integrar a identidade oficial ao `SdInvestigationService` e regras ACL próprias, com CSRF, auditoria append-only e proteção de consultas de rascunhos de outro principal.
3. Adicionar CRUD responsivo de janelas (origens, argumentos pró/contra, referências, revisões e comparações) sem aprovar/pôr no mapa automaticamente.
4. Submeter à CI MariaDB/MySQL, regressão/sala limpa integral, Quality Gate e release OIDC; somente readback confirmado e critérios R01–R18 completos permitem ACCEPTED.
5. Reconciliar acervo e mídia, EST-000 preservado, EST-022/023 fora de mapas/publicações ativos, seis domínios e fundamentos explícitos.

**Classificação:** entrega parcial de integração/observabilidade do armazenamento, sem aceite integral R10/R07/R15/R16/R17.
