<?php
declare(strict_types=1);
namespace Sinapses\Manager;

use PDO;
use RuntimeException;
use Throwable;

final class StorageError extends RuntimeException {}
final class VersionedStore {
    private const KINDS = ['node','edge','reference','resource','window'];
    private const EPISTEMIC = ['metaphysical_foundation','textual_record','historical_record','established_science','experimental_evidence','logical_deduction','interpretation','structural_analogy','hypothesis','speculation','open_question','contested','refuted'];
    private const GROUNDING = ['unverified','partial','supported','contradicted'];
    private const ORIGIN = ['human','ai','import'];

    public function __construct(private PDO $db) {
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }
    private static function need(bool $ok,string $code): void {
        if (!$ok) throw new StorageError($code);
    }
    private static function id(mixed $id): bool {
        return is_string($id) && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/D',$id)===1;
    }
    private static function nonempty(mixed $v): bool {
        return is_string($v)&&trim($v)!=='';
    }
    private function query(string $sql,array $args=[]): \PDOStatement {
        $q=$this->db->prepare($sql);$q->execute($args);return $q;
    }
    private function atomic(callable $fn): mixed {
        self::need(!$this->db->inTransaction(),'NESTED_TRANSACTION');
        $this->db->beginTransaction();
        try{$result=$fn();$this->db->commit();return $result;}
        catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    private static function listIds(mixed $value): array {
        self::need(is_array($value)&&array_is_list($value)&&count($value)<=1000,'INVALID_ID_LIST');
        foreach($value as $v)self::need(self::id($v),'INVALID_ID_LIST');
        self::need(count(array_unique($value))===count($value),'DUPLICATE_DEPENDENCY');
        return $value;
    }
    private static function encode(array $payload): string {
        $json=json_encode($payload,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
        self::need(strlen($json)<=1048576,'PAYLOAD_LIMIT');
        return $json;
    }
    private function normalize(string $kind,array $payload,int $number): array {
        self::need(in_array($kind,self::KINDS,true),'INVALID_KIND');
        // No automatic approval/publication, even if caller supplies a reviewer.
        self::need(($payload['visibility']??'private')==='private'&&($payload['approval']??'draft')==='draft'&&!array_key_exists('reviewer',$payload),'REVIEW_REQUIRED');
        self::need(!array_key_exists('number',$payload),'NUMBER_MANAGED_BY_STORE');
        self::need(self::nonempty($payload['title']??null),'MISSING_TITLE');
        $type=$payload['type_id']??null;
        self::need(is_string($type)&&preg_match('/^[a-z][a-z0-9_]{0,63}$/D',$type)===1,'INVALID_TYPE');
        foreach(['epistemic'=>self::EPISTEMIC,'grounding'=>self::GROUNDING,'origin'=>self::ORIGIN] as $key=>$allowed)
            self::need(in_array($payload[$key]??null,$allowed,true),'INVALID_'.strtoupper($key));
        $payload['number']=$number;$payload['visibility']='private';$payload['approval']='draft';
        $deps=[];
        foreach(['references'=>'reference','resources'=>'resource'] as $field=>$role){
            $payload[$field]=self::listIds($payload[$field]??[]);
            foreach($payload[$field] as $id)$deps[]=[$role,$id,$role];
        }
        if($kind==='edge'){
            self::need(self::id($payload['source']??null)&&self::id($payload['target']??null)&&$payload['source']!==$payload['target'],'INVALID_EDGE_ENDPOINTS');
            self::need(in_array($payload['direction']??null,['directed','symmetric'],true),'INVALID_DIRECTION');
            self::need(self::nonempty($payload['justification']??null),'MISSING_JUSTIFICATION');
            $deps[]=['source',$payload['source'],'node'];$deps[]=['target',$payload['target'],'node'];
        }
        if($kind==='resource'&&array_key_exists('sha256',$payload))
            self::need(is_string($payload['sha256'])&&preg_match('/^[a-f0-9]{64}$/D',$payload['sha256'])===1,'INVALID_SHA256');
        if($kind==='window'){
            $origins=self::listIds($payload['origins']??[]);
            self::need($origins!==[]&&self::nonempty($payload['question']??null),'INVALID_WINDOW');
            foreach($origins as $id)$deps[]=['origin',$id,'node'];
        }
        return [$payload,$deps];
    }
    private function insertRevision(string $id,string $kind,int $number,array $payload): int {
        [$p,$deps]=$this->normalize($kind,$payload,$number);
        $json=self::encode($p);
        $this->query('INSERT INTO sinapses_revisions(entity_id,revision_no,kind,type_code,payload,sha256) VALUES(?,?,?,?,?,?)',[$id,$number,$kind,$p['type_id'],$json,hash('sha256',$json)]);
        foreach($deps as [$role,$target,$targetKind]){
            $dep=$this->query('SELECT head_revision FROM sinapses_entities WHERE id=? AND kind=?',[$target,$targetKind])->fetchColumn();
            self::need($dep!==false&&(int)$dep>0,'MISSING_OR_WRONG_KIND_DEPENDENCY');
            $this->query('INSERT INTO sinapses_dependencies VALUES(?,?,?,?,?)',[$id,$number,$role,$target,$targetKind]);
        }
        $updated=$this->query('UPDATE sinapses_entities SET head_revision=? WHERE id=? AND head_revision=?',[$number,$id,$number-1])->rowCount();
        self::need($updated===1,'STALE_REVISION');
        return $number;
    }
    public function create(string $id,string $kind,array $payload): int {
        self::need(self::id($id)&&in_array($kind,self::KINDS,true),'INVALID_ENTITY');
        return $this->atomic(function()use($id,$kind,$payload){
            $this->query('INSERT INTO sinapses_entities(id,kind) VALUES(?,?)',[$id,$kind]);
            return $this->insertRevision($id,$kind,1,$payload);
        });
    }
    public function append(string $id,int $expected,array $payload): int {
        self::need(self::id($id)&&$expected>0&&$expected<2147483647,'INVALID_EXPECTED_REVISION');
        return $this->atomic(function()use($id,$expected,$payload){
            $row=$this->query('SELECT kind,head_revision FROM sinapses_entities WHERE id=? FOR UPDATE',[$id])->fetch(PDO::FETCH_ASSOC);
            self::need($row!==false,'ENTITY_NOT_FOUND');
            self::need((int)$row['head_revision']===$expected,'STALE_REVISION');
            return $this->insertRevision($id,$row['kind'],$expected+1,$payload);
        });
    }
    // Internal repository calls, NOT an authorization boundary or HTTP handler.
    public function history(string $id): array {
        self::need(self::id($id),'INVALID_ID');
        $rows=$this->query('SELECT revision_no,payload,sha256 FROM sinapses_revisions WHERE entity_id=? ORDER BY revision_no',[$id])->fetchAll(PDO::FETCH_ASSOC);
        $out=[];
        foreach($rows as $row){
            self::need(hash_equals($row['sha256'],hash('sha256',$row['payload'])),'REVISION_DIGEST_MISMATCH');
            $p=json_decode($row['payload'],true,512,JSON_THROW_ON_ERROR);
            self::need(($p['number']??null)===(int)$row['revision_no'],'REVISION_NUMBER_MISMATCH');
            $out[]=$p;
        }
        return $out;
    }
    public function restoreAsDraft(string $id,int $expected,int $old): int {
        self::need($old>0&&$old<=$expected,'INVALID_RESTORE_REVISION');
        $history=$this->history($id);
        self::need(isset($history[$old-1])&&$history[$old-1]['number']===$old,'REVISION_NOT_FOUND');
        $p=$history[$old-1];
        unset($p['number'],$p['reviewer']);
        $p['visibility']='private';$p['approval']='draft';$p['restored_from']=$old;
        return $this->append($id,$expected,$p);
    }

    // Internal administrative queries: bounded cursor pagination, no public route.
    public function browse(string $kind,string $after=''): array {
        self::need(in_array($kind,['node','edge'],true)&&($after===''||self::id($after)),'INVALID_FILTER');
        $rows=$this->query('SELECT e.id,e.kind,e.head_revision,r.payload,r.sha256 FROM sinapses_entities e JOIN sinapses_revisions r ON r.entity_id=e.id AND r.revision_no=e.head_revision WHERE e.kind=? AND e.id>? ORDER BY e.id LIMIT 51',[$kind,$after])->fetchAll(PDO::FETCH_ASSOC);
        foreach($rows as &$row)$row=$this->decodeRecord($row);
        unset($row);
        return $rows;
    }
    private function decodeRecord(array $row): array {
        self::need(hash_equals($row['sha256'],hash('sha256',$row['payload'])),'REVISION_DIGEST_MISMATCH');
        $p=json_decode($row['payload'],true,512,JSON_THROW_ON_ERROR);
        self::need(is_array($p)&&($p['number']??null)===(int)$row['head_revision'],'REVISION_NUMBER_MISMATCH');
        unset($row['sha256']);
        $row['head_revision']=(int)$row['head_revision'];
        $row['payload']=$p;
        return $row;
    }
    public function record(string $id,?int $revision=null): array {
        self::need(self::id($id)&&($revision===null||$revision>0),'INVALID_ID');
        $sql='SELECT e.id,e.kind,r.revision_no AS head_revision,r.payload,r.sha256 FROM sinapses_entities e JOIN sinapses_revisions r ON r.entity_id=e.id AND r.revision_no='.($revision===null?'e.head_revision':'?').' WHERE e.id=?';
        $row=$this->query($sql,$revision===null?[$id]:[$revision,$id])->fetch(PDO::FETCH_ASSOC);
        self::need($row!==false,'ENTITY_NOT_FOUND');
        return $this->decodeRecord($row);
    }
    public function recentRevisions(string $id): array {
        self::need(self::id($id),'INVALID_ID');
        return array_map('intval',$this->query('SELECT revision_no FROM sinapses_revisions WHERE entity_id=? ORDER BY revision_no DESC LIMIT 50',[$id])->fetchAll(PDO::FETCH_COLUMN));
    }
    public function types(string $kind): array {
        self::need(in_array($kind,['node','edge'],true),'INVALID_KIND');
        return $this->query('SELECT code FROM sinapses_types WHERE kind=? ORDER BY code',[$kind])->fetchAll(PDO::FETCH_COLUMN);
    }

    // Conservative current eligibility; no public content or endpoint.
    public function publicIds(): array {
        self::need(!$this->db->inTransaction(),'NESTED_TRANSACTION');
        $this->db->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        return $this->atomic(function(){
            $ids=$this->query("SELECT e.id FROM sinapses_entities e JOIN sinapses_revisions r ON r.entity_id=e.id AND r.revision_no=e.head_revision WHERE r.visibility='public' AND r.approval='approved'")->fetchAll(PDO::FETCH_COLUMN);
            $eligible=array_fill_keys($ids,true);
            $deps=$this->query('SELECT d.entity_id,d.target_id FROM sinapses_dependencies d JOIN sinapses_entities e ON e.id=d.entity_id AND e.head_revision=d.revision_no')->fetchAll(PDO::FETCH_ASSOC);
            do{
                $changed=false;
                foreach($deps as $d)if(isset($eligible[$d['entity_id']])&&!isset($eligible[$d['target_id']])){
                    unset($eligible[$d['entity_id']]);$changed=true;
                }
            }while($changed);
            $ids=array_keys($eligible);sort($ids,SORT_STRING);return $ids;
        });
    }
}
