from pathlib import Path
import json, hashlib
root = Path(__file__).resolve().parents[1]
for p in (root/'deployments').rglob('*.json'):
    json.loads(p.read_text(encoding='utf-8'))
catalog = json.loads((root/'deployments/estudos/catalog.json').read_text())
for item in catalog.get('externalArticles', []):
    p = (root/'deployments/estudos'/item['src']).resolve()
    assert p.is_relative_to(root/'deployments'), item['src']
    assert hashlib.sha256(p.read_bytes()).hexdigest() == item['sha256'], p
seed = json.loads((root/'deployments/estudos-organizacao/synapses-seed.json').read_text())
assert len(seed) == 34
assert all(k == v['id'] for k,v in seed.items())
print('Snapshot integrity PASS')
