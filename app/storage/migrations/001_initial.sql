-- T18 initial independent development schema; apply to empty dedicated schema.
CREATE TABLE sde_schema_migrations (
  version_no INT UNSIGNED PRIMARY KEY,
  sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL
) ENGINE=InnoDB;
CREATE TABLE sde_types (
  kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  code VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY(kind,code)
) ENGINE=InnoDB;
CREATE TABLE sde_entities (
  id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  head_revision INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY entity_kind(id,kind)
) ENGINE=InnoDB;
CREATE TABLE sde_revisions (
  entity_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  revision_no INT UNSIGNED NOT NULL,
  kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  type_code VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  visibility VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'private',
  approval VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'draft',
  payload LONGTEXT NOT NULL,
  sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY(entity_id,revision_no),
  FOREIGN KEY(entity_id,kind) REFERENCES sde_entities(id,kind),
  FOREIGN KEY(kind,type_code) REFERENCES sde_types(kind,code),
  CHECK(revision_no > 0),
  CHECK(visibility IN ('private','public')),
  CHECK(approval IN ('draft','in_review','approved','rejected','revoked')),
  CHECK(JSON_VALID(payload))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE sde_dependencies (
  entity_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  revision_no INT UNSIGNED NOT NULL,
  role_code VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  target_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  target_kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY(entity_id,revision_no,role_code,target_id),
  FOREIGN KEY(entity_id,revision_no) REFERENCES sde_revisions(entity_id,revision_no),
  FOREIGN KEY(target_id,target_kind) REFERENCES sde_entities(id,kind),
  CHECK((role_code IN ('source','target','origin') AND target_kind='node')
      OR (role_code='reference' AND target_kind='reference')
      OR (role_code='resource' AND target_kind='resource'))
) ENGINE=InnoDB;
INSERT INTO sde_types(kind,code) VALUES
('node','concept'),('edge','analogy'),('reference','book'),('resource','file'),('window','question');
