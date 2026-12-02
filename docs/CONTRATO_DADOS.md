# Contrato lógico inicial — versão 1 (T04)

Proposta verificável, independente de banco, não schema definitivo. Fonte: protocolo mestre revisão 001, seções 4–10, 14, 16 e 19. Issue #7. Implementação de referência em `experiments/ontology/contract.py`; testes sintéticos em `tests/estudos/test_knowledge_contract.py`. Nenhum dado vivo, publicação ou credencial.

## Entidades e cardinalidades

| Entidade | Identidade e atributos | Relações |
|---|---|---|
| Nó | UUID permanente, tipo extensível, título, metadados, conteúdo, revisões | N:N sinapses, fontes, recursos, janelas |
| Sinapse | UUID próprio, origem e destino, direção, tipo, justificativa, validade | exatamente um nó de origem e um de destino; N:N fontes/recursos |
| Referência | UUID, tipo bibliográfico, título; autoria, edição, DOI, ISBN, URL e trechos na expansão do modelo | N:N nós, sinapses, recursos |
| Recurso | UUID, tipo, título, hash quando aplicável; MIME, licença, origem e armazenamento na expansão | N:N entidades, sem duplicação obrigatória |
| Janela | UUID, pergunta, origem; hipóteses, evidências e conclusões na expansão | 1..N nós de origem; N:N fontes e recursos |
| Publicação | futura entidade vinculada a versões específicas de nós/sinapses e aprovações | não implementada no protótipo |

O documento JSON de referência possui `version:1`, `types` (registro de tipos por classe) e `entities` (lista de entidades com id, kind, revisions). Cada revisão possui number sequencial, type_id, title, visibility, approval, epistemic, grounding, origin; reviewer obrigatório quando approved. Referências e recursos são listas de IDs tipados. O validador exige dependências existentes em todas as revisões. IDs de legado EST-* deverão ser preservados em mapeamento separado, não substituídos silenciosamente por UUIDs. Tipos podem ser adicionados ao registro sem mudar o código; ainda não há interface de administração. Auto-relações excluídas deste protótipo; reavaliar quando houver caso legítimo.

## Dimensões independentes

- Epistemologia: 13 categorias do mestre, incluindo fundamento metafísico, registro textual/histórico, ciência estabelecida, evidência experimental, dedução, interpretação, analogia estrutural, hipótese, especulação, questão aberta, contestação e refutação.
- Fundamentação: unverified, partial, supported, contradicted (escala preliminar, não probabilidade).
- Aprovação: draft, in_review, approved, rejected, revoked.
- Visibilidade: private/public; aplicação futura deverá ter ACL efetiva por usuário e entidade.
- Origem: human, ai, import. Revisão aprovada exige metadado de revisor. A API futura deverá autenticar a identidade do revisor e registrar evento explícito; um texto reviewer não prova aprovação humana.

A aprovação de uma hipótese não a torna fato. Refutação é nova revisão; anteriores são preservadas. validate_transition verifica continuidade append-only comparando dois snapshots; não implementa controle de concorrência nem armazenamento imutável.

## Política conservadora de projeção
Uma entidade só é elegível se a revisão atual for pública e aprovada; dependências privadas/revogadas/rascunhos retiram a entidade do conjunto antes da travessia. A propagação em ponto fixo evita revelar uma sinapse ou caminho que dependa de nó, fonte ou recurso privado. A projeção sintética retorna apenas IDs de vizinhança a até três saltos, respeitando direção; não é endpoint público, nem mecanismo completo de ACL. Sem renderização, conteúdo ou dados privados. A versão de produção deverá limitar cardinalidade e custo da consulta, aplicar autorização por identidade e testar revogação, cache, anexos e canais laterais. Projeção por versões de publicação e por aprovação editorial real permanece pendente.

## Validação e limites
Executar `python3 -m unittest discover -s tests/estudos -p 'test_knowledge_contract.py' -v` com Python 3.11+. Cobertura sintética: UTF-8/hebraico, tipos configuráveis, identidade, integridade tipada, sequenciamento e preservação de revisões, separação epistemologia/aprovação, metadado de revisão humana, caminhos privados, fonte privada, rascunhos, refutação, hash e recurso reutilizado. Não há SQL, schema de produção, API CRUD, autenticação, testes de carga, restore ou importação. A fase F02 definitiva depende do host, CI do piloto e revisão dos contratos. Nenhuma hipótese ou texto editorial é produzido nesta entrega.
