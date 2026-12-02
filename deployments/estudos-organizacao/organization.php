<?php
declare(strict_types=1);
if(!function_exists('assert_article')&&!defined('JP_ESTUDOS_LIBRARY')&&realpath($_SERVER['SCRIPT_FILENAME']??'')===__FILE__){http_response_code(404);exit;}
// Visibility is distinct from article content/revision.
function org_defaults():array{
    return ['EST-008'=>'EST-000','EST-010'=>'EST-008','EST-013'=>'EST-010','EST-024'=>'EST-008','EST-025'=>'EST-024','EST-004'=>'EST-024','EST-005'=>'EST-024','EST-011'=>'EST-024','EST-012'=>'EST-024','EST-016'=>'EST-024','EST-017'=>'EST-024','EST-018'=>'EST-017','EST-019'=>'EST-024','EST-002'=>'EST-000','EST-003'=>'EST-002','EST-006'=>'EST-003','EST-007'=>'EST-006','EST-014'=>'EST-007','EST-015'=>'EST-014','EST-023'=>'EST-003','EST-022'=>'EST-023','EST-020'=>'EST-000','EST-021'=>'EST-020'];
}
function org_read(string $root):array{
    $path=$root.'/organization.json';
    if(!file_exists($path))return ['version'=>0,'entries'=>[]];
    $v=read_json_file($path);
    manual_require(is_int($v['version']??null)&&is_array($v['entries']??null),'Registro editorial inválido.');
    return $v;
}
function org_complete(array $all,array $record):array{
    $by=array_column($all,null,'id');$defaults=org_defaults();$out=[];
    foreach($by as $id=>$a){
        $parent=$defaults[$id]??'EST-000';if(!isset($by[$parent]))$parent='EST-000';
        $out[$id]=$record['entries'][$id]??['state'=>'active','parent'=>$id==='EST-000'?null:$parent,'target'=>null];
    }
    return $out;
}
function org_validate(array $entries):void{
    manual_require(isset($entries['EST-000'])&&$entries['EST-000']===['state'=>'active','parent'=>null,'target'=>null],'O alicerce não pode ser desativado ou movido.');
    foreach($entries as $id=>$e){
        manual_require(is_array($e)&&in_array($e['state']??null,['active','disabled','consolidated'],true),'Estado inválido.');
        if($id==='EST-000')continue;
        if($e['state']==='active'){
            $p=$e['parent']??null;
            manual_require(is_string($p)&&$p!==$id&&($entries[$p]['state']??null)==='active'&&($e['target']??null)===null,'O estudo pai deve estar ativo. Reorganize os filhos antes de desativar um estudo.');
            $seen=[$id=>true];while($p!==null){manual_require(!isset($seen[$p]),'A hierarquia contém um ciclo.');$seen[$p]=true;$p=$entries[$p]['parent']??null;}
            manual_require(isset($seen['EST-000']),'Todo estudo ativo deve chegar à Eternidade.');
        }elseif($e['state']==='consolidated'){
            $t=$e['target']??null;
            manual_require(is_string($t)&&$t!==$id&&$t!=='EST-000'&&($entries[$t]['state']??null)==='active'&&($e['parent']??null)===null,'Destino da consolidação deve ser outro estudo publicado e ativo.');
        }else manual_require(($e['parent']??null)===null&&($e['target']??null)===null,'Estudo desativado não tem pai nem destino.');
    }
}
function org_save(string $root,int $version,array $requested,string $actor,callable $catalog):array{
    return manual_locked($root,function()use($root,$version,$requested,$actor,$catalog){
        $old=org_read($root);manual_require($old['version']===$version,'Outra sessão alterou a organização. Recarregue.');
        $all=$catalog();$entries=org_complete($all,$old);$by=array_column($all,null,'id');
        foreach($requested as $id=>$e){
            manual_require(isset($entries[$id])&&$id!=='EST-000','Estudo inválido ou protegido.');
            $state=$e['state']??'';$target=$state==='consolidated'?($e['target']??null):null;
            $next=['state'=>$state,'parent'=>$state==='active'?($e['parent']??null):null,'target'=>$target];
            if($next!==$entries[$id]&&$state==='consolidated'){
                manual_require(($e['confirmed']??false)===true,'Confirme a incorporação integral de conteúdo, fontes e imagens no destino.');
                manual_require(is_string($target)&&isset($by[$target]),'Destino ainda não publicado.');
            }
            $entries[$id]=$next;
        }
        org_validate($entries);
        $hist=$root.'/organization-history';manual_mkdir($hist);
        manual_atomic($hist.'/v'.$old['version'].'-'.bin2hex(random_bytes(4)).'.json',$old);
        $new=['version'=>$old['version']+1,'entries'=>$entries,'actor'=>$actor,'at'=>gmdate('c')];
        manual_atomic($root.'/organization.json',$new);return $new;
    });
}
function org_public(array $by,array $record):array{
    $entries=org_complete(array_values($by),$record);org_validate($entries);
    $active=[];$aliases=[];$parents=[];$hidden=[];
    foreach($by as $id=>$a){
        $e=$entries[$id];
        if($e['state']==='active'){$active[$id]=$a;$parents[$id]=$e['parent'];}
        else{$hidden[$id]=true;if($e['state']==='consolidated')$aliases[$a['slug']]=$by[$e['target']]['slug'];}
    }
    // Keep original evidence classifications; do not imply that an old relation proves a new one.
    if($hidden)foreach($active as $id=>&$a){
        $seen=[];$links=[];
        foreach($a['relations'] as $r){
            $t=$r['target_id'];if(isset($hidden[$t]))continue;
            if($t===$id||isset($seen[$t]))continue;$seen[$t]=true;$links[]=$r;
        }
        $a['relations']=$links;
    }unset($a);
    return ['articles'=>$active,'organization'=>['version'=>$record['version'],'parents'=>$parents,'aliases'=>$aliases?:new stdClass()]];
}
