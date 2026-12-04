<?php
declare(strict_types=1);
namespace Sinapses\Manager;
use PDO;
use RuntimeException;
use Throwable;

/** Internal fixed migration. No HTTP endpoint; caller must authorize DDL and validate the vault. */
final class SchemaV1 {
    private const TABLES=['sinapses_schema_migrations','sinapses_types','sinapses_entities','sinapses_revisions','sinapses_dependencies'];
    private const COLUMNS=[
        'sinapses_schema_migrations'=>['version_no','sha256'],
        'sinapses_types'=>['kind','code'],
        'sinapses_entities'=>['id','kind','head_revision'],
        'sinapses_revisions'=>['entity_id','revision_no','kind','type_code','visibility','approval','payload','sha256'],
        'sinapses_dependencies'=>['entity_id','revision_no','role_code','target_id','target_kind']
    ];
    private const SQL=<<<'SQL'
CREATE TABLE sinapses_schema_migrations (
  version_no INT UNSIGNED PRIMARY KEY,
  sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL
) ENGINE=InnoDB;
CREATE TABLE sinapses_types (
  kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  code VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY(kind,code)
) ENGINE=InnoDB;
CREATE TABLE sinapses_entities (
  id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  head_revision INT UNSIGNED NOT NULL DEFAULT 0,
  UNIQUE KEY entity_kind(id,kind)
) ENGINE=InnoDB;
CREATE TABLE sinapses_revisions (
  entity_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  revision_no INT UNSIGNED NOT NULL,
  kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  type_code VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  visibility VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'private',
  approval VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL DEFAULT 'draft',
  payload LONGTEXT NOT NULL,
  sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY(entity_id,revision_no),
  FOREIGN KEY(entity_id,kind) REFERENCES sinapses_entities(id,kind),
  FOREIGN KEY(kind,type_code) REFERENCES sinapses_types(kind,code),
  CHECK(revision_no > 0),
  CHECK(visibility IN ('private','public')),
  CHECK(approval IN ('draft','in_review','approved','rejected','revoked')),
  CHECK(JSON_VALID(payload))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE sinapses_dependencies (
  entity_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  revision_no INT UNSIGNED NOT NULL,
  role_code VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  target_id CHAR(36) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  target_kind VARCHAR(16) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY(entity_id,revision_no,role_code,target_id),
  FOREIGN KEY(entity_id,revision_no) REFERENCES sinapses_revisions(entity_id,revision_no),
  FOREIGN KEY(target_id,target_kind) REFERENCES sinapses_entities(id,kind),
  CHECK((role_code IN ('source','target','origin') AND target_kind='node')
      OR (role_code='reference' AND target_kind='reference')
      OR (role_code='resource' AND target_kind='resource'))
) ENGINE=InnoDB;
INSERT INTO sinapses_types(kind,code) VALUES
('node','concept'),('edge','analogy'),('reference','book'),('resource','file'),('window','question');
SQL;
    private static function need(bool $ok,string $code):void{if(!$ok)throw new RuntimeException($code);}
    private static function rows(PDO $db,string $sql,array $params=[]):array{$q=$db->prepare($sql);$q->execute($params);return $q->fetchAll(PDO::FETCH_ASSOC);}
    private static function database(PDO $db):string{
        $name=$db->query('SELECT DATABASE()')->fetchColumn();
        self::need(is_string($name)&&preg_match('/^[a-zA-Z0-9_$-]{1,64}$/D',$name)===1&&(string)$db->query('SELECT 1')->fetchColumn()==='1','DATABASE_IDENTITY');
        return $name;
    }
    public static function checksum():string{return hash('sha256',self::SQL);}
    /**
     * Read-only runtime gate. Validates the installed schema and migration
     * ledger without acquiring a DDL lock, creating tables or using Wiki data.
     * Credentials and privileges must be checked by the trusted Manager first.
     */
    public static function inspect(PDO $db,string $expectedDatabase):string{
        self::need(!$db->inTransaction(),'INSPECTION_TRANSACTION_ACTIVE');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
        self::need(hash_equals($expectedDatabase,self::database($db)),'DATABASE_MISMATCH');
        $present=self::present($db);
        self::need($present!==[],'SCHEMA_NOT_INSTALLED');
        self::verify($db,$present);
        $rows=self::rows($db,'SELECT version_no,sha256 FROM sinapses_schema_migrations');
        self::need(count($rows)===1&&(int)$rows[0]['version_no']===1&&
            is_string($rows[0]['sha256'])&&hash_equals(self::checksum(),$rows[0]['sha256']),
            'MIGRATION_LEDGER_MISMATCH');
        return 'verified';
    }
    private static function present(PDO $db):array{
        $rows=self::rows($db,'SELECT TABLE_NAME, TABLE_TYPE, ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()');
        $out=[];
        foreach($rows as $r)if(in_array($r['TABLE_NAME'],self::TABLES,true))$out[$r['TABLE_NAME']]=$r;
        return $out;
    }
    private static function verify(PDO $db,array $present):void{
        self::need(count($present)===count(self::TABLES),'PARTIAL_SCHEMA');
        foreach(self::TABLES as $table){
            self::need($present[$table]['TABLE_TYPE']==='BASE TABLE'&&strtoupper((string)$present[$table]['ENGINE'])==='INNODB','SCHEMA_ENGINE');
            $cols=self::rows($db,'SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? ORDER BY ORDINAL_POSITION',[$table]);
            self::need(array_column($cols,'COLUMN_NAME')===self::COLUMNS[$table],'SCHEMA_COLUMNS');
        }
        $fk=self::rows($db,"SELECT TABLE_NAME,REFERENCED_TABLE_NAME,COUNT(DISTINCT CONSTRAINT_NAME) AS n FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('sinapses_revisions','sinapses_dependencies') AND REFERENCED_TABLE_NAME IS NOT NULL GROUP BY TABLE_NAME,REFERENCED_TABLE_NAME");
        $actual=[];foreach($fk as $r)$actual[$r['TABLE_NAME'].'>'.$r['REFERENCED_TABLE_NAME']]=(int)$r['n'];
        $expected=['sinapses_revisions>sinapses_entities'=>1,'sinapses_revisions>sinapses_types'=>1,'sinapses_dependencies>sinapses_revisions'=>1,'sinapses_dependencies>sinapses_entities'=>1];
        ksort($actual);ksort($expected);self::need($actual===$expected,'SCHEMA_RELATIONS');
        $pk=self::rows($db,"SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND CONSTRAINT_NAME='PRIMARY' AND TABLE_NAME IN ('sinapses_schema_migrations','sinapses_types','sinapses_entities','sinapses_revisions','sinapses_dependencies') ORDER BY TABLE_NAME,ORDINAL_POSITION");
        $keys=[];foreach($pk as $r)$keys[$r['TABLE_NAME']][]=$r['COLUMN_NAME'];
        $want=['sinapses_schema_migrations'=>['version_no'],'sinapses_types'=>['kind','code'],'sinapses_entities'=>['id'],'sinapses_revisions'=>['entity_id','revision_no'],'sinapses_dependencies'=>['entity_id','revision_no','role_code','target_id']];
        ksort($keys);ksort($want);self::need($keys===$want,'SCHEMA_PRIMARY_KEYS');
    }
    /** Caller-supplied authorization is not authentication. Do not expose this method via HTTP. */
    public static function apply(PDO $db,string $expectedDatabase,bool $authorized):string{
        self::need($authorized,'MIGRATION_NOT_AUTHORIZED');
        self::need(!$db->inTransaction(),'MIGRATION_TRANSACTION_ACTIVE');
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
        $name=self::database($db);self::need(hash_equals($expectedDatabase,$name),'DATABASE_MISMATCH');
        $lock='sinapses_migrate_'.substr(hash('sha256',$name),0,40);
        $q=$db->prepare('SELECT GET_LOCK(?,3)');$q->execute([$lock]);self::need((string)$q->fetchColumn()==='1','MIGRATION_LOCK');
        try{
            $present=self::present($db);
            if($present!==[]){
                self::verify($db,$present);
                $rows=self::rows($db,'SELECT version_no,sha256 FROM sinapses_schema_migrations');
                self::need(count($rows)===1&&(int)$rows[0]['version_no']===1&&hash_equals(self::checksum(),$rows[0]['sha256']),'MIGRATION_LEDGER_MISMATCH');
                return 'already_applied';
            }
            // Fixed literal statements; never accepts SQL from caller or from external files.
            // MySQL DDL auto-commits; partial failure is intentionally fail-closed on retry.
            foreach(explode(';',self::SQL) as $statement){$statement=trim($statement);if($statement!=='')$db->exec($statement);}
            self::verify($db,self::present($db));
            $q=$db->prepare('INSERT INTO sinapses_schema_migrations(version_no,sha256) VALUES(1,?)');$q->execute([self::checksum()]);
            return 'applied';
        }finally{$q=$db->prepare('SELECT RELEASE_LOCK(?)');$q->execute([$lock]);}
    }
}
