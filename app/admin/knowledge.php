<?php
declare(strict_types=1);
use Sinapses\VersionedStore;
use Sinapses\StorageError;
require_once __DIR__.'/../storage/VersionedStore.php';

function knowledgeStore():VersionedStore{
    $schema=getenv('SDE_DB_NAME');$host=getenv('SDE_DB_HOST');
    $user=getenv('SDE_STORAGE_DB_USER');$password=getenv('SDE_STORAGE_DB_PASSWORD');
    if(!is_string($schema)||!preg_match('/^[A-Za-z0-9_]{1,64}$/D',$schema)||$host!=='127.0.0.1'||!$user||!$password)throw new RuntimeException('CONFIG_REQUIRED');
    $db=new PDO('mysql:host=127.0.0.1;dbname='.$schema.';charset=utf8mb4',$user,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
    if($db->query('SELECT DATABASE()')->fetchColumn()!==$schema)throw new RuntimeException('SCHEMA_MISMATCH');
    return new VersionedStore($db);
}
function kString(array $source,string $name,int $max=128,string $default=''):string{
    $v=$source[$name]??$default;
    if(!is_string($v)||strlen($v)>$max||preg_match('//u',$v)!==1||str_contains($v,"\0"))throw new StorageError('INVALID_INPUT');
    return $v;
}
function kRevision(string $name):int{
    $v=kString($_POST,$name,10);
    if(!preg_match('/^[1-9][0-9]{0,9}$/D',$v)||(int)$v>=2147483647)throw new StorageError('INVALID_REVISION');
    return (int)$v;
}
function kUuid():string{
    $b=random_bytes(16);$b[6]=chr((ord($b[6])&15)|64);$b[8]=chr((ord($b[8])&63)|128);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s',str_split(bin2hex($b),4));
}
function kEpistemic():array{return [
    'metaphysical_foundation'=>'Fundamento metafísico','textual_record'=>'Registro textual','historical_record'=>'Registro histórico','established_science'=>'Ciência estabelecida','experimental_evidence'=>'Evidência experimental','logical_deduction'=>'Dedução lógica','interpretation'=>'Interpretação','structural_analogy'=>'Analogia estrutural','hypothesis'=>'Hipótese','speculation'=>'Especulação','open_question'=>'Questão aberta','contested'=>'Contestada','refuted'=>'Refutada'
];}
function kGrounding():array{return ['unverified'=>'Não verificada','partial'=>'Parcial','supported'=>'Fundamentada','contradicted'=>'Contraditada'];}
function kSelect(string $name,string $label,array $choices,string $value):string{
    $s='<label for="'.esc($name).'">'.esc($label).'</label><select id="'.esc($name).'" name="'.esc($name).'" required><option value="">Selecione</option>';
    foreach($choices as $key=>$text)$s.='<option value="'.esc((string)$key).'"'.((string)$key===$value?' selected':'').'>'.esc((string)$text).'</option>';
    return $s.'</select>';
}
function kInput(string $name,string $label,string $value,int $limit,bool $required=false):string{
    return '<label for="'.esc($name).'">'.esc($label).'</label><input id="'.esc($name).'" name="'.esc($name).'" maxlength="'.$limit.'" value="'.esc($value).'"'.($required?' required':'').'>';
}
function kArea(string $name,string $label,string $value,int $limit,bool $required=false):string{
    return '<label for="'.esc($name).'">'.esc($label).'</label><textarea id="'.esc($name).'" name="'.esc($name).'" rows="5" maxlength="'.$limit.'"'.($required?' required':'').'>'.esc($value).'</textarea>';
}
function kLink(string $kind,string $id='',?int $rev=null):string{
    return './?page=knowledge&amp;kind='.esc($kind).($id!==''?'&amp;id='.esc($id):'').($rev!==null?'&amp;revision='.$rev:'');
}
function kCurrentDraft(array $record):void{
    if(($record['payload']['visibility']??null)!=='private'||($record['payload']['approval']??null)!=='draft')throw new StorageError('REVIEW_REQUIRED');
}
function kStamp(array $p,string $actor):array{
    unset($p['number'],$p['reviewer'],$p['restored_from']);
    $p['visibility']='private';$p['approval']='draft';
    $p['modified_by']=$actor;$p['modified_at']=gmdate('c');
    return $p;
}
function kPayload(array $base,string $kind,string $actor):array{
    $p=kStamp($base,$actor);
    foreach(['title'=>240,'type_id'=>64,'epistemic'=>64,'grounding'=>16,'summary'=>1000,'body'=>12000] as $field=>$max)$p[$field]=kString($_POST,$field,$max);
    $p['origin']=$base['origin']??'human';
    if($kind==='edge'){
        foreach(['source'=>36,'target'=>36,'direction'=>16,'justification'=>4000] as $field=>$max)$p[$field]=kString($_POST,$field,$max);
    }
    return $p;
}
function kForm(VersionedStore $store,string $kind,string $id,array $p,int $head,string $csrf):string{
    $types=$store->types($kind);$choices=array_combine($types,$types);
    $s='<form method="post" action="'.kLink($kind,$id).'">'.csrfField($csrf).'<input type="hidden" name="action" value="save"><input type="hidden" name="expected" value="'.$head.'">';
    $s.=kInput('title','Título',(string)($p['title']??''),240,true);
    $s.=kSelect('type_id','Tipo',$choices,(string)($p['type_id']??''));
    $s.=kSelect('epistemic','Classificação epistemológica',kEpistemic(),(string)($p['epistemic']??''));
    $s.=kSelect('grounding','Grau de fundamentação',kGrounding(),(string)($p['grounding']??'unverified'));
    $s.=kArea('summary','Resumo',(string)($p['summary']??''),1000);
    $s.=kArea('body','Conteúdo',(string)($p['body']??''),12000);
    if($kind==='edge'){
        $s.= '<p class="hint">Use os UUIDs de dois nós existentes, consultáveis em Informações.</p>';
        $s.=kInput('source','UUID de origem',(string)($p['source']??''),36,true);
        $s.=kInput('target','UUID de destino',(string)($p['target']??''),36,true);
        $s.=kSelect('direction','Direção',['directed'=>'Direcionada','symmetric'=>'Simétrica'],(string)($p['direction']??''));
        $s.=kArea('justification','Justificativa',(string)($p['justification']??''),4000,true);
    }
    return $s.'<p class="hint">Toda alteração é uma nova revisão privada, sem aprovação automática.</p><button>Salvar rascunho</button></form>';
}
function knowledgePage(string $method,string $csrf,string $actor):never{
    try{
        $kind=kString($_GET,'kind',8,'node');if(!in_array($kind,['node','edge'],true))throw new StorageError('INVALID_KIND');
        $id=kString($_GET,'id',36);$after=kString($_GET,'after',36);
        $store=knowledgeStore();
        if($method==='POST'){
            $action=kString($_POST,'action',16);
            if($action==='save'){
                if(!in_array(kString($_POST,'type_id',64),$store->types($kind),true))throw new StorageError('INVALID_TYPE');
                if($id===''){
                    if(kString($_POST,'expected',10)!=='0')throw new StorageError('INVALID_REVISION');
                    $id=kUuid();$store->create($id,$kind,kPayload([],$kind,$actor));
                }else{
                    $expected=kRevision('expected');$r=$store->record($id);
                    if($r['kind']!==$kind)throw new StorageError('INVALID_KIND');
                    if($r['head_revision']!==$expected)throw new StorageError('STALE_REVISION');
                    kCurrentDraft($r);
                    $store->append($id,$expected,kPayload($r['payload'],$kind,$actor));
                }
            }elseif($action==='restore'){
                $expected=kRevision('expected');$old=kRevision('old');$r=$store->record($id);
                if($r['kind']!==$kind||$old>$expected)throw new StorageError('INVALID_REVISION');
                if($r['head_revision']!==$expected)throw new StorageError('STALE_REVISION');
                kCurrentDraft($r);
                $historical=$store->record($id,$old);$p=kStamp($historical['payload'],$actor);$p['restored_from']=$old;
                $store->append($id,$expected,$p);
            }else throw new StorageError('INVALID_ACTION');
            redirect('knowledge&kind='.$kind.'&id='.$id);
        }
        $nav='<nav><a href="./?page=panel">Painel</a> · <a href="'.kLink('node').'">Informações</a> · <a href="'.kLink('edge').'">Sinapses</a></nav>';
        $label=$kind==='node'?'Informações':'Sinapses';
        if($id===''){
            $rows=$store->browse($kind,$after);$more=count($rows)>50;$rows=array_slice($rows,0,50);
            $s=$nav.'<p><a href="'.kLink($kind).'&amp;new=1">+ Novo cadastro</a></p>';
            if(($_GET['new']??'')==='1')render('Novo cadastro',$s.kForm($store,$kind,'',[],0,$csrf));
            $s.='<div class="records">';
            foreach($rows as $row)$s.='<article><a href="'.kLink($kind,$row['id']).'">'.esc((string)$row['payload']['title']).'</a><small>'.esc($row['id']).' · revisão '.$row['head_revision'].'</small></article>';
            $s.='</div>';
            if(!$rows)$s.='<p>Nenhum registro nesta página.</p>';
            if($more)$s.='<p><a href="'.kLink($kind).'&amp;after='.esc($rows[count($rows)-1]['id']).'">Próxima página</a></p>';
            render($label,$s);
        }
        $current=$store->record($id);if($current['kind']!==$kind)throw new StorageError('INVALID_KIND');
        $raw=kString($_GET,'revision',10);if($raw!==''&&(!preg_match('/^[1-9][0-9]{0,9}$/D',$raw)||(int)$raw>=2147483647))throw new StorageError('INVALID_REVISION');
        $rev=$raw===''?$current['head_revision']:(int)$raw;
        $view=$rev===$current['head_revision']?$current:$store->record($id,$rev);
        $p=$view['payload'];
        $s=$nav.'<p class="hint">UUID: '.esc($id).' · Revisão '.$rev.' / '.$current['head_revision'].'</p>';
        $s.='<p>'.esc((string)($p['visibility']??'')).' · '.esc((string)($p['approval']??'')).'</p>';
        if(is_string($p['modified_by']??null)&&is_string($p['modified_at']??null))$s.='<p class="hint">Alterado por '.esc($p['modified_by']).' · '.esc($p['modified_at']).'</p>';
        $s.='<h2>Histórico recente</h2><p>';
        foreach($store->recentRevisions($id) as $n)$s.='<a href="'.kLink($kind,$id,$n).'">v'.$n.'</a> ';
        $s.='</p><p class="hint">Até 50 revisões recentes. Versões anteriores podem ser consultadas pelo número.</p>';
        $editable=($current['payload']['visibility']??null)==='private'&&($current['payload']['approval']??null)==='draft';
        if($editable&&$rev===$current['head_revision'])$s.=kForm($store,$kind,$id,$p,$rev,$csrf);
        else{
            foreach(['title'=>'Título','summary'=>'Resumo','body'=>'Conteúdo','epistemic'=>'Classificação','grounding'=>'Fundamentação','source'=>'Origem','target'=>'Destino','direction'=>'Direção','justification'=>'Justificativa'] as $field=>$name){
                if(isset($p[$field])&&is_string($p[$field]))$s.='<h3>'.esc($name).'</h3><p class="literal">'.esc($p[$field]).'</p>';
            }
            if($editable)$s.='<form method="post" action="'.kLink($kind,$id).'">'.csrfField($csrf).'<input type="hidden" name="action" value="restore"><input type="hidden" name="expected" value="'.$current['head_revision'].'"><input type="hidden" name="old" value="'.$rev.'"><button>Recuperar como nova revisão privada</button></form>';
            else $s.='<p>Alterações de registros aprovados exigem fluxo editorial específico.</p>';
        }
        render('Registro de conhecimento',$s);
    }catch(StorageError $e){
        $stale=$e->getMessage()==='STALE_REVISION';
        render($stale?'Revisão desatualizada':'Solicitação recusada','<p>'.($stale?'Outra revisão foi salva. Reabra o registro antes de editar.':'Confira os campos e as dependências do registro.').'</p><p><a href="./?page=knowledge">Voltar aos registros</a></p>',$stale?409:400);
    }
}
