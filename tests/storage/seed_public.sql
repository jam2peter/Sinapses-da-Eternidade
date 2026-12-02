-- Synthetic QA only; migration account, not application workflow or editorial approval.
INSERT INTO sde_entities(id,kind,head_revision) VALUES
('10000000-0000-4000-8000-000000000001','node',1),
('10000000-0000-4000-8000-000000000002','reference',1),
('10000000-0000-4000-8000-000000000003','node',1);
SET @p='{"number":1,"type_id":"concept","title":"Synthetic approval fixture","epistemic":"hypothesis","grounding":"unverified","origin":"human","visibility":"public","approval":"approved","reviewer":"synthetic-test-only","references":[],"resources":[]}';
INSERT INTO sde_revisions VALUES ('10000000-0000-4000-8000-000000000001',1,'node','concept','public','approved',@p,SHA2(@p,256));
SET @p='{"number":1,"type_id":"book","title":"Synthetic private reference","epistemic":"textual_record","grounding":"unverified","origin":"human","visibility":"private","approval":"draft","references":[],"resources":[]}';
INSERT INTO sde_revisions VALUES ('10000000-0000-4000-8000-000000000002',1,'reference','book','private','draft',@p,SHA2(@p,256));
SET @p='{"number":1,"type_id":"concept","title":"Synthetic blocked public fixture","epistemic":"hypothesis","grounding":"unverified","origin":"human","visibility":"public","approval":"approved","reviewer":"synthetic-test-only","references":["10000000-0000-4000-8000-000000000002"],"resources":[]}';
INSERT INTO sde_revisions VALUES ('10000000-0000-4000-8000-000000000003',1,'node','concept','public','approved',@p,SHA2(@p,256));
INSERT INTO sde_dependencies VALUES ('10000000-0000-4000-8000-000000000003',1,'reference','10000000-0000-4000-8000-000000000002','reference');
