<?php
declare(strict_types=1);
// T16 experimental backup/restore. Never connect to the hosting provider.
const TABLES = [
    'pilot_nodes'=>['id','kind','title','body','epistemic','visibility','revision'],
    'pilot_edges'=>['id','source_id','target_id','kind','justification','epistemic','visibility','revision'],
    'pilot_references'=>['id','title','author','doi','url','visibility'],
    'pilot_resources'=>['id','sha256','media_type','original_name','external_url','visibility'],
    'pilot_node_refs'=>['node_id','ref_id','locator'],
    'pilot_edge_refs'=>['edge_id','ref_id','locator'],
    'pilot_node_resources'=>['node_id','resource_id'],
    'pilot_edge_resources'=>['edge_id','resource_id'],
];
const SOURCE = 'sinapses_backup_source';
const DEST = 'sinapses_backup_restore';
function need(bool $ok, string $reason): void {
    if (!$ok) throw new RuntimeException($reason);
}
function marker(bool $ok, string $reason): void {
    need($ok, $reason);
    echo $reason . " PASS\n";
}
function connection(string $schema): PDO {
    need(getenv('RUNNER_ENVIRONMENT')==='github-hosted' && getenv('SDE_DISPOSABLE_BACKUP_TEST')==='1', 'runner guard');
    need(in_array($schema,[SOURCE,DEST],true),'schema guard');
    $db=new PDO('mysql:host=127.0.0.1;port=3306;dbname='.$schema.';charset=utf8mb4','backup_pilot','synthetic-ci-only',[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES=>false,
        PDO::ATTR_STRINGIFY_FETCHES=>true,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_NUM,
    ]);
    need($db->query('SELECT DATABASE()')->fetchColumn()===$schema,'database guard');
    need((int)$db->query('SELECT @@foreign_key_checks')->fetchColumn()===1,'foreign key guard');
    return $db;
}
function canonical(mixed $value): string {
    return json_encode($value,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
}
function readRows(PDO $db): array {
    $data=[];
    foreach(TABLES as $table=>$columns){
        $cols=implode(',',$columns);
        $rows=$db->query("SELECT $cols FROM $table")->fetchAll();
        // Sort the complete encoded row bytewise; independent of collation.
        usort($rows,fn(array $a,array $b)=>strcmp(canonical($a),canonical($b)));
        $data[$table]=$rows;
    }
    return $data;
}
function envelope(array $tables): array {
    $payload=['format'=>'sinapses-mysql-pilot-v1','tables'=>$tables];
    return ['payload'=>$payload,'sha256'=>hash('sha256',canonical($payload))];
}
function backup(PDO $db): array {
    need($db->query('SELECT DATABASE()')->fetchColumn()===SOURCE,'source guard');
    $db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
    $db->beginTransaction();
    try {
        $snapshot=envelope(readRows($db));
        $db->commit();
        return $snapshot;
    } catch(Throwable $e) {
        if($db->inTransaction()) $db->rollBack();
        throw $e;
    }
}
function validateEnvelope(array $snapshot): array {
    need(array_keys($snapshot)===['payload','sha256'] && is_array($snapshot['payload']) && is_string($snapshot['sha256']),'envelope invalid');
    $p=$snapshot['payload'];
    need(array_keys($p)===['format','tables'] && $p['format']==='sinapses-mysql-pilot-v1' && is_array($p['tables']),'format invalid');
    need(hash_equals(hash('sha256',canonical($p)),$snapshot['sha256']),'digest mismatch');
    $tables=$p['tables'];
    need(array_keys($tables)===array_keys(TABLES),'table allowlist mismatch');
    foreach(TABLES as $table=>$cols){
        $rows=$tables[$table];
        need(is_array($rows)&&array_is_list($rows)&&count($rows)<=10000,'row limit or shape');
        $previous=null;
        foreach($rows as $row){
            need(is_array($row)&&array_is_list($row)&&count($row)===count($cols),'column shape');
            foreach($row as $v) need($v===null||is_string($v),'value type');
            $encoded=canonical($row);
            need($previous===null||strcmp($previous,$encoded)<0,'row order or duplicate');
            $previous=$encoded;
        }
    }
    return $tables;
}
function restore(PDO $db,array $snapshot): void {
    need($db->query('SELECT DATABASE()')->fetchColumn()===DEST,'destination guard');
    $tables=validateEnvelope($snapshot);
    $db->beginTransaction();
    try{
        foreach(readRows($db) as $rows) need($rows===[],'destination not empty');
        foreach(TABLES as $table=>$columns){
            $cols=implode(',',$columns);
            $params=implode(',',array_fill(0,count($columns),'?'));
            $stmt=$db->prepare("INSERT INTO $table ($cols) VALUES ($params)");
            foreach($tables[$table] as $row) $stmt->execute($row);
        }
        need(readRows($db)===$tables,'restore comparison mismatch');
        $db->commit();
    }catch(Throwable $e){
        if($db->inTransaction())$db->rollBack();
        throw $e;
    }
}
function emptyData(PDO $db): bool {
    foreach(readRows($db) as $rows) if($rows!==[])return false;
    return true;
}
function refused(callable $call,string $expected): bool {
    try{$call();}catch(RuntimeException $e){return $e->getMessage()===$expected;}
    return false;
}
function initialize(PDO $db): void {
    need((int)$db->query('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()')->fetchColumn()===0,'initial schema not empty');
    $schema=file_get_contents(__DIR__.'/schema.sql');
    need($schema!==false,'schema missing');
    foreach(explode(';',$schema) as $sql)if(trim($sql)!=='')$db->exec($sql);
}
function fixture(PDO $db): void {
    $a='00000001-0000-4000-8000-000000000001';
    $b='00000001-0000-4000-8000-000000000002';
    $e='00000002-0000-4000-8000-000000000001';
    $r='00000003-0000-4000-8000-000000000001';
    $f='00000004-0000-4000-8000-000000000001';
    $db->beginTransaction();
    $q=$db->prepare('INSERT INTO pilot_nodes VALUES (?,?,?,?,?,?,?)');
    $q->execute([$a,'concept','Fixture עברית','Texto sintético — 🌐','hypothesis','private',2]);
    $q->execute([$b,'concept','Outro nó','linha 1\nlinha 2','textual_record','public',1]);
    $db->prepare('INSERT INTO pilot_edges VALUES (?,?,?,?,?,?,?,?)')->execute([$e,$a,$b,'analogy','Justificação sintética','structural_analogy','private',3]);
    $db->prepare('INSERT INTO pilot_references VALUES (?,?,?,?,?,?)')->execute([$r,'Referência fictícia','Autor fictício',null,null,'private']);
    $db->prepare('INSERT INTO pilot_resources VALUES (?,?,?,?,?,?)')->execute([$f,hash('sha256','synthetic resource'),'text/plain','fixture.txt',null,'private']);
    $db->prepare('INSERT INTO pilot_node_refs VALUES (?,?,?)')->execute([$a,$r,'p. 1']);
    $db->prepare('INSERT INTO pilot_edge_refs VALUES (?,?,?)')->execute([$e,$r,'p. 2']);
    $q=$db->prepare('INSERT INTO pilot_node_resources VALUES (?,?)');
    $q->execute([$a,$f]);$q->execute([$b,$f]);
    $db->prepare('INSERT INTO pilot_edge_resources VALUES (?,?)')->execute([$e,$f]);
    $db->commit();
}
try{
    $src=connection(SOURCE);$dst=connection(DEST);
    initialize($src);initialize($dst);fixture($src);
    $snap=backup($src);
    $json=canonical($snap);
    $snap=json_decode($json,true,512,JSON_THROW_ON_ERROR);
    marker(count($snap['payload']['tables'])===8,'BACKUP_EIGHT_TABLES');
    $tampered=$snap;$tampered['payload']['tables']['pilot_nodes'][0][2]='altered';
    marker(refused(fn()=>restore($dst,$tampered),'digest mismatch')&&emptyData($dst),'TAMPER_REJECTED');
    $unknown=$snap['payload']['tables'];$unknown['unexpected']=[];
    marker(refused(fn()=>restore($dst,envelope($unknown)),'table allowlist mismatch')&&emptyData($dst),'UNKNOWN_TABLE_REJECTED');
    $orphan=$snap['payload']['tables'];
    $orphan['pilot_edges'][0][2]='00000001-0000-4000-8000-000000000099';
    $rejected=false;
    try{restore($dst,envelope($orphan));}catch(PDOException $e){$rejected=$e->getCode()==='23000';}
    marker($rejected&&emptyData($dst),'ORPHAN_ROLLBACK');
    restore($dst,$snap);
    marker(readRows($dst)===$snap['payload']['tables'],'RESTORE_EXACT_ROWS');
    marker(envelope(readRows($dst))['sha256']===$snap['sha256'],'RESTORE_DIGEST_MATCH');
    marker(refused(fn()=>restore($dst,$snap),'destination not empty')&&readRows($dst)===$snap['payload']['tables'],'NONEMPTY_DESTINATION_REJECTED');
    marker(readRows($src)===$snap['payload']['tables'],'SOURCE_UNCHANGED');
    printf("BACKUP_ROWS=%d TABLES=%d BYTES=%d\n",array_sum(array_map('count',$snap['payload']['tables'])),count(TABLES),strlen($json));
    echo "MYSQL_BACKUP_RESTORE_PILOT=PASS\n";
}catch(Throwable $e){
    // Synthetic-only test; avoid emitting connection arguments or raw DB exceptions.
    fwrite(STDERR,"MYSQL_BACKUP_RESTORE_PILOT=FAIL ".get_class($e)."\n");
    exit(1);
}
