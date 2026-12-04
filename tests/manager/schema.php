<?php
declare(strict_types=1);
use Sinapses\Manager\SchemaV1;
use Sinapses\Manager\VersionedStore;
require __DIR__.'/../../app/manager/SchemaV1.php';
require __DIR__.'/../../app/manager/VersionedStore.php';
require __DIR__.'/../../app/manager/InvestigationService.php';
function ck(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function reject(callable $f,string $code):void{try{$f();}catch(Throwable $e){ck($e->getMessage()===$code,$code);return;}throw new RuntimeException('accepted '.$code);}
if(getenv('SINAPSES_SCHEMA_CI')!=='1')throw new RuntimeException('CI_ONLY');
$db=new PDO('mysql:host=127.0.0.1;port=3306;dbname=sinapses_manager_ci;charset=utf8mb4','sinapses_ci','synthetic-ci-only',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$db->exec('CREATE TABLE wiki_fixture (id INT PRIMARY KEY, body VARCHAR(50)) ENGINE=InnoDB');
$db->exec("INSERT INTO wiki_fixture VALUES(1,'preserve')");
reject(fn()=>SchemaV1::apply($db,'sinapses_manager_ci',false),'MIGRATION_NOT_AUTHORIZED');
reject(fn()=>SchemaV1::inspect($db,'sinapses_manager_ci'),'SCHEMA_NOT_INSTALLED');
reject(fn()=>SchemaV1::apply($db,'wrong',true),'DATABASE_MISMATCH');
$db->exec('CREATE TABLE sinapses_types (wrong INT) ENGINE=InnoDB');
reject(fn()=>SchemaV1::apply($db,'sinapses_manager_ci',true),'PARTIAL_SCHEMA');
$db->exec('DROP TABLE sinapses_types');
ck(SchemaV1::apply($db,'sinapses_manager_ci',true)==='applied','fresh schema next to Wiki');
ck(SchemaV1::apply($db,'sinapses_manager_ci',true)==='already_applied','idempotent');
ck(SchemaV1::inspect($db,'sinapses_manager_ci')==='verified','read-only preflight of existing schema');
reject(fn()=>SchemaV1::inspect($db,'wrong-database'),'DATABASE_MISMATCH');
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

$ref='00000000-0000-4000-8000-000000000004';
ck($store->create($ref,'reference',['title'=>'Fonte de teste','type_id'=>'book','epistemic'=>'textual_record','grounding'=>'unverified','origin'=>'human'])===1,'create citation reference');
$principal='owner';
$trustedPrincipal=static function()use(&$principal){return $principal;};
$acl=static function(string $who,string $action,?array $record):bool{
    if($who!=='owner')return false;
    return $record===null||($record['payload']['created_by']??null)===$who;
};
$windows=new \Sinapses\Manager\InvestigationService($db,'sinapses_manager_ci',$trustedPrincipal,$acl);
$draft=[
    'title'=>'Questão da Eternidade',
    'question'=>'Como investigar evidência e analogia?',
    'basis'=>'Premissa metafísica não equivale a comprovação científica.',
    'origins'=>[$id],
    'evidence_for'=>[['reference_id'=>$ref,'argument'=>'Fonte documenta o texto, não prova hipótese.']],
    'evidence_against'=>[],
    'conclusion'=>'',
    'status'=>'open'
];
$created=$windows->create($draft);
ck($created['revision']===1&&preg_match('/^[0-9a-f-]{36}$/',$created['id'])===1,'window created with UUID');
$window=$windows->read($created['id']);
ck($window['kind']==='window'&&$window['head_revision']===1,'window readable by owner');
ck($window['payload']['approval']==='draft'&&$window['payload']['visibility']==='private'&&$window['payload']['epistemic']==='open_question'&&$window['payload']['grounding']==='unverified','never auto-approved or grounded');
ck($window['payload']['references']===[$ref]&&$window['payload']['created_by']==='owner','evidence citation and actor stored');
$rev2=$windows->revise($created['id'],1,array_replace($draft,[
    'status'=>'provisional',
    'conclusion'=>'Conclusão provisória; ainda requer revisão.',
    'evidence_against'=>[['reference_id'=>$ref,'argument'=>'Outra leitura possível.']]
]));
ck($rev2===2&&count($windows->history($created['id']))===2,'window optimistic revision and append-only history');
ck(count($windows->read($created['id'])['payload']['references'])===1,'shared citation not duplicated');
reject(fn()=>$windows->revise($created['id'],1,$draft),'STALE_REVISION');
reject(fn()=>$windows->revise($created['id'],2,array_replace($draft,['approval'=>'approved'])),'WINDOW_UNEXPECTED_FIELD');
reject(fn()=>$windows->revise($created['id'],2,array_replace($draft,['created_by'=>'attacker'])),'WINDOW_UNEXPECTED_FIELD');
reject(fn()=>$windows->revise($created['id'],2,array_replace($draft,['origins'=>['00000000-0000-4000-8000-000000000099']])),'MISSING_OR_WRONG_KIND_DEPENDENCY');
reject(fn()=>$windows->create(array_replace($draft,['origins'=>[]])),'WINDOW_INVALID_ORIGINS');
reject(fn()=>$windows->create(array_replace($draft,['status'=>'provisional','conclusion'=>''])),'WINDOW_MISSING_PROVISIONAL_CONCLUSION');
reject(fn()=>$windows->create(array_replace($draft,['evidence_for'=>[['reference_id'=>'unsafe','argument'=>'x']]])),'WINDOW_INVALID_EVIDENCE');
$principal='intruder';
reject(fn()=>$windows->read($created['id']),'WINDOW_ACCESS_DENIED');
reject(fn()=>$windows->history($created['id']),'WINDOW_ACCESS_DENIED');
reject(fn()=>$windows->revise($created['id'],2,$draft),'WINDOW_ACCESS_DENIED');
reject(fn()=>$windows->create($draft),'WINDOW_ACCESS_DENIED');
$principal='';
reject(fn()=>$windows->read($created['id']),'WINDOW_AUTHENTICATION_REQUIRED');
$principal='owner';
ck(count($windows->history($created['id']))===2,'denied writes preserve historical revisions');
ck((int)$db->query("SELECT COUNT(*) FROM sinapses_entities WHERE kind='window'")->fetchColumn()===1,'invalid creates leave no orphan windows');
ck($db->query('SELECT body FROM wiki_fixture WHERE id=1')->fetchColumn()==='preserve','Wiki sentinel preserved after windows');
echo "SINAPSES_INVESTIGATION_STORE=PASS\n";

$db->exec("UPDATE sinapses_schema_migrations SET sha256=REPEAT('a',64)");
reject(fn()=>SchemaV1::apply($db,'sinapses_manager_ci',true),'MIGRATION_LEDGER_MISMATCH');
reject(fn()=>SchemaV1::inspect($db,'sinapses_manager_ci'),'MIGRATION_LEDGER_MISMATCH');
echo "SINAPSES_MANAGER_SCHEMA_V1=PASS\n";
