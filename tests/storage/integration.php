<?php
declare(strict_types=1);
require __DIR__.'/../../app/storage/VersionedStore.php';
use Sinapses\VersionedStore;
use Sinapses\StorageError;

function check(bool $ok,string $label):void{
    if(!$ok)throw new RuntimeException($label);
    echo $label." PASS\n";
}
function fails(callable $op,string $code):bool{
    try{$op();}catch(StorageError $e){return $e->getMessage()===$code;}return false;
}
function sqlFails(callable $op,array $codes):bool{
    try{$op();}catch(PDOException $e){return in_array((string)$e->getCode(),$codes,true);}return false;
}
function connect():PDO{
    if(getenv('RUNNER_ENVIRONMENT')!=='github-hosted'||getenv('SDE_STORAGE_TEST')!=='1')throw new RuntimeException('DISPOSABLE_RUNNER_REQUIRED');
    $db=new PDO('mysql:host=127.0.0.1;port=3306;dbname=sinapses_storage_ci;charset=utf8mb4','sde_runtime_ci','synthetic-ci-only',[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false
    ]);
    if($db->query('SELECT DATABASE()')->fetchColumn()!=='sinapses_storage_ci'||(int)$db->query('SELECT @@foreign_key_checks')->fetchColumn()!==1)
        throw new RuntimeException('SCHEMA_GUARD');
    return $db;
}
function id(int $n):string{return sprintf('20000000-0000-4000-8000-%012x',$n);}
function draft(string $type,string $title,array $extra=[]):array{
    return array_merge(['type_id'=>$type,'title'=>$title,'epistemic'=>'hypothesis','grounding'=>'unverified','origin'=>'human'],$extra);
}

