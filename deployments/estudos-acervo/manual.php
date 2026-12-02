<?php
declare(strict_types=1);
function manual_root(string $apps): string { return dirname($apps,2).'/jamagent-private/estudos-editorial'; }
function manual_id(string $id): bool { return preg_match('/^EST-[5-9][0-9]{2}$/D',$id)===1; }
function manual_require(bool $ok,string $msg): void { if (!$ok) throw new InvalidArgumentException($msg); }
function manual_json(array $data): string { return json_encode($data,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n"; }
function manual_text($v,int $limit): bool { return is_string($v) && trim($v)!=='' && strlen($v)<=$limit*4 && preg_match('//u',$v)===1; }
function manual_mkdir(string $dir): void {
    if (is_link($dir) || (!is_dir($dir) && !mkdir($dir,0700,true) && !is_dir($dir))) throw new RuntimeException('Diretório editorial indisponível.');
}
function manual_atomic(string $path,array $data): void {
    if (is_link($path)) throw new RuntimeException('Destino editorial inválido.');
    $bytes=manual_json($data);
    if(strlen($bytes)>524288) throw new InvalidArgumentException('Arquivo editorial excede 512 KiB.');
    $tmp=tempnam(dirname($path),'.write-');
    if($tmp===false) throw new RuntimeException('Falha de armazenamento.');
    try {
        chmod($tmp,0600);
        if(file_put_contents($tmp,$bytes)!==strlen($bytes) || !rename($tmp,$path)) throw new RuntimeException('Falha de gravação.');
    } finally { if(is_file($tmp)) unlink($tmp); }
}
function manual_locked(string $root,callable $action) {
    if(!is_dir(dirname($root)) || is_link(dirname($root))) throw new RuntimeException('Armazenamento privado indisponível.');
    manual_mkdir($root);
    foreach(['drafts','published','history'] as $d) manual_mkdir($root.'/'.$d);
    $path=$root.'/editorial.lock';
    if(is_link($path)) throw new RuntimeException('Lock inválido.');
    $lock=fopen($path,'c');
    if(!$lock) throw new RuntimeException('Lock indisponível.');
    chmod($path,0600);
    try { if(!flock($lock,LOCK_EX)) throw new RuntimeException('Lock indisponível.'); return $action(); }
    finally { flock($lock,LOCK_UN); fclose($lock); }
}
function manual_get(string $root,string $area,string $id): ?array {
    manual_require(manual_id($id) && in_array($area,['drafts','published'],true),'Identificador inválido.');
    if(is_link($root)||is_link($root.'/'.$area)) throw new RuntimeException('Armazenamento inválido.');
    $p=$root.'/'.$area.'/'.$id.'.json';
    if(!file_exists($p)) return null;
    return read_json_file($p);
}
function manual_list(string $root,string $area): array {
    if(is_link($root)||is_link($root.'/'.$area)) return [];
    $out=[];
    foreach(glob($root.'/'.$area.'/EST-*.json')?:[] as $path){
        $id=basename($path,'.json');
        if(!manual_id($id)) continue;
        try { $v=manual_get($root,$area,$id); if($v!==null) $out[$id]=$v; }
        catch(Throwable $e){ error_log('estudos: manual file rejected: '.$id); }
    }
    ksort($out);
    return $out;
}
function manual_token(?array $record): string { return $record===null?'new':hash('sha256',manual_json($record)); }
function manual_validate(array $a,array $catalog,bool $studio=false): void {
    $id=$a['id']??'';
    manual_require(is_string($id)&&($studio?studio_id($id):manual_id($id)),'ID editorial inválido.');
    manual_require(is_int($a['revision']??null)&&$a['revision']>0,'Revisão inválida.');
    manual_require(is_string($a['slug']??null)&&strlen($a['slug'])<=100&&preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$a['slug']),'Endereço inválido: use letras minúsculas, números e hífens.');
    manual_require(manual_text($a['title']??null,180)&&manual_text($a['summary']??null,500),'Informe título e resumo.');
    $themes=[];$known=[];
    foreach($catalog as $other){
        $known[$other['id']]=$other;
        $themes[$other['theme']['id']]=$other['theme']['label'];
        manual_require($other['id']===$id||$other['slug']!==$a['slug'],'Endereço já utilizado por outro estudo.');
    }
    $themes['editorial-manual']='Estudos manuais';
    $theme=$a['theme']??[];
    manual_require(is_string($theme['id']??null)&&isset($themes[$theme['id']])&&$themes[$theme['id']]===($theme['label']??null),'Tema inválido.');
    manual_require(is_array($a['tags']??null)&&count($a['tags'])<=20,'Até 20 palavras-chave.');
    foreach($a['tags'] as $tag) manual_require(manual_text($tag,80),'Palavra-chave inválida.');
    manual_require(is_array($a['sources']??null)&&count($a['sources'])>=($studio&&$id==='EST-000'?0:1)&&count($a['sources'])<=100,'Informe pelo menos uma referência bibliográfica.');
    $refs=[];
    foreach($a['sources'] as $s){
        $sid=$s['id']??'';
        manual_require(is_string($sid)&&preg_match('/^[A-Za-z0-9_-]{1,24}$/D',$sid)&&!isset($refs[$sid])&&manual_text($s['title']??null,250),'Referência inválida ou repetida.');
        $url=$s['url']??'';
        $parts=is_string($url)?parse_url($url):false;
        manual_require(is_array($parts)&&($parts['scheme']??'')==='https'&&!empty($parts['host'])&&!isset($parts['user'],$parts['pass'])&&!isset($parts['user'])&&!isset($parts['pass'])&&filter_var($url,FILTER_VALIDATE_URL)!==false&&strlen($url)<=2048,'As referências devem ser links HTTPS válidos.');
        $refs[$sid]=true;
    }
    manual_require(is_array($a['sections']??null)&&count($a['sections'])>=1&&count($a['sections'])<=100,'Informe ao menos uma seção.');
    foreach($a['sections'] as $section){
        manual_require(manual_text($section['title']??null,180)&&in_array($section['kind']??null,['fonte','tradicao','analise','hipotese'],true),'Título ou classificação de seção inválidos.');
        manual_require(is_array($section['paragraphs']??null)&&($studio||count($section['paragraphs'])>0)&&count($section['paragraphs'])<=100,'Cada seção precisa de texto.');
        foreach($section['paragraphs'] as $p) manual_require(manual_text($p,20000),'Parágrafo inválido ou longo demais.');
        $ids=$section['source_ids']??[];
        manual_require(is_array($ids),'Referências da seção inválidas.');
        foreach($ids as $ref) manual_require(is_string($ref)&&isset($refs[$ref]),'Referência da seção não cadastrada.');
        manual_require(!in_array($section['kind'],['fonte','tradicao'],true)||count($ids)>0,'Seções de fonte ou tradição precisam indicar referências.');
    }
    manual_require(is_array($a['relations']??null)&&count($a['relations'])<=100,'Conexões inválidas.');
    $seen=[];
    foreach($a['relations'] as $r){
        $target=$r['target_id']??'';
        manual_require(is_string($target)&&isset($known[$target])&&$target!==$id&&!isset($seen[$target])&&in_array($r['kind']??null,['hipotese','documentada'],true)&&manual_text($r['label']??null,500),'Conexão inválida, repetida ou não publicada.');
        $ids=$r['source_ids']??[];
        manual_require(is_array($ids),'Referências da conexão inválidas.');
        foreach($ids as $ref) manual_require(is_string($ref)&&isset($refs[$ref]),'Referência da conexão não cadastrada.');
        manual_require($r['kind']!=='documentada'||count($ids)>0,'Conexão documentada exige referência.');
        $seen[$target]=true;
    }
    manual_require(!isset($a['figures'])&&!isset($a['tableHeaders']),'Imagens e tabelas estruturadas não suportadas neste editor.');
}
function manual_parse(array $form,string $id,int $rev,array $catalog): array {
    $themes=['editorial-manual'=>'Estudos manuais'];
    foreach($catalog as $a) $themes[$a['theme']['id']]=$a['theme']['label'];
    $theme=$form['theme'];
    $sections=[];$current=null;
    foreach(preg_split('/\R/u',trim($form['body']))?:[] as $line){
        $line=trim($line);
        if($line==='') continue;
        if(preg_match('/^##\s+(?:\[(fonte|tradicao|analise|hipotese)\]\s+)?(.+)$/u',$line,$m)){
            if($current!==null) $sections[]=$current;
            $current=['title'=>$m[2],'kind'=>$m[1]?:'analise','paragraphs'=>[],'source_ids'=>[]];
        } else {
            if($current===null) $current=['title'=>'Estudo','kind'=>'analise','paragraphs'=>[],'source_ids'=>[]];
            if(str_starts_with($line,'@fontes ')) $current['source_ids']=array_values(array_filter(preg_split('/[\s,]+/',substr($line,8))?:[]));
            else $current['paragraphs'][]=$line;
        }
    }
    if($current!==null) $sections[]=$current;
    $sources=[];$relations=[];
    foreach(preg_split('/\R/u',trim($form['sources']))?:[] as $line){
        if(trim($line)==='') continue;
        $x=array_map('trim',explode('|',$line));
        manual_require(count($x)===3,'Referências: ID | título | URL.');
        $sources[]=['id'=>$x[0],'title'=>$x[1],'url'=>$x[2]];
    }
    foreach(preg_split('/\R/u',trim($form['relations']))?:[] as $line){
        if(trim($line)==='') continue;
        $x=array_map('trim',explode('|',$line));
        manual_require(count($x)===3||count($x)===4,'Conexões: ID | tipo | descrição | fontes (opcional).');
        $relations[]=['target_id'=>$x[0],'kind'=>$x[1],'label'=>$x[2],'source_ids'=>array_values(array_filter(preg_split('/[\s,]+/',$x[3]??'')?:[]))];
    }
    $words=preg_split('/\s+/u',trim($form['body']),-1,PREG_SPLIT_NO_EMPTY)?:[];
    $article=['id'=>$id,'slug'=>trim($form['slug']),'title'=>trim($form['title']),'summary'=>trim($form['summary']),
        'theme'=>['id'=>$theme,'label'=>$themes[$theme]??''],'tags'=>array_values(array_filter(array_map('trim',explode(',',$form['tags'])))),
        'sections'=>$sections,'sources'=>$sources,'relations'=>$relations,'revision'=>$rev,'publishedAt'=>gmdate('c'),'readingMinutes'=>max(1,(int)ceil(count($words)/200))];
    manual_validate($article,$catalog);
    return $article;
}
function manual_form(array $a): array {
    $body=[];$sources=[];$relations=[];
    foreach($a['sections'] as $s){
        $body[]='## ['.$s['kind'].'] '.$s['title'];
        if($s['source_ids']??[]) $body[]='@fontes '.implode(',',$s['source_ids']);
        $body[]=implode("\n\n",$s['paragraphs']);
    }
    foreach($a['sources'] as $s) $sources[]=implode(' | ',[$s['id'],$s['title'],$s['url']]);
    foreach($a['relations'] as $r) $relations[]=implode(' | ',[$r['target_id'],$r['kind'],$r['label'],implode(',',$r['source_ids']??[])]);
    return ['title'=>$a['title'],'slug'=>$a['slug'],'summary'=>$a['summary'],'theme'=>$a['theme']['id'],'tags'=>implode(', ',$a['tags']),'body'=>implode("\n\n",$body),'sources'=>implode("\n",$sources),'relations'=>implode("\n",$relations)];
}
function manual_record_valid(array $r,string $id): bool {
    $a=$r['article']??null;
    return is_array($a)&&($a['id']??'')===$id&&($r['format']??'')==='JP_MANUAL_PUBLICATION_V1'&&is_string($r['approved_by']??null)&&is_string($r['sha256']??null)&&hash_equals($r['sha256'],hash('sha256',manual_json($a)));
}
function manual_save(string $root,string $id,string $token,array $form,string $actor,callable $catalog,bool $publish): array {
    return manual_locked($root,function()use($root,$id,$token,$form,$actor,$catalog,$publish){
        $all=$catalog();
        if($id===''){
            manual_require($token==='new','Formulário desatualizado.');
            $used=array_fill_keys(array_column($all,'id'),true)+manual_list($root,'drafts')+manual_list($root,'published');
            for($n=500;$n<=999;$n++){ $candidate='EST-'.$n; if(!isset($used[$candidate])) { $id=$candidate; break; } }
            manual_require($id!=='','Limite de identificadores manuais atingido.');
        }
        manual_require(manual_id($id),'Apenas publicações manuais podem ser editadas aqui.');
        if(function_exists('studio_get'))manual_require(studio_get($root,'studio-live',$id)===null&&studio_get($root,'studio-drafts',$id)===null,'Esta publicação está no Studio. Utilize o editor novo.');
        $draft=manual_get($root,'drafts',$id);$live=manual_get($root,'published',$id);
        manual_require(hash_equals(manual_token($draft??$live),$token),'Outra sessão alterou este estudo. Reabra o arquivo antes de salvar.');
        if($live!==null){
            manual_require(manual_record_valid($live,$id),'Publicação existente inválida.');
            manual_require($form['slug']===$live['article']['slug'],'O endereço de uma publicação não pode ser alterado.');
        } else {
            foreach($all as $a) manual_require($a['id']!==$id,'Identificador já publicado por outro canal.');
        }
        $revision=($live['article']['revision']??0)+1;
        if(!$publish){
            $record=['id'=>$id,'base_revision'=>$revision-1,'form'=>$form,'updated_at'=>gmdate('c'),'actor'=>$actor];
            manual_atomic($root.'/drafts/'.$id.'.json',$record);
            return ['id'=>$id,'record'=>$record,'published'=>false];
        }
        $article=manual_parse($form,$id,$revision,$all);
        if($live!==null){
            $previous=$root.'/history/'.$id.'-r'.$live['article']['revision'].'.json';
            if(is_file($previous)) manual_require(!is_link($previous)&&read_json_file($previous)===$live,'Histórico divergente.');
            else manual_atomic($previous,$live);
        }
        $record=['format'=>'JP_MANUAL_PUBLICATION_V1','approved_by'=>$actor,'approved_at'=>gmdate('c'),'sha256'=>hash('sha256',manual_json($article)),'article'=>$article];
        manual_atomic($root.'/published/'.$id.'.json',$record);
        // A stale draft is not exposed publicly; clear it after the atomic promotion.
        if(is_file($root.'/drafts/'.$id.'.json')&&!unlink($root.'/drafts/'.$id.'.json')) error_log('estudos: draft cleanup failed');
        return ['id'=>$id,'record'=>$record,'published'=>true];
    });
}
