# M11 — Identidade e acesso às janelas privadas

Estado inicial: candidato de desenvolvimento, 07/12/2026. Referências: Sinapses #26, Requisitos R10/R15, Revisão 002 e PDC-001. Base: integração do checkpoint M10, `1f0781677c6a8949f5a63addc8edc8a68064454a`. Mestre revisado (blob `431ba973e1f34a00a01258eeea481922105e93ba`).

## Entrega

`InvestigationAccess` conecta o serviço de janelas a dois callbacks confiáveis: identidade efetiva da sessão e permissão por ação. O ator é conferido com a sessão a cada decisão; o cliente não escolhe o ator. Só um grant booleano explícito autoriza. Ações sobre um registro também exigem que ele seja um rascunho privado do próprio autor. O grant de um segundo editor não abre o rascunho do primeiro. Falhas dos resolvedores não concedem acesso. Não há exceção implícita nem direito de publicar.

Os testes em banco descartável passam o adaptador ao serviço e verificam criação e revisão, negação a outro editor, tentativa de trocar o ator, revogação de escrita/histórico, valor truthy, falha de sessão e preservação do histórico e da tabela sentinela. Executar a matriz GitHub Actions MariaDB/MySQL; o marcador é `SINAPSES_INVESTIGATION_ACL=PASS`. A ausência da prova correspondente ao SHA significa que a entrega não está validada.

## Limites e continuidade

Sem rota HTTP, novo login, integração no pacote do Manager, Wiki real, dados editoriais ou implantação. Antes de qualquer habilitação: ligar callbacks à sessão/ACL reais e conferir CSRF, sanitização de erros HTTP, autorização das origens e referências, auditoria durável e migração/backup sob os gates existentes. R10 e R15 permanecem parciais; este passo não aumenta a homologação integral de 1/18.
