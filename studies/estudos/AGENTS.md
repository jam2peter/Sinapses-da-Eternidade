# Publicação dos estudos de Jam

- A criação da aplicação não autoriza publicar artigos.
- Cada artigo e revisão de texto ou conexões exige autorização expressa de Jam para aquela revisão.
- Nunca gerar uma aprovação por inferência, por autorização de outro artigo, por um botão público ou pela instrução genérica de continuar.
- Antes da autorização: manter `status=draft`; apresentar a revisão completa e as conexões propostas ao usuário.
- Depois de autorizado: registrar ID, revisão, SHA-256 exato do conteúdo, data, autor e referência/trecho da autorização em `approvals.json`; então usar `status=published`.
- Não inventar evidência, transcrição de autorização ou referência de conversa. Revogação deve remover o artigo público e atualizar as conexões que dependam dele.
- Rascunhos, registros de autorização e dados pessoais não devem entrar em `deployments/estudos`.
- Não incluir nascimento, familiares ou outros dados pessoais em artigos sem autorização específica.
- Conexões documentadas exigem fontes; hipóteses devem ser rotuladas. Não forçar um destino final para o mapa.
- Gerar o catálogo com `python3 scripts/estudos/build.py`, testar e publicar pelo Site Control existente. Ver `docs/ESTUDOS.md`.
