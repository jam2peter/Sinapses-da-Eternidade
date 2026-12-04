<?php
declare(strict_types=1);
namespace Sinapses\Manager;

use PDO;
use RuntimeException;

/**
 * Internal R10 draft-window service, not an HTTP handler or identity provider.
 * The Manager integration must inject a trusted server-side session principal
 * and a deny-by-default per-record ACL callback. Never use client-supplied IDs
 * as actor identity or call this service before Manager CSRF/authentication.
 * This candidate cannot migrate a database; SchemaV1::inspect is read-only.
 */
final class InvestigationService {
    private VersionedStore $store;
    private \Closure $principal;
    private \Closure $allow;

    public function __construct(PDO $db,string $expectedDatabase,callable $principal,callable $allow){
        if(SchemaV1::inspect($db,$expectedDatabase)!=='verified')
            throw new RuntimeException('WINDOW_SCHEMA_UNAVAILABLE');
        $this->store=new VersionedStore($db);
        $this->principal=\Closure::fromCallable($principal);
        $this->allow=\Closure::fromCallable($allow);
    }
    private static function need(bool $ok,string $code):void{
        if(!$ok)throw new RuntimeException($code);
    }
    private function actor():string{
        $actor=($this->principal)();
        self::need(is_string($actor)&&preg_match('/^[a-zA-Z0-9][a-zA-Z0-9._@:-]{0,127}$/D',$actor)===1,
            'WINDOW_AUTHENTICATION_REQUIRED');
        return $actor;
    }
    private function gate(string $actor,string $action,?array $record=null):void{
        self::need(($this->allow)($actor,$action,$record)===true,'WINDOW_ACCESS_DENIED');
    }
    private static function field(array $input,string $key,int $max,bool $required=true):string{
        $v=$input[$key]??'';
        self::need(is_string($v)&&strlen($v)<=$max&&(!$required||trim($v)!==''),
            'WINDOW_INVALID_'.strtoupper($key));
        return trim($v);
    }
    private static function ids(array $input,string $key,int $max):array{
        $ids=$input[$key]??null;
        self::need(is_array($ids)&&array_is_list($ids)&&count($ids)>0&&count($ids)<=$max,
            'WINDOW_INVALID_'.strtoupper($key));
        foreach($ids as $id)self::need(is_string($id)&&
            preg_match('/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/D',$id)===1,
            'WINDOW_INVALID_'.strtoupper($key));
        self::need(count($ids)===count(array_unique($ids)),'WINDOW_DUPLICATE_ORIGIN');
        return $ids;
    }
    private static function evidence(array $input,string $key):array{
        $items=$input[$key]??[];
        self::need(is_array($items)&&array_is_list($items)&&count($items)<=64,
            'WINDOW_INVALID_EVIDENCE');
        $out=[];
        foreach($items as $v){
            self::need(is_array($v)&&array_keys($v)===['reference_id','argument'] &&
                is_string($v['reference_id']??null)&&
                preg_match('/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/D',$v['reference_id'])===1,
                'WINDOW_INVALID_EVIDENCE');
            self::need(is_string($v['argument'])&&trim($v['argument'])!==''&&
                strlen($v['argument'])<=2000,'WINDOW_INVALID_EVIDENCE');
            $out[]=['reference_id'=>$v['reference_id'],'argument'=>trim($v['argument'])];
        }
        return $out;
    }
    private static function payload(array $input,string $actor,?array $previous=null):array{
        $allowed=['title','question','basis','origins','evidence_for','evidence_against','conclusion','status'];
        foreach(array_keys($input) as $key)
            self::need(is_string($key)&&in_array($key,$allowed,true),'WINDOW_UNEXPECTED_FIELD');
        $status=$input['status']??'open';
        self::need(in_array($status,['open','in_progress','provisional'],true),'WINDOW_INVALID_STATUS');
        $conclusion=self::field($input,'conclusion',5000,false);
        self::need($status!=='provisional'||$conclusion!=='','WINDOW_MISSING_PROVISIONAL_CONCLUSION');
        $origins=self::ids($input,'origins',16);
        $positive=self::evidence($input,'evidence_for');
        $negative=self::evidence($input,'evidence_against');
        $references=[];
        foreach(array_merge($positive,$negative) as $row)$references[$row['reference_id']]=true;
        $now=gmdate('c');
        return [
            'title'=>self::field($input,'title',300),
            'type_id'=>'question',
            'epistemic'=>'open_question',
            'grounding'=>'unverified',
            'origin'=>'human',
            'question'=>self::field($input,'question',1500),
            'basis'=>self::field($input,'basis',5000,false),
            'origins'=>$origins,
            'references'=>array_keys($references),
            'resources'=>[],
            'evidence_for'=>$positive,
            'evidence_against'=>$negative,
            'conclusion'=>$conclusion,
            'status'=>$status,
            'created_by'=>$previous['created_by']??$actor,
            'created_at'=>$previous['created_at']??$now,
            'updated_by'=>$actor,
            'updated_at'=>$now,
            'visibility'=>'private',
            'approval'=>'draft'
        ];
    }
    private static function uuid():string{
        $raw=random_bytes(16);
        $raw[6]=chr((ord($raw[6])&0x0f)|0x40);
        $raw[8]=chr((ord($raw[8])&0x3f)|0x80);
        $hex=bin2hex($raw);
        return substr($hex,0,8).'-'.substr($hex,8,4).'-'.substr($hex,12,4).'-'.
            substr($hex,16,4).'-'.substr($hex,20);
    }
    private function readFor(string $actor,string $id,string $action):array{
        $this->gate($actor,'window.read');
        $record=$this->store->record($id);
        self::need(($record['kind']??null)==='window','WINDOW_NOT_FOUND');
        $this->gate($actor,$action,$record);
        return $record;
    }
    public function create(array $input):array{
        $actor=$this->actor();
        $this->gate($actor,'window.create');
        $payload=self::payload($input,$actor);
        $id=self::uuid();
        $rev=$this->store->create($id,'window',$payload);
        return ['id'=>$id,'revision'=>$rev];
    }
    public function read(string $id):array{
        return $this->readFor($this->actor(),$id,'window.read');
    }
    public function revise(string $id,int $expected,array $input):int{
        $actor=$this->actor();
        $record=$this->readFor($actor,$id,'window.write');
        self::need($expected===($record['head_revision']??null),'STALE_REVISION');
        $payload=self::payload($input,$actor,$record['payload']);
        return $this->store->append($id,$expected,$payload);
    }
    public function history(string $id):array{
        $actor=$this->actor();
        $this->readFor($actor,$id,'window.history');
        return $this->store->history($id);
    }
}
