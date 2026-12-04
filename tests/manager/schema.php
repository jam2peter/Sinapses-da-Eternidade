<?php
declare(strict_types=1);
use Sinapses\Manager\SchemaV1;
use Sinapses\Manager\VersionedStore;
require __DIR__.'/../../app/manager/SchemaV1.php';
require __DIR__.'/../../app/manager/VersionedStore.php';
function ck(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function reject(callable $f,string $code):void{try{$f();}catch(Throwable $e){ck($e->getMessage()===$code,$code);return;}throw new RuntimeException('accepted '.$code);}
if(getenv('SINAPSES_SCHEMA_CI')!=='1')throw new RuntimeException('CI_ONLY');
$db=new PDO('mysql:host=127.0.0.1;port=3306;dbname=sinapses_manager_ci;charset=utf8mb4','sinapses_ci','synthetic-ci-only',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec('CREATE TABLE wiki_fixture (id INT PRIMARY KEY, body VARCHAR(50)) ENGINE=InnoDB');
$db->exec("INSERT INTO wiki_fixture VALUES(1,'preserve')");
reject(fn()=>SchemaV1::apply($db,'sinapses_manager_ci',false),'MIGRATION_NOT_AUTHORIZED');
reject(fn()=>SchemaV1::apply($db,'wrong',true),'DATABASE_MISMATCH');
$db->exec('CREATE TABLE sinapses_types (wrong INT) ENGINE=InnoDB');
reject(fn()=>SchemaV1::apply($db,'sinapses_manager_ci',true),'PARTIAL_SCHEMA');
$db->exec('DROP TABLE sinapses_types');
ck(SchemaV1::apply($db,'sinapses_manager_ci',true)==='applied','fresh schema next to Wiki');
ck(SchemaV1::apply($db,'sinapses_manager_ci',true)==='already_applied','idempotent');
$store=new VersionedStore($db);
$id='00000000-0000-4000-8000-000000000001';
$id2='00000000-0000-4000-8000-000000000002';
$eid='00000000-0000-4000-8000-000000000003';
$p=['title'=>'Torá','type_id'=>'concept','epistemic'=>'metaphysical_foundation','grounding'=>'unverified','origin'=>'human'];
ck($store->create($id,'node',$p)===1,'create node');
ck($store->create($id2,'node',array_replace($p,['title'=>'Eternidade']))===1,'create second node');
$edge=['title'=>'Investigação','type_id'=>'analogy','epistemic'=>'hypothesis','grounding'=>'unverified','origin'=>'human','source'=>$id,'target'=>$id2,'direction'=>'directed','justification'=>'fixture'];
ck($store->create($eid,'edge',$edge)===1,'create typed edge');
ck($store->append($id,1,array_replace($p,['title'=>'Torá revisão']))===2,'append revision');
reject(fn()=> $store->append($id,1,$p),'STALE_REVISION');
ck($store->restoreAsDraft($id,2,1)===3,'restore as draft');
ck(count($store->history($id))===3&&$store->record($id)['payload']['title']==='Torá','history intact');
ck($store->publicIds()===[],'drafts private');
reject(fn()=>$store->append($id,3,array_replace($p,['approval'=>'approved'])),'REVIEW_REQUIRED');
ck($db->query('SELECT body FROM wiki_fixture WHERE id=1')->fetchColumn()==='preserve','Wiki unchanged');
$db->exec("UPDATE sinapses_schema_migrations SET sha256=REPEAT('a',64)");
reject(fn()=>SchemaV1::apply($db,'sinapses_manager_ci',true),'MIGRATION_LEDGER_MISMATCH');
echo "SINAPSES_MANAGER_SCHEMA_V1=PASS\n";
