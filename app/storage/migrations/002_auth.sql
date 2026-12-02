-- Migration 002: local application authentication; no initial password in SQL.
CREATE TABLE sde_users (
 username VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
 role_code VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 password_hash VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 must_change TINYINT UNSIGNED NOT NULL DEFAULT 1,
 temporary_until BIGINT UNSIGNED NOT NULL,
 password_version INT UNSIGNED NOT NULL DEFAULT 1,
 failed_attempts INT UNSIGNED NOT NULL DEFAULT 0,
 locked_until BIGINT UNSIGNED NOT NULL DEFAULT 0,
 CHECK(role_code IN ('admin')),
 CHECK(must_change IN (0,1))
) ENGINE=InnoDB;
CREATE TABLE sde_auth_sessions (
 token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
 username VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
 password_version INT UNSIGNED NOT NULL,
 expires_at BIGINT UNSIGNED NOT NULL,
 FOREIGN KEY(username) REFERENCES sde_users(username),
 KEY session_user(username)
) ENGINE=InnoDB;
