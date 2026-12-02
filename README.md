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