try{
    $db=connect();$other=connect();
    $a=new VersionedStore($db);$b=new VersionedStore($other);
    $migration=$db->query('SELECT sha256 FROM sde_schema_migrations WHERE version_no=1')->fetchColumn();
    check($migration===hash_file('sha256',__DIR__.'/../../app/storage/migrations/001_initial.sql'),'MIGRATION_SHA256');
    $fixturePublic='10000000-0000-4000-8000-000000000001';
    check($a->publicIds()===[$fixturePublic],'PUBLIC_FIXTURE_PRIVATE_DEPENDENCY_EXCLUDED');
    $a->create(id(1),'node',draft('concept','Informação עברית 🌐',['body'=>"Linha 1\nLinha 2"]));
    $a->create(id(2),'node',draft('concept','Nó de destino'));
    $a->create(id(3),'reference',draft('book','Fonte sintética'));
    $a->create(id(4),'resource',draft('file','Arquivo fictício',['sha256'=>hash('sha256','fixture')]));
    $a->create(id(5),'edge',draft('analogy','Sinapse sintética',['source'=>id(1),'target'=>id(2),'direction'=>'directed','justification'=>'Teste','references'=>[id(3)],'resources'=>[id(4)]]));
    $a->create(id(6),'window',draft('question','Investigação sintética',['origins'=>[id(1),id(2)],'question'=>'Questão de teste','references'=>[id(3)]]));
    check((int)$db->query("SELECT COUNT(*) FROM sde_entities WHERE id LIKE '20000000-%'")->fetchColumn()===6,'FIVE_ENTITY_KINDS');
    check((int)$db->query("SELECT COUNT(*) FROM sde_dependencies WHERE entity_id LIKE '20000000-%'")->fetchColumn()===7,'TYPED_REVISION_DEPENDENCIES');
    $first=$a->history(id(1))[0];
    check($first['title']==='Informação עברית 🌐'&&$first['body']==="Linha 1\nLinha 2"&&$first['approval']==='draft'&&$first['visibility']==='private','UTF8_PRIVATE_DRAFT_ROUNDTRIP');
    $expectedA=$a->history(id(1))[0]['number'];$expectedB=$b->history(id(1))[0]['number'];
    check($a->append(id(1),$expectedA,draft('concept','Revisão dois',['epistemic'=>'refuted']))===2,'APPEND_REVISION');
    check(fails(fn()=>$b->append(id(1),$expectedB,draft('concept','Edição obsoleta')),'STALE_REVISION'),'STALE_SECOND_CLIENT_REJECTED');
    check($a->history(id(1))[0]===$first&&count($a->history(id(1)))===2,'ORIGINAL_REVISION_PRESERVED');
    check($b->restoreAsDraft(id(1),2,1)===3,'RESTORE_AS_NEW_DRAFT');
    $history=$a->history(id(1));
    check($history[0]===$first&&$history[1]['epistemic']==='refuted'&&$history[2]['title']===$first['title']&&$history[2]['restored_from']===1&&$history[2]['visibility']==='private','HISTORY_AND_REFUTATION_PRESERVED');
    check(fails(fn()=>$a->create(id(7),'node',draft('concept','Não aprovado',['approval'=>'approved','visibility'=>'public','reviewer'=>'fixture'])),'REVIEW_REQUIRED')&&$a->history(id(7))===[],'AUTOMATIC_APPROVAL_DENIED');
    $bad=draft('analogy','Aresta órfã',['source'=>id(1),'target'=>id(99),'direction'=>'directed','justification'=>'Teste']);
    check(fails(fn()=>$a->create(id(8),'edge',$bad),'MISSING_OR_WRONG_KIND_DEPENDENCY')&&$a->history(id(8))===[],'ORPHAN_CREATE_ROLLBACK');
    $bad['target']=id(3);
    check(fails(fn()=>$a->append(id(5),1,$bad),'MISSING_OR_WRONG_KIND_DEPENDENCY')&&count($a->history(id(5)))===1,'WRONG_KIND_APPEND_ROLLBACK');
    check(sqlFails(fn()=>$a->create(id(9),'node',draft('unknown_type','Tipo inexistente')),['23000'])&&$a->history(id(9))===[],'TYPE_FOREIGN_KEY_REJECTED');
    check(sqlFails(fn()=>$a->create(id(1),'node',draft('concept','Duplicado')),['23000']),'DUPLICATE_ID_REJECTED');
    check(fails(fn()=>$a->create(id(10),'resource',draft('file','Hash inválido',['sha256'=>'bad'])),'INVALID_SHA256'),'INVALID_RESOURCE_HASH_REJECTED');
    check(sqlFails(fn()=>$db->exec("UPDATE sde_revisions SET payload='{}' WHERE entity_id='".id(1)."'"),['42000','HY000']),'RUNTIME_REVISION_UPDATE_DENIED');
    check(sqlFails(fn()=>$db->exec("DELETE FROM sde_revisions WHERE entity_id='".id(1)."'"),['42000','HY000']),'RUNTIME_REVISION_DELETE_DENIED');
    check(sqlFails(fn()=>$db->exec("DELETE FROM sde_entities WHERE id='".id(1)."'"),['42000','HY000']),'RUNTIME_ENTITY_DELETE_DENIED');
    check(sqlFails(fn()=>$db->exec("INSERT INTO sde_revisions(entity_id,revision_no,kind,type_code,visibility,approval,payload,sha256) VALUES('".id(1)."',4,'node','concept','public','approved','{}',SHA2('{}',256))"),['42000','HY000']),'RUNTIME_APPROVAL_COLUMNS_DENIED');
    check($a->publicIds()===[$fixturePublic],'PRIVATE_ENTITIES_NOT_PROJECTED');
    check($a->append($fixturePublic,1,draft('concept','Nova revisão privada'))===2&&$a->publicIds()===[],'CURRENT_PRIVATE_REVISION_WITHDRAWS_ID');
    check(count($a->history($fixturePublic))===2&&$a->history($fixturePublic)[0]['approval']==='approved','OLD_APPROVAL_HISTORY_PRESERVED');
    echo "VERSIONED_STORAGE=PASS\n";
}catch(Throwable $e){
    fwrite(STDERR,"VERSIONED_STORAGE=FAIL ".get_class($e)."\n");
    if($e instanceof StorageError||get_class($e)===RuntimeException::class)fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}
