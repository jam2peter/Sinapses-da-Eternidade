import importlib.util
import json
import tempfile
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
spec = importlib.util.spec_from_file_location("stage_acervo", ROOT / "scripts/estudos/stage_acervo.py")
mod = importlib.util.module_from_spec(spec)
spec.loader.exec_module(mod)


class AcervoStagingTests(unittest.TestCase):
    def test_real_snapshot_complete_catalog_and_no_active_exclusions(self):
        with tempfile.TemporaryDirectory() as tmp:
            out = Path(tmp) / "bundle"
            result = mod.stage(ROOT, out)
            by = {r["id"]: r for r in result["articles"]}
            catalog = json.loads((ROOT / "deployments/estudos/catalog.json").read_text())
            self.assertEqual(set(by), {"EST-000"} | {a["id"] for a in catalog["articles"] + catalog["externalArticles"]})
            self.assertEqual(by["EST-000"]["revision"], 15)
            self.assertEqual(by["EST-008"]["revision"], 2)
            self.assertEqual(by["EST-024"]["revision"], 2)
            for ident in ("EST-022", "EST-023"):
                self.assertEqual(by[ident]["state"], "historical_excluded")
            self.assertEqual(result["counts"]["sample_confirmed"], 5)
            print("SINAPSES_ACERVO_COUNTS=" + json.dumps(result["counts"], sort_keys=True))
            for record in result["articles"]:
                self.assertEqual(mod.sha((out / record["file"]).read_bytes()), record["sha256"])
            for figure in result["figures"]:
                if figure["status"] == "verified":
                    self.assertEqual(mod.sha((out / figure["file"]).read_bytes()), figure["sha256"])
                else:
                    self.assertEqual(figure["status"], "missing")
            self.assertEqual(result["purpose"], "private_staging_not_publication")
            self.assertEqual(json.loads((out / "manifest.json").read_text()), result)
            with self.assertRaises(ValueError):
                mod.stage(ROOT, out)
            other = Path(tmp) / "bundle2"
            self.assertEqual(result, mod.stage(ROOT, other))


    def test_verified_media_deduplication_and_tamper_rejection(self):
        with tempfile.TemporaryDirectory() as tmp:
            root = Path(tmp) / "root"
            dep = root / "deployments"
            (dep / "estudos").mkdir(parents=True)
            (dep / "estudos-acervo").mkdir()
            (dep / "media").mkdir()
            data = b"\x89PNG\r\n\x1a\nsynthetic-integrity-fixture"
            digest = mod.sha(data)
            asset = dep / "media" / "a.png"
            asset.write_bytes(data)
            def article(ident):
                return {"id": ident, "revision": 1, "publishedAt": "fixture",
                        "sections": [{"paragraphs": ["synthetic"]}], "figures": []}
            foundation = article("EST-000")
            foundation["figures"] = [{"id": "a", "src": "../media/a.png", "sha256": digest}]
            (dep / "estudos-acervo/foundation.json").write_bytes(mod.canonical(foundation))
            articles = [article(x) for x in sorted(mod.CONFIRMED_SAMPLE - {"EST-000"})]
            articles[0]["figures"] = [{"id": "b", "src": "../media/a.png", "sha256": digest}]
            (dep / "estudos/catalog.json").write_bytes(mod.canonical({"articles": articles, "externalArticles": []}))
            out = Path(tmp) / "bundle"
            result = mod.stage(root, out)
            self.assertEqual(result["counts"]["figures_verified"], 2)
            self.assertEqual(len(list((out / "media").iterdir())), 1)
            self.assertEqual((out / "media" / digest).read_bytes(), data)
            self.assertEqual(out.stat().st_mode & 0o777, 0o700)
            asset.write_bytes(b"tampered")
            bad = Path(tmp) / "bad"
            with self.assertRaisesRegex(ValueError, "figure digest mismatch"):
                mod.stage(root, bad)
            self.assertFalse(bad.exists())

    def test_reject_paths_outside_snapshot_and_symlinks(self):
        with tempfile.TemporaryDirectory() as tmp:
            root = Path(tmp) / "root"
            root.mkdir()
            with self.assertRaises(ValueError):
                mod.locate(root, root, "../external")
            with self.assertRaises(ValueError):
                mod.locate(root, root, "https://example.org/file")
            (root / "real").write_text("fixture")
            (root / "link").symlink_to(root / "real")
            with self.assertRaises(ValueError):
                mod.locate(root, root, "link")

    def test_corrupt_external_article_fails_without_destination(self):
        import shutil
        with tempfile.TemporaryDirectory() as tmp:
            root = Path(tmp) / "root"
            shutil.copytree(ROOT / "deployments", root / "deployments")
            catalog = json.loads((root / "deployments/estudos/catalog.json").read_text())
            item = catalog["externalArticles"][0]
            p = (root / "deployments/estudos" / item["src"]).resolve()
            p.write_bytes(p.read_bytes() + b" ")
            out = Path(tmp) / "bundle"
            with self.assertRaisesRegex(ValueError, "digest mismatch"):
                mod.stage(root, out)
            self.assertFalse(out.exists())


if __name__ == "__main__":
    unittest.main()
