-- F01 experimental schema. Run only on the disposable sinapses_pilot database.
-- No production migration. No CREATE DATABASE, GRANT, or DROP.
CREATE TABLE pilot_nodes (
  id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  kind VARCHAR(64) NOT NULL,
  title VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  epistemic VARCHAR(64) NOT NULL,
  visibility ENUM('private','public') NOT NULL DEFAULT 'private',
  revision INT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pilot_edges (
  id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  source_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  target_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  kind VARCHAR(64) NOT NULL,
  justification TEXT NOT NULL,
  epistemic VARCHAR(64) NOT NULL,
  visibility ENUM('private','public') NOT NULL DEFAULT 'private',
  revision INT UNSIGNED NOT NULL DEFAULT 1,
  FOREIGN KEY (source_id) REFERENCES pilot_nodes(id),
  FOREIGN KEY (target_id) REFERENCES pilot_nodes(id),
  INDEX pilot_edge_out (source_id, visibility, target_id),
  INDEX pilot_edge_in (target_id, visibility, source_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pilot_references (
  id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  doi VARCHAR(255),
  url TEXT,
  visibility ENUM('private','public') NOT NULL DEFAULT 'private'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pilot_resources (
  id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin UNIQUE,
  media_type VARCHAR(128) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  external_url TEXT,
  visibility ENUM('private','public') NOT NULL DEFAULT 'private'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pilot_node_refs (
  node_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  ref_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  locator VARCHAR(255) NOT NULL,
  PRIMARY KEY (node_id,ref_id,locator),
  FOREIGN KEY (node_id) REFERENCES pilot_nodes(id),
  FOREIGN KEY (ref_id) REFERENCES pilot_references(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pilot_edge_refs (
  edge_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  ref_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  locator VARCHAR(255) NOT NULL,
  PRIMARY KEY (edge_id,ref_id,locator),
  FOREIGN KEY (edge_id) REFERENCES pilot_edges(id),
  FOREIGN KEY (ref_id) REFERENCES pilot_references(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pilot_node_resources (
  node_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  resource_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY (node_id,resource_id),
  FOREIGN KEY (node_id) REFERENCES pilot_nodes(id),
  FOREIGN KEY (resource_id) REFERENCES pilot_resources(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE pilot_edge_resources (
  edge_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  resource_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY (edge_id,resource_id),
  FOREIGN KEY (edge_id) REFERENCES pilot_edges(id),
  FOREIGN KEY (resource_id) REFERENCES pilot_resources(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
