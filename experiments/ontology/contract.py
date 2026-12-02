"""Preliminary Sinapses logical contract, independent of storage.

Synthetic/offline validation only. Not an authentication service or production API.
"""
import re
from collections import defaultdict
from uuid import UUID

KINDS = {"node", "edge", "reference", "resource", "window"}
EPISTEMIC = {
    "metaphysical_foundation", "textual_record", "historical_record",
    "established_science", "experimental_evidence", "logical_deduction",
    "interpretation", "structural_analogy", "hypothesis", "speculation",
    "open_question", "contested", "refuted",
}
GROUNDING = {"unverified", "partial", "supported", "contradicted"}
APPROVAL = {"draft", "in_review", "approved", "rejected", "revoked"}
VISIBILITY = {"private", "public"}
ORIGIN = {"human", "ai", "import"}
TYPE_CODE = re.compile(r"[a-z][a-z0-9_]{0,63}")
SHA256 = re.compile(r"[0-9a-f]{64}")


class ContractError(ValueError):
    pass


def require(ok, code):
    if not ok:
        raise ContractError(code)


def nonempty(value):
    return isinstance(value, str) and bool(value.strip())


def identifier(value):
    if not isinstance(value, str):
        return False
    try:
        return str(UUID(value)) == value
    except ValueError:
        return False


def id_list(value):
    return (isinstance(value, list) and all(identifier(x) for x in value)
            and len(set(value)) == len(value))


def dependencies(entity, revision):
    """Typed dependencies of one revision, including provenance links."""
    result = [(x, "reference") for x in revision.get("references", [])]
    result += [(x, "resource") for x in revision.get("resources", [])]
    if entity["kind"] == "edge":
        result += [(revision["source"], "node"), (revision["target"], "node")]
    if entity["kind"] == "window":
        result += [(x, "node") for x in revision["origins"]]
    return result


def validate(document):
    require(isinstance(document, dict) and type(document.get("version")) is int
            and document["version"] == 1, "INVALID_CONTRACT_VERSION")
    types = document.get("types")
    require(isinstance(types, dict) and set(types) == KINDS, "INVALID_TYPE_REGISTRY")
    for entries in types.values():
        require(isinstance(entries, list) and bool(entries)
                and all(isinstance(x, str) and TYPE_CODE.fullmatch(x) for x in entries)
                and len(set(entries)) == len(entries), "INVALID_TYPE_CODES")
    entities = document.get("entities")
    require(isinstance(entities, list), "INVALID_ENTITIES")
    by_id = {}
    for entity in entities:
        require(isinstance(entity, dict), "INVALID_ENTITY")
        eid, kind = entity.get("id"), entity.get("kind")
        require(identifier(eid), "INVALID_ID")
        require(isinstance(kind, str) and kind in KINDS, "INVALID_KIND")
        require(eid not in by_id, "DUPLICATE_ID")
        by_id[eid] = entity
        revisions = entity.get("revisions")
        require(isinstance(revisions, list) and bool(revisions), "MISSING_REVISIONS")
        for number, revision in enumerate(revisions, 1):
            require(isinstance(revision, dict), "INVALID_REVISION")
            require(type(revision.get("number")) is int and revision["number"] == number,
                    "INVALID_REVISION_SEQUENCE")
            require(revision.get("type_id") in types[kind], "UNKNOWN_TYPE")
            require(nonempty(revision.get("title")), "MISSING_TITLE")
            for key, allowed in (("epistemic", EPISTEMIC), ("grounding", GROUNDING),
                                 ("approval", APPROVAL), ("visibility", VISIBILITY),
                                 ("origin", ORIGIN)):
                value = revision.get(key)
                require(isinstance(value, str) and value in allowed, "INVALID_" + key.upper())
            # Metadata check only. An authenticated review event must be
            # enforced by the real API; a reviewer string is not proof.
            if revision["approval"] == "approved":
                require(nonempty(revision.get("reviewer")), "APPROVAL_REQUIRES_REVIEWER")
            for key in ("references", "resources"):
                require(id_list(revision.get(key, [])), "INVALID_" + key.upper())
            if kind == "edge":
                require(identifier(revision.get("source")) and identifier(revision.get("target")),
                        "INVALID_EDGE_ENDPOINTS")
                require(revision["source"] != revision["target"], "SELF_EDGE_NOT_SUPPORTED")
                require(revision.get("direction") in ("directed", "symmetric"), "INVALID_DIRECTION")
                require(nonempty(revision.get("justification")), "MISSING_JUSTIFICATION")
            if kind == "resource" and "sha256" in revision:
                digest = revision["sha256"]
                require(isinstance(digest, str) and SHA256.fullmatch(digest), "INVALID_SHA256")
            if kind == "window":
                require(id_list(revision.get("origins")) and bool(revision["origins"]),
                        "MISSING_WINDOW_ORIGINS")
                require(nonempty(revision.get("question")), "MISSING_QUESTION")
    for entity in entities:
        for revision in entity["revisions"]:
            for target, kind in dependencies(entity, revision):
                require(target in by_id and by_id[target]["kind"] == kind,
                        "MISSING_OR_WRONG_KIND_DEPENDENCY")
    return by_id


def validate_transition(previous, current):
    """Compare snapshots: IDs/kinds and historical revisions are append-only."""
    before, after = validate(previous), validate(current)
    for eid, old in before.items():
        require(eid in after, "HISTORICAL_ENTITY_REMOVED")
        new = after[eid]
        require(old["kind"] == new["kind"], "ENTITY_KIND_CHANGED")
        revisions = old["revisions"]
        require(new["revisions"][:len(revisions)] == revisions, "HISTORY_REWRITTEN")
    return after


def public_projection(document, root, depth=3):
    """Return IDs only; conservative public neighborhood, not an ACL engine."""
    require(type(depth) is int and 0 <= depth <= 3, "INVALID_DEPTH")
    by_id = validate(document)
    revisions = {eid: e["revisions"][-1] for eid, e in by_id.items()}
    eligible = {eid for eid, r in revisions.items()
                if r["visibility"] == "public" and r["approval"] == "approved"}
    # Fixed point: no entity depending on a private, draft or revoked entity
    # is eligible. Apply before traversal, not merely before serialization.
    while True:
        excluded = {eid for eid in eligible
                    if any(target not in eligible for target, _ in dependencies(by_id[eid], revisions[eid]))}
        if not excluded:
            break
        eligible -= excluded
    if root not in eligible or by_id[root]["kind"] != "node":
        return {"nodes": [], "edges": []}
    adjacent = defaultdict(list)
    for eid in sorted(eligible):
        if by_id[eid]["kind"] != "edge":
            continue
        rev = revisions[eid]
        adjacent[rev["source"]].append((rev["target"], eid))
        if rev["direction"] == "symmetric":
            adjacent[rev["target"]].append((rev["source"], eid))
    seen, traversed, frontier = {root}, set(), {root}
    for _ in range(depth):
        following = set()
        for node in sorted(frontier):
            for target, eid in adjacent[node]:
                traversed.add(eid)
                if target not in seen:
                    following.add(target)
        seen |= following
        frontier = following
        if not frontier:
            break
    return {"nodes": sorted(seen), "edges": sorted(traversed)}
