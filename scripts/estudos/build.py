#!/usr/bin/env python3
"""Build the public study catalogue from explicitly approved private revisions."""
from __future__ import annotations

import argparse
import hashlib
import json
import re
from datetime import datetime
from pathlib import Path
from urllib.parse import urlsplit
from xml.etree import ElementTree as ET

ROOT = Path(__file__).resolve().parents[2]
KINDS = {"fonte", "tradicao", "analise", "hipotese"}
SLUG = re.compile(r"^[a-z0-9]+(?:-[a-z0-9]+)*$")
BASE_FILES = {"index.html", "app.json", "catalog.json", "health.json", "assets/app.js", "assets/model.js", "assets/style.css", "assets/mark.svg", "sw.js"}
MEDIA_UI_FILES = {"app.js", "style.css"}
READING_UI_FILES = {"app.js", "model.js"}
LIBRARY_UI_FILES = {"style.css"}
ARTICLE_FILES = {"EST-004": "../estudos-leitura/est-004.json", "EST-005": "../estudos-biblioteca/est-005.json", "EST-006": "../estudos-altar/est-006.json", "EST-007": "../estudos-calendario/est-007.json"}
NEW_ARTICLE_GROUPS = {
    "estudos-cosmos": range(8, 12),
    "estudos-praticas": range(12, 17),
    "estudos-saude": range(17, 20),
    "estudos-tradicoes": range(20, 25),
}
for package, numbers in NEW_ARTICLE_GROUPS.items():
    ARTICLE_FILES.update({f"EST-{n:03d}": f"../{package}/est-{n:03d}.json" for n in numbers})
ARTICLE_FILES["EST-008"] = "../estudos-cosmos/est-008-r2.json"
ARTICLE_FILES["EST-024"] = "../estudos-saude/est-024-r2.json"
FIGURE_FILES = {
    "../estudos-media/est-006-altar.svg": "../estudos-biblioteca/est-006-altar.svg",
    "../estudos-media/est-006-destinos.svg": "../estudos-altar/est-006-destinos.svg",
    "../estudos-media/est-006-consequencias.svg": "../estudos-altar/est-006-consequencias.svg",
    "../estudos-media/est-007-alimentos.svg": "../estudos-calendario/est-007-alimentos.svg",
    "../estudos-media/est-007-ciclo.svg": "../estudos-calendario/est-007-ciclo.svg",
    "../estudos-media/est-007-calendario.svg": "../estudos-biblioteca/est-007-calendario.svg",
}


def figure_redirects(articles: list[dict]) -> str:
    used = {f["src"] for a in articles for f in a.get("figures", [])}
    return "".join("Redirect 302 /apps/" + src.removeprefix("../") + " /apps/" + target.removeprefix("../") + "\n" for src, target in sorted(FIGURE_FILES.items()) if src in used)


def canonical(value: object) -> bytes:
    return json.dumps(value, ensure_ascii=False, sort_keys=True, separators=(",", ":")).encode("utf-8")


def digest(content: dict) -> str:
    return hashlib.sha256(canonical(content)).hexdigest()


def require(condition: bool, message: str) -> None:
    if not condition:
        raise ValueError(message)


def text(value: object, maximum: int = 20000) -> bool:
    return isinstance(value, str) and 0 < len(value.strip()) <= maximum


