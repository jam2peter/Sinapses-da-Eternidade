"""Synthetic tests for the preliminary, storage-independent graph contract."""
import copy
import sys
import unittest
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parents[2] / "experiments" / "ontology"))
from contract import ContractError, validate, public_projection, validate_transition


def fixture():
    def entity(i, kind, type_id, **fields):
        return {"id": f"00000000-0000-4000-8000-{i:012d}", "kind": kind,
                "revisions": [{"number": 1, "type_id": type_id, "title": "Synthetic fixture",
                               "visibility": "public", "approval": "approved",
                               "epistemic": "hypothesis", "grounding": "unverified",
                               "origin": "human", "reviewer": "fixture-reviewer", **fields}]}
    a = entity(1, "node", "concept", title="עברית — conceito A")
    b = entity(2, "node", "concept")
    c = entity(3, "node", "concept", visibility="private")
    d = entity(4, "node", "concept")
    source = entity(5, "reference", "book")
    asset = entity(6, "resource", "file", sha256="a" * 64)
    e = entity(7, "edge", "analogy", source=a["id"], target=b["id"],
               justification="Synthetic analogy", direction="directed",
               references=[source["id"]], resources=[asset["id"]])
    hidden = entity(8, "edge", "analogy", source=b["id"], target=c["id"],
                    justification="Private route", direction="directed")
    beyond = entity(9, "edge", "analogy", source=c["id"], target=d["id"],
                    justification="Beyond private node", direction="directed")
    w = entity(10, "window", "question", origins=[a["id"]],
               question="Synthetic question?", references=[source["id"]])
    return {"version": 1, "types": {"node": ["concept"], "edge": ["analogy"],
                                  "reference": ["book"], "resource": ["file"],
                                  "window": ["question"]},
            "entities": [a,b,c,d,source,asset,e,hidden,beyond,w]}


class KnowledgeContractTests(unittest.TestCase):
    def setUp(self):
        self.data = fixture()

    def rev(self, index):
        return self.data["entities"][index]["revisions"][0]

    def invalid(self):
        with self.assertRaises(ContractError):
            validate(self.data)

    def test_valid_graph_and_hebrew(self):
        validate(self.data)
        self.assertIn("עברית", self.rev(0)["title"])

    def test_configurable_type(self):
        self.data["types"]["node"].append("custom_type")
        self.rev(0)["type_id"] = "custom_type"
        validate(self.data)

    def test_duplicate_identity(self):
        self.data["entities"][1]["id"] = self.data["entities"][0]["id"]
        self.invalid()

    def test_orphan_edge(self):
        self.rev(6)["target"] = "00000000-0000-4000-8000-999999999999"
        self.invalid()

    def test_wrong_kind_reference(self):
        self.rev(6)["references"] = [self.data["entities"][0]["id"]]
        self.invalid()

    def test_revision_sequence(self):
        self.rev(0)["number"] = 2
        self.invalid()

    def test_epistemic_not_approval(self):
        self.rev(0)["epistemic"] = "approved"
        self.invalid()

    def test_ai_cannot_autoapprove(self):
        self.rev(0)["origin"] = "ai"
        self.rev(0)["reviewer"] = ""
        self.invalid()

    def test_private_path_is_not_expanded(self):
        out = public_projection(self.data, self.data["entities"][0]["id"], 3)
        self.assertEqual(set(out["nodes"]), {self.data["entities"][0]["id"], self.data["entities"][1]["id"]})
        self.assertEqual(out["edges"], [self.data["entities"][6]["id"]])
        self.assertEqual(public_projection(self.data, self.data["entities"][2]["id"], 3), {"nodes": [], "edges": []})

    def test_private_reference_hides_edge(self):
        self.rev(4)["visibility"] = "private"
        out = public_projection(self.data, self.data["entities"][0]["id"], 3)
        self.assertEqual(out["edges"], [])
        self.assertEqual(out["nodes"], [self.data["entities"][0]["id"]])

    def test_draft_edge_hidden(self):
        self.rev(6)["approval"] = "draft"
        self.assertEqual(public_projection(self.data, self.data["entities"][0]["id"], 3)["edges"], [])

    def test_no_history_rewrite_or_deletion(self):
        previous = copy.deepcopy(self.data)
        self.rev(0)["title"] = "Changed historical record"
        with self.assertRaises(ContractError):
            validate_transition(previous, self.data)
        self.data = copy.deepcopy(previous)
        self.data["entities"].pop()
        with self.assertRaises(ContractError):
            validate_transition(previous, self.data)

    def test_append_revision_and_refutation(self):
        previous = copy.deepcopy(self.data)
        next_rev = copy.deepcopy(self.rev(0))
        next_rev.update(number=2, epistemic="refuted", grounding="contradicted", approval="draft")
        self.data["entities"][0]["revisions"].append(next_rev)
        validate_transition(previous, self.data)
        self.assertEqual(public_projection(self.data, self.data["entities"][0]["id"], 3)["nodes"], [])

    def test_invalid_hash(self):
        self.rev(5)["sha256"] = "not-a-hash"
        self.invalid()

    def test_window_requires_origin(self):
        self.rev(9)["origins"] = []
        self.invalid()

    def test_shared_resource(self):
        self.rev(0)["resources"] = [self.data["entities"][5]["id"]]
        validate(self.data)

if __name__ == "__main__":
    unittest.main()
