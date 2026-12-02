<?php
declare(strict_types=1);
if(!defined('JP_ESTUDOS_LIBRARY')){http_response_code(404);exit;}
function syn_read(string $root):array{
    $path=$root.'/synapses.json';if(!file_exists($path))return ['version'=>0,'ports'=>read_json_file(__DIR__.'/synapses-seed.json')];
    $r=read_json_file($path);manual_require(is_int($r['version']??null)&&is_array($r['ports']??null),'Registro de sinapses inválido.');return $r;
}
function syn_states():array{return ['open'=>'Aberta','investigating'=>'Em investigação','answered'=>'Respondida','linked'=>'Vinculada','discarded'=>'Descartada'];}
function syn_save(string $root,int $version,string $id,array $input,string $actor,callable $catalog):array{
    return manual_locked($root,function()use($root,$version,$id,$input,$actor,$catalog){
        $r=syn_read($root);manual_require($r['version']===$version,'Outra sessão alterou as portas. Recarregue.');
        $all=$catalog();$by=array_column($all,null,'id');$org=org_complete($all,org_read($root));$ports=$r['ports'];$old=$ports[$id]??null;
        $origin=$old['origin']??($input['origin']??'');manual_require(is_string($origin)&&isset($by[$origin]),'Estudo de origem inválido.');
        if(!$old){manual_require($id==='','Porta desconhecida.');for($n=1;$n<=999;$n++){ $id=$origin.'-P'.str_pad((string)$n,3,'0',STR_PAD_LEFT);if(!isset($ports[$id]))break;}manual_require(!isset($ports[$id]),'Limite de portas atingido.');}
        $title=$input['title']??'';$question=$input['question']??'';$state=$input['state']??'';$kind=$input['kind']??'';$priority=$input['priority']??'';$answer=$input['answer']??'';$target=$state==='linked'?($input['target']??null):null;
        manual_require(manual_text($title,120)&&manual_text($question,2000),'Informe nome e pergunta.');
        manual_require(isset(syn_states()[$state])&&in_array($kind,['fonte','tradicao','analise','hipotese'],true)&&in_array($priority,['low','normal','high'],true),'Classificação inválida.');
        manual_require(is_string($answer)&&strlen($answer)<=16000&&preg_match('//u',$answer)===1,'Resposta inválida.');
        if($state==='answered')manual_require(trim($answer)!=='','Informe a resposta antes de concluir.');
        if($state==='linked')manual_require(is_string($target)&&$target!==$origin&&($org[$target]['state']??null)==='active','Vincule outro estudo público ativo.');
        $tagText=$input['tags']??'';manual_require(is_string($tagText)&&strlen($tagText)<=3000,'Tags inválidas.');
        $tags=array_values(array_unique(array_filter(array_map('trim',explode(',',$tagText)))));manual_require(count($tags)<=20,'Até 20 tags.');foreach($tags as $tag)manual_require(manual_text($tag,80),'Tag inválida.');
        $ports[$id]=['id'=>$id,'origin'=>$origin,'title'=>$title,'question'=>$question,'tags'=>$tags,'kind'=>$kind,'state'=>$state,'priority'=>$priority,'target'=>$target,'answer'=>$answer,'basis'=>$old['basis']??'Questão editorial cadastrada no Studio.'];
        $hist=$root.'/synapses-history';manual_mkdir($hist);manual_atomic($hist.'/v'.$r['version'].'-'.bin2hex(random_bytes(4)).'.json',$r);
        $new=['version'=>$r['version']+1,'ports'=>$ports,'actor'=>$actor,'at'=>gmdate('c')];manual_atomic($root.'/synapses.json',$new);return $ports[$id];
    });
}
function syn_project(array $all,array $org,array $record):array{
    $by=array_column($all,null,'id');$entries=org_complete($all,$org);org_validate($entries);$active=[];$ports=[];
    foreach($by as $id=>$a)if($entries[$id]['state']==='active')$active[$id]=['id'=>$id,'title'=>$a['title'],'slug'=>$a['slug'],'tags'=>$a['tags'],'parent'=>$entries[$id]['parent']];
    $effective=static function($id)use($entries){$e=$entries[$id]??null;return ($e['state']??null)==='active'?$id:(($e['state']??null)==='consolidated'?$e['target']:null);};
    foreach($record['ports'] as $p){
        if($p['state']==='discarded')continue;$owner=$effective($p['origin']);if(!$owner||!isset($active[$owner]))continue;
        $p['owner']=$owner;$target=$p['target']?$effective($p['target']):null;
        $p['target']=$target!==$owner?$target:null;
        if($p['state']==='linked'&&!$p['target'])$p['state']='open';
        $ports[]=$p;
    }
    $relations=[];
    foreach($active as $id=>$a)foreach($by[$id]['relations']??[] as $r){
        $target=$r['target_id']??null;
        if(!isset($active[$target])||$target===$id)continue;
        $kind=$r['kind']??'hipotese';
        if(!in_array($kind,['documentada','hipotese'],true))continue;
        $relations[]=['source'=>$id,'target'=>$target,'kind'=>$kind,'label'=>$r['label']??''];
    }
    return ['version'=>$record['version'],'studies'=>array_values($active),'ports'=>$ports,'relations'=>$relations,'states'=>syn_states()];
}