def validate(article: dict) -> None:
    require(isinstance(article, dict), "article_object_required")
    require(article.get("status") in {"draft", "published", "archived"}, "invalid_editorial_status")
    require(type(article.get("revision")) is int and article["revision"] > 0, "invalid_revision")
    c = article.get("content")
    require(isinstance(c, dict), "content_required")
    required = {"id", "slug", "title", "summary", "theme", "tags", "sections", "sources", "relations"}
    require(required <= set(c) <= required | {"figures"}, "unexpected_content_fields")
    require(isinstance(c["id"], str) and bool(re.fullmatch(r"EST-[0-9]{3,6}", c["id"])), "invalid_study_id")
    require(isinstance(c["slug"], str) and bool(SLUG.fullmatch(c["slug"])) and len(c["slug"]) <= 100, "invalid_slug")
    require(text(c["title"], 180) and text(c["summary"], 500), "invalid_title_or_summary")
    theme = c["theme"]
    require(isinstance(theme, dict) and isinstance(theme.get("id"), str) and bool(SLUG.fullmatch(theme["id"])) and text(theme.get("label"), 24), "invalid_theme")
    require(isinstance(c["tags"], list) and len(c["tags"]) <= 20 and all(text(t, 80) for t in c["tags"]), "invalid_tags")
    require(isinstance(c["sources"], list) and len(c["sources"]) > 0, "sources_required")
    source_ids = set()
    for source in c["sources"]:
        require(isinstance(source, dict) and text(source.get("id"), 24) and text(source.get("title"), 250), "invalid_source")
        require(source["id"] not in source_ids, "duplicate_source_id")
        source_ids.add(source["id"])
        url = urlsplit(source.get("url", ""))
        require(url.scheme == "https" and bool(url.hostname) and not url.username and not url.password, "invalid_source_url")
    figures = c.get("figures", [])
    require(isinstance(figures, list) and len(figures) <= 8, "invalid_figures")
    figure_ids, figure_paths = set(), set()
    for figure in figures:
        require(isinstance(figure, dict) and set(figure) == {"id", "title", "src", "sha256", "alt", "caption", "source_ids"}, "invalid_figure_fields")
        require(isinstance(figure["id"], str) and bool(SLUG.fullmatch(figure["id"])) and figure["id"] not in figure_ids, "invalid_figure_id")
        figure_ids.add(figure["id"])
        require(isinstance(figure["src"], str) and bool(re.fullmatch(r"(?:assets/figures/|\.\./estudos-media/|\.\./estudos-cosmos/)[a-z0-9]+(?:-[a-z0-9]+)*\.(?:svg|png|jpg|webp)", figure["src"])) and figure["src"] not in figure_paths, "invalid_figure_path")
        figure_paths.add(figure["src"])
        require(isinstance(figure["sha256"], str) and bool(re.fullmatch(r"[a-f0-9]{64}", figure["sha256"])), "invalid_figure_digest")
        require(text(figure["title"], 180) and text(figure["alt"], 1500) and text(figure["caption"], 2000), "invalid_figure_text")
        require(isinstance(figure["source_ids"], list) and len(figure["source_ids"]) > 0 and all(r in source_ids for r in figure["source_ids"]), "invalid_figure_source")
    require(isinstance(c["sections"], list) and 0 < len(c["sections"]) <= 100, "sections_required")
    for section in c["sections"]:
        require(isinstance(section, dict) and text(section.get("title"), 180) and section.get("kind") in KINDS, "invalid_section")
        require(isinstance(section.get("paragraphs"), list) and all(text(p) for p in section["paragraphs"]), "invalid_paragraphs")
        require(isinstance(section.get("bullets", []), list) and all(text(p) for p in section.get("bullets", [])), "invalid_bullets")
        refs = section.get("source_ids", [])
        require(isinstance(refs, list) and all(r in source_ids for r in refs), "invalid_section_source")
        require(section["kind"] not in {"fonte", "tradicao"} or bool(refs), "source_required_for_claim")
    require(isinstance(c["relations"], list), "invalid_relations")
    for relation in c["relations"]:
        require(isinstance(relation, dict) and relation.get("kind") in {"documentada", "hipotese"} and text(relation.get("label"), 500), "invalid_relation")
        require(isinstance(relation.get("target_id"), str) and bool(re.fullmatch(r"EST-[0-9]{3,6}", relation["target_id"])), "invalid_relation_target")
        refs = relation.get("source_ids", [])
        require(isinstance(refs, list) and all(r in source_ids for r in refs), "invalid_relation_source")
        require(relation["kind"] != "documentada" or bool(refs), "evidence_required_for_documented_relation")


def verify_figures(content: dict, asset_root: Path) -> None:
    for figure in content.get("figures", []):
        stored_src = FIGURE_FILES.get(figure["src"], figure["src"])
        path = asset_root / stored_src
        require(path.is_file() and not any(p.is_symlink() for p in [path, *path.parents]), "figure_file_required:" + figure["src"])
        expected_root = asset_root.parent / stored_src.split("/")[1] if stored_src.startswith("../") else asset_root
        require(path.resolve().is_relative_to(expected_root.resolve()), "figure_outside_public_root")
        payload = path.read_bytes()
        require(hashlib.sha256(payload).hexdigest() == figure["sha256"], "figure_bytes_changed:" + figure["src"])
        if path.suffix == ".svg":
            require(b"<!DOCTYPE" not in payload.upper() and b"<!ENTITY" not in payload.upper(), "unsafe_figure_svg")
            doc = ET.fromstring(payload)
            require(doc.tag == "{http://www.w3.org/2000/svg}svg", "invalid_figure_svg")
            for node in doc.iter():
                require(node.tag.rsplit("}", 1)[-1].lower() not in {"script", "foreignobject", "iframe", "image", "use", "animate", "set"}, "unsafe_figure_svg")
                for key, value in node.attrib.items():
                    attr = key.rsplit("}", 1)[-1].lower()
                    require(not attr.startswith("on") and attr not in {"href", "src"}, "unsafe_figure_svg")
                    require(not re.search(r"url\(\s*['\"]?(?!#)|@import", value, re.I), "unsafe_figure_svg")
                if node.tag.rsplit("}", 1)[-1] == "style":
                    require(not re.search(r"url\(|@import|expression\(", node.text or "", re.I), "unsafe_figure_svg")


