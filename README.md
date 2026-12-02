# Sinapses da Eternidade

Repositório privado do grafo de estudos Quebra-cabeça da Eternidade. Alicerce: EST-000 (Eternidade). A Torá fundamenta a investigação; distinguir fonte, tradição, análise e hipótese.

## Origem
Snapshot do código e do catálogo de [JamPeter-Web-Infrastructure](https://github.com/jam2peter/JamPeter-Web-Infrastructure/tree/0152bf20c9a449ab3ca0257222997466b7132794), commit `0152bf20c9a449ab3ca0257222997466b7132794`. Contém o Sinapses, acervo e dependências do catálogo, seed de portas e testes originais. Os dados persistentes do site não foram migrados. A origem permanece a autoridade editorial e de produção até transição validada.

## Operação
PHP 8.2+, Node 22+, Python 3.11+. Sem Docker, SSH ou hosts locais. CI hospedado no GitHub. Deploy central pelo Site Control OIDC. Nenhum token copiado. Ver [integração](docs/INTEGRATION.md).

## Testes
```sh
python3 scripts/check_snapshot.py
python3 -m unittest discover -s tests/estudos -p 'test_*.py' -v
node --test tests/estudos/universe.test.mjs
```

## Protocolo mestre e evolução da plataforma
O Sinapses é um projeto independente de gestão avançada de conhecimento, não limitado ao catálogo de estudos. O snapshot existente é base de referência. Consultar [instruções permanentes](INSTRUCOES_DO_PROJETO_SINAPSES.md), [protocolo mestre — revisão 001](docs/PROTOCOLO_MESTRE.md), [estado atual](docs/ESTADO_ATUAL.md), [requisitos](docs/REQUISITOS.md), [roadmap](docs/ROADMAP.md), [arquitetura preliminar](docs/ARQUITETURA.md), [ontologia preliminar](docs/ONTOLOGIA.md), [decisões](docs/DECISOES.md), [validação](docs/VALIDACAO.md) e [continuidade](docs/CONTINUIDADE.md). A fase 01 está em andamento; não há homologação da plataforma nova nem transferência de autoridade de produção.
