"""Stage recoverable study bytes from a local, immutable snapshot; no publication."""
import argparse
import hashlib
import json
import re
import shutil
import tempfile
from pathlib import Path

EXCLUDED = {"EST-009", "EST-022", "EST-023"}
CONFIRMED_SAMPLE = {"EST-000", "EST-002", "EST-003", "EST-008", "EST-024"}
ID = re.compile(r"EST-\d{3}\Z")
DIGEST = re.compile(r"[a-f0-9]{64}\Z")


def require(condition, message):
    if not condition:
        raise ValueError(message)


def sha(data):
    return hashlib.sha256(data).hexdigest()


def canonical(value):
    return (json.dumps(value, ensure_ascii=False, sort_keys=True,
                       separators=(",", ":")) + "\n").encode("utf-8")


def locate(root, base, reference):
    require(isinstance(reference, str) and reference and "\\" not in reference
            and ":" not in reference and not reference.startswith("/"), "invalid local reference")
    path = base / reference
    require(path.resolve().is_relative_to(root), "reference escapes snapshot")
    # Reject links even if they resolve inside the snapshot.
    for ancestor in (path, *path.parents):
        if ancestor == root:
            break
        require(not ancestor.is_symlink(), "symlink reference")
    return path.resolve()


def parse(data):
    return json.loads(data.decode("utf-8"))


def stage(root, destination):
    root = Path(root).resolve(strict=True)
    destination = Path(destination).absolute()
    require(not destination.resolve().is_relative_to(root), "destination must be outside source")
    require(not destination.exists() and not destination.is_symlink(), "destination already exists")
    require(destination.parent.is_dir(), "destination parent missing")
    deployments = root / "deployments"
    catalog_path = locate(root, deployments, "estudos/catalog.json")
    catalog_bytes = catalog_path.read_bytes()
    catalog = parse(catalog_bytes)
    records = {}
    figures = {}
    temp = Path(tempfile.mkdtemp(prefix=".sinapses-stage-", dir=destination.parent))
    try:
        for name in ("articles", "media"):
            (temp / name).mkdir()
        def record(article, raw, source_path, source_kind, original_hash):
            ident = article.get("id")
            require(isinstance(ident, str) and ID.fullmatch(ident) and ident not in records,
                    "invalid or duplicate study id")
            require(type(article.get("revision")) is int and article["revision"] >= 1
                    and isinstance(article.get("publishedAt"), str) and article["publishedAt"]
                    and isinstance(article.get("sections"), list), "invalid published catalog entry")
            state = ("historical_excluded" if ident in EXCLUDED else
                     "sample_confirmed" if ident in CONFIRMED_SAMPLE else "pending_live_state")
            dest = temp / "articles" / (ident + ".json")
            dest.write_bytes(raw)
            records[ident] = {"id": ident, "revision": article["revision"], "state": state,
                              "file": str(dest.relative_to(temp)), "sha256": sha(raw),
                              "source": str(source_path.relative_to(root)),
                              "source_sha256": original_hash, "source_kind": source_kind}
            for fig in article.get("figures", []):
                fid, digest = fig.get("id"), fig.get("sha256")
                require(isinstance(fid, str) and fid and isinstance(digest, str)
                        and DIGEST.fullmatch(digest), "invalid figure metadata")
                key = ident + ":" + fid
                require(key not in figures, "duplicate figure")
                # Embedded catalog figure paths resolve relative to the catalog; external
                # studies use the containing file as their declared relative base.
                location = locate(root, source_path.parent, fig.get("src"))
                info = {"study": ident, "id": fid, "sha256": digest,
                        "source": str(location.relative_to(root)), "status": "missing"}
                if location.is_file():
                    data = location.read_bytes()
                    require(sha(data) == digest, "figure digest mismatch")
                    asset = temp / "media" / digest
                    if not asset.exists():
                        asset.write_bytes(data)
                    info.update(status="verified", file=str(asset.relative_to(temp)))
                figures[key] = info
        foundation_path = locate(root, deployments, "estudos-acervo/foundation.json")
        raw = foundation_path.read_bytes()
        foundation = parse(raw)
        require(foundation.get("id") == "EST-000", "missing foundation")
        record(foundation, raw, foundation_path, "original_json", sha(raw))
        for article in catalog.get("articles", []):
            record(article, canonical(article), catalog_path, "canonical_catalog_entry", sha(catalog_bytes))
        for item in catalog.get("externalArticles", []):
            src = locate(root, catalog_path.parent, item["src"])
            raw = src.read_bytes()
            require(sha(raw) == item["sha256"], "external article digest mismatch")
            article = parse(raw)
            require(article.get("id") == item["id"], "catalog id mismatch")
            record(article, raw, src, "original_json", item["sha256"])
        require(CONFIRMED_SAMPLE.issubset(records), "known sample incomplete")
        manifest = {"schema": 1, "purpose": "private_staging_not_publication",
                    "catalog_sha256": sha(catalog_bytes),
                    "articles": [records[k] for k in sorted(records)],
                    "figures": [figures[k] for k in sorted(figures)],
                    "counts": {"articles": len(records),
                               "sample_confirmed": sum(r["state"] == "sample_confirmed" for r in records.values()),
                               "historical_excluded": sum(r["state"] == "historical_excluded" for r in records.values()),
                               "pending_live_state": sum(r["state"] == "pending_live_state" for r in records.values()),
                               "figures_verified": sum(r["status"] == "verified" for r in figures.values()),
                               "figures_missing": sum(r["status"] == "missing" for r in figures.values())}}
        (temp / "manifest.json").write_bytes(canonical(manifest))
        temp.rename(destination)
        return manifest
    finally:
        if temp.exists():
            shutil.rmtree(temp)


if __name__ == "__main__":
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("source", type=Path)
    parser.add_argument("destination", type=Path)
    args = parser.parse_args()
    result = stage(args.source, args.destination)
    print(json.dumps(result["counts"], sort_keys=True))
    print("SINAPSES_ACERVO_STAGING=PASS")