def compile_catalog(source: Path, asset_root: Path | None = None) -> tuple[dict, dict]:
    asset_root = asset_root or ROOT / "deployments/estudos"
    approvals = json.loads((source / "approvals.json").read_text(encoding="utf-8"))
    require(isinstance(approvals, list), "approval_list_required")
    by_key = {}
    for approval in approvals:
        require(isinstance(approval, dict), "invalid_approval")
        key = (approval.get("article_id"), approval.get("revision"))
        require(key not in by_key, "duplicate_approval")
        by_key[key] = approval
    articles, ids, slugs = [], set(), set()
    files = sorted((source / "articles").glob("*.json"))
    for path in files:
        require(not path.is_symlink(), "symlink_not_allowed")
        article = json.loads(path.read_text(encoding="utf-8"))
        validate(article)
        c = article["content"]
        require(c["id"] not in ids and c["slug"] not in slugs, "duplicate_article")
        ids.add(c["id"]); slugs.add(c["slug"])
        if article["status"] != "published":
            continue
        approval = by_key.get((c["id"], article["revision"]))
        require(approval is not None, "explicit_approval_required:" + c["id"])
        require(approval.get("action") == "publish" and approval.get("approved_by") == "jam2peter", "owner_approval_required")
        require(approval.get("content_sha256") == digest(c), "approved_revision_changed:" + c["id"])
        evidence = approval.get("evidence", {})
        require(isinstance(evidence, dict) and evidence.get("channel") == "chatgpt" and text(evidence.get("request_reference"), 1000) and text(evidence.get("quote"), 5000), "approval_evidence_required")
        approved_at = approval.get("approved_at", "")
        require(isinstance(approved_at, str), "approval_date_required")
        when = datetime.fromisoformat(approved_at.replace("Z", "+00:00"))
        require(when.tzinfo is not None, "approval_timezone_required")
        verify_figures(c, asset_root)
        words = sum(len(p.split()) for s in c["sections"] for p in s["paragraphs"] + s.get("bullets", []))
        articles.append({**c, "revision": article["revision"], "publishedAt": approved_at, "readingMinutes": max(1, (words + 199) // 200)})
    published_ids = {a["id"] for a in articles}
    theme_labels = {}
    for article in articles:
        theme = article["theme"]
        require(theme["id"] not in theme_labels or theme_labels[theme["id"]] == theme["label"], "inconsistent_theme_label")
        theme_labels[theme["id"]] = theme["label"]
        seen = set()
        for relation in article["relations"]:
            require(relation["target_id"] in published_ids and relation["target_id"] != article["id"], "relation_target_must_be_published")
            require(relation["target_id"] not in seen, "duplicate_relation")
            seen.add(relation["target_id"])
    articles.sort(key=lambda a: (a["publishedAt"], a["id"]), reverse=True)
    revision = digest({"articles": articles})
    catalogue = {"schemaVersion": 1, "author": "Jam Peter Martins", "revision": revision, "articles": articles}
    health = {"status": "ok", "app_id": "estudos", "version": "1.10.0", "published_count": len(articles), "catalog_revision": revision, "per_article_approval": True}
    return catalogue, health


def render(source: Path, output: Path, check: bool = False) -> tuple[dict, dict]:
    catalogue, health = compile_catalog(source, output)
    public_catalogue = {**catalogue, "articles": []}
    external = []
    table_headers = {}
    outputs = {}
    for article in catalogue["articles"]:
        filename = ARTICLE_FILES.get(article["id"])
        if filename:
            reviewed = json.loads((source / "articles" / (article["id"] + ".json")).read_text(encoding="utf-8"))
            article_headers = {}
            for index, headers in reviewed.get("editorial", {}).get("table_headers", {}).items():
                section = article["sections"][int(index)]
                require(isinstance(headers, list) and all(text(h, 100) for h in headers), "invalid_table_headers")
                require(all(len(row.split(" | ")) == len(headers) for row in section.get("bullets", [])), "invalid_table_columns")
                article_headers[section["title"]] = headers
            public_article = article
            if article["id"] not in {"EST-004", "EST-005"}:
                public_article = {**article, "tableHeaders": article_headers}
            else:
                table_headers.update(article_headers)
            payload = json.dumps(public_article, ensure_ascii=False, separators=(",", ":")) + "\n"
            outputs[output / filename] = payload
            external.append({"id": article["id"], "src": filename, "sha256": hashlib.sha256(payload.encode("utf-8")).hexdigest()})
        else:
            public_catalogue["articles"].append(article)
    if external:
        public_catalogue["externalArticles"] = external
    if table_headers:
        public_catalogue["tableHeaders"] = table_headers
    outputs[output / "catalog.json"] = json.dumps(public_catalogue, ensure_ascii=False, separators=(",", ":")) + "\n"
    outputs[output / "health.json"] = json.dumps(health, ensure_ascii=False, indent=2) + "\n"
    redirects = figure_redirects(catalogue["articles"])
    if redirects:
        outputs[output.parent / "estudos-media/.htaccess"] = redirects
    for target, payload in outputs.items():
        if check:
            require(target.is_file() and target.read_text(encoding="utf-8") == payload, "public_output_stale:" + target.name)
        else:
            target.parent.mkdir(parents=True, exist_ok=True)
            target.write_text(payload, encoding="utf-8")
    return catalogue, health


def main() -> None:
    parser = argparse.ArgumentParser()
    parser.add_argument("--check", action="store_true")
    parser.add_argument("--digest", type=Path, help="Print the exact review digest; does not approve or publish")
    args = parser.parse_args()
    if args.digest:
        article = json.loads(args.digest.read_text(encoding="utf-8")); validate(article)
        print(article["content"]["id"] + " revision=" + str(article["revision"]) + " sha256=" + digest(article["content"]))
        return
    catalogue, _ = render(ROOT / "studies/estudos", ROOT / "deployments/estudos", args.check)
    import sys
    sys.path.insert(0, str(ROOT))
    from scripts.estudos.roadmap import render_roadmap
    render_roadmap(ROOT / 'studies/estudos', ROOT / 'deployments/estudos-mapa/topics.json', catalogue, args.check)
    roadmap_actual = {p.relative_to(ROOT / 'deployments/estudos-mapa').as_posix() for p in (ROOT / 'deployments/estudos-mapa').rglob('*') if p.is_file()}
    require(roadmap_actual == {'topics.json','atlas.js','atlas-model.js','atlas.css','leitor.js','leitor.css'}, 'unexpected_roadmap_files')
    allowed = BASE_FILES | {f["src"] for a in catalogue["articles"] for f in a.get("figures", []) if f["src"].startswith("assets/")}
    actual = {p.relative_to(ROOT / "deployments/estudos").as_posix() for p in (ROOT / "deployments/estudos").rglob("*") if p.is_file()}
    require(actual == allowed, "unexpected_public_files:" + str(sorted(actual ^ allowed)))
    media_root = ROOT / "deployments/estudos-media"
    media_allowed = MEDIA_UI_FILES | {f["src"].removeprefix("../estudos-media/") for a in catalogue["articles"] for f in a.get("figures", []) if f["src"].startswith("../estudos-media/") and f["src"] not in FIGURE_FILES}
    if figure_redirects(catalogue["articles"]):
        media_allowed.add(".htaccess")
    media_actual = {p.relative_to(media_root).as_posix() for p in media_root.rglob("*") if p.is_file()}
    require(media_actual == media_allowed, "unexpected_media_files:" + str(sorted(media_actual ^ media_allowed)))
    reading_root = ROOT / "deployments/estudos-leitura"
    reading_allowed = READING_UI_FILES | {Path(ARTICLE_FILES[a["id"]]).name for a in catalogue["articles"] if ARTICLE_FILES.get(a["id"], "").startswith("../estudos-leitura/")}
    reading_actual = {p.relative_to(reading_root).as_posix() for p in reading_root.rglob("*") if p.is_file()}
    require(reading_actual == reading_allowed, "unexpected_reading_files:" + str(sorted(reading_actual ^ reading_allowed)))
    library_root = ROOT / "deployments/estudos-biblioteca"
    library_allowed = LIBRARY_UI_FILES | {Path(ARTICLE_FILES[a["id"]]).name for a in catalogue["articles"] if ARTICLE_FILES.get(a["id"], "").startswith("../estudos-biblioteca/")}
    library_allowed |= {Path(FIGURE_FILES[f["src"]]).name for a in catalogue["articles"] for f in a.get("figures", []) if FIGURE_FILES.get(f["src"], "").startswith("../estudos-biblioteca/")}
    library_actual = {p.relative_to(library_root).as_posix() for p in library_root.rglob("*") if p.is_file()}
    require(library_actual == library_allowed, "unexpected_library_files:" + str(sorted(library_actual ^ library_allowed)))
    altar_root = ROOT / "deployments/estudos-altar"
    altar_allowed = {Path(FIGURE_FILES[f["src"]]).name for a in catalogue["articles"] for f in a.get("figures", []) if FIGURE_FILES.get(f["src"], "").startswith("../estudos-altar/")}
    altar_allowed |= {Path(ARTICLE_FILES[a["id"]]).name for a in catalogue["articles"] if ARTICLE_FILES.get(a["id"], "").startswith("../estudos-altar/")}
    altar_actual = {p.relative_to(altar_root).as_posix() for p in altar_root.rglob("*") if p.is_file()}
    require(altar_actual == altar_allowed, "unexpected_altar_files:" + str(sorted(altar_actual ^ altar_allowed)))
    calendar_root = ROOT / "deployments/estudos-calendario"
    calendar_allowed = {"identidade.css"} | {Path(FIGURE_FILES[f["src"]]).name for a in catalogue["articles"] for f in a.get("figures", []) if FIGURE_FILES.get(f["src"], "").startswith("../estudos-calendario/")}
    calendar_allowed |= {Path(ARTICLE_FILES[a["id"]]).name for a in catalogue["articles"] if ARTICLE_FILES.get(a["id"], "").startswith("../estudos-calendario/")}
    calendar_actual = {p.relative_to(calendar_root).as_posix() for p in calendar_root.rglob("*") if p.is_file()}
    require(calendar_actual == calendar_allowed, "unexpected_calendar_files:" + str(sorted(calendar_actual ^ calendar_allowed)))
    for package in NEW_ARTICLE_GROUPS:
        package_root = ROOT / 'deployments' / package
        expected = {Path(ARTICLE_FILES[a['id']]).name for a in catalogue['articles'] if ARTICLE_FILES.get(a['id'], '').startswith('../' + package + '/')}
        expected |= {Path(f['src']).name for a in catalogue['articles'] for f in a.get('figures', []) if f['src'].startswith('../' + package + '/')}
        if package == 'estudos-cosmos':
            archive = json.loads((ROOT / 'studies/estudos/history/creation-r1-manifest.json').read_text(encoding='utf-8'))
            for rel, checksum in archive['publicLegacy'].items():
                require(rel in {'estudos-cosmos/est-008.json', 'estudos-cosmos/est-009.json'}, 'invalid_legacy_path')
                old_path = ROOT / 'deployments' / rel
                require(old_path.is_file() and hashlib.sha256(old_path.read_bytes()).hexdigest() == checksum, 'legacy_study_changed')
                expected.add(old_path.name)
        if package == 'estudos-tradicoes':
            archive = json.loads((ROOT / 'studies/estudos/history/fall-r1-manifest.json').read_text(encoding='utf-8'))
            for rel, checksum in archive['publicLegacy'].items():
                require(rel == 'estudos-tradicoes/est-024.json', 'invalid_legacy_path')
                old_path = ROOT / 'deployments' / rel
                require(old_path.is_file() and hashlib.sha256(old_path.read_bytes()).hexdigest() == checksum, 'legacy_study_changed')
                expected.add(old_path.name)
        actual = {p.relative_to(package_root).as_posix() for p in package_root.rglob('*') if p.is_file()}
        require(actual == expected, 'unexpected_article_package_files:' + package + ':' + str(sorted(actual ^ expected)))
    print("STUDY_APPROVAL_GUARD=PASS PUBLISHED=" + str(len(catalogue["articles"])))


if __name__ == "__main__":
    main()
