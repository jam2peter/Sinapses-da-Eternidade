<?php
declare(strict_types=1);
// Studio 3.0: immutable upstream files + authenticated editorial revisions.
function studio_id(string $id): bool {return preg_match('/^EST-[0-9]{3}$/D',$id)===1;}
function studio_hash(array $a):string{return hash('sha256',manual_json($a));}
function studio_dir(string $root,string $area):string{
    if(!in_array($area,['studio-drafts','studio-live','studio-history','studio-media'],true))throw new InvalidArgumentException('Área inválida.');
    $p=$root.'/'.$area;
    if(is_link($root)||is_link($p))throw new RuntimeException('Armazenamento editorial inválido.');
    return $p;
}
function studio_get(string $root,string $area,string $id):?array{
    manual_require(studio_id($id),'Identificador inválido.');
    $p=studio_dir($root,$area).'/'.$id.'.json';
    return is_file($p)?read_json_file($p):null;
}
function studio_records(string $root,string $area):array{
    $out=[];
    foreach(glob(studio_dir($root,$area).'/EST-*.json')?:[] as $p){
        $id=basename($p,'.json');if(!studio_id($id))continue;
        try{$r=studio_get($root,$area,$id);if($r!==null)$out[$id]=$r;}catch(Throwable $e){error_log('estudos studio: invalid record '.$id);}
    }
    ksort($out);return $out;
}
function studio_valid_record(array $r,string $id):bool{
    return ($r['format']??null)==='JP_STUDIO_V1'&&is_array($r['article']??null)&&($r['article']['id']??null)===$id
      &&is_string($r['sha256']??null)&&hash_equals($r['sha256'],studio_hash($r['article']))
      &&is_string($r['actor']??null)&&is_string($r['published_at']??null);
}
function studio_media_id(string $id):bool{return preg_match('/^[a-f0-9]{64}$/D',$id)===1;}
function studio_media_meta(string $root,string $id):?array{
    if(!studio_media_id($id))return null;
    $dir=studio_dir($root,'studio-media');$p=$dir.'/'.$id.'.json';
    if(!is_file($p))return null;
    $m=read_json_file($p);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if(($m['id']??null)!==$id||!isset($types[$m['mime']??''])||($m['ext']??null)!==$types[$m['mime']])return null;
    $f=$dir.'/'.$id.'.'.$m['ext'];
    if(!is_file($f)||is_link($f)||filesize($f)!==($m['bytes']??null))return null;
    return $m;
}
function studio_media_list(string $root):array{
    $out=[];foreach(glob(studio_dir($root,'studio-media').'/*.json')?:[] as $p){
        try{$m=studio_media_meta($root,basename($p,'.json'));if($m)$out[]=$m;}catch(Throwable $e){}
    }
    usort($out,static fn($a,$b)=>strcmp($b['created_at'],$a['created_at']));return $out;
}
function studio_media_src(string $id):string{return '../estudos-acervo/media.php?id='.$id;}
function studio_media_from_src(string $src):?string{
    return preg_match('#^\.\./estudos-acervo/media\.php\?id=([a-f0-9]{64})$#D',$src,$m)?$m[1]:null;
}
function studio_media_upload(string $root,string $path,string $name,string $actor):array{
    manual_require(is_file($path)&&!is_link($path)&&filesize($path)>0&&filesize($path)<=8388608,'Imagem deve ter até 8 MiB.');
    $info=@getimagesize($path);$types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    manual_require(is_array($info)&&isset($types[$info['mime']??''])&&$info[0]>0&&$info[1]>0&&$info[0]<=10000&&$info[1]<=10000&&$info[0]*$info[1]<=20000000,'Envie JPG, PNG ou WebP de até 20 megapixels.');
    $mime=$info['mime'];$ext=$types[$mime];
    if(class_exists('finfo')){ $fi=new finfo(FILEINFO_MIME_TYPE);manual_require($fi->file($path)===$mime,'Formato real da imagem não corresponde.');}
    // Never execute uploaded files. If GD is available, decode and re-encode to strip metadata.
    $bytes=file_get_contents($path);if($bytes===false)throw new RuntimeException('Imagem indisponível.');
    if(function_exists('imagecreatefromstring')){
        $im=@imagecreatefromstring($bytes);manual_require($im!==false,'Não foi possível decodificar a imagem.');
        ob_start();
        if($mime==='image/jpeg')$ok=imagejpeg($im,null,88);
        elseif($mime==='image/png'){imagesavealpha($im,true);$ok=imagepng($im,null,6);}
        else $ok=function_exists('imagewebp')&&imagewebp($im,null,88);
        $clean=ob_get_clean();imagedestroy($im);
        manual_require($ok&&is_string($clean)&&strlen($clean)>0&&strlen($clean)<=8388608,'Falha ao normalizar imagem.');
        $bytes=$clean;
    }
    $id=hash('sha256',$bytes);
    return manual_locked($root,function()use($root,$id,$bytes,$mime,$ext,$info,$name,$actor){
        $dir=studio_dir($root,'studio-media');manual_mkdir($dir);
        $old=studio_media_meta($root,$id);if($old)return $old;
        $total=0;foreach(glob($dir.'/*')?:[] as $p)if(is_file($p))$total+=filesize($p);
        manual_require($total+strlen($bytes)<=268435456,'Biblioteca atingiu o limite de 256 MiB.');
        $dest=$dir.'/'.$id.'.'.$ext;
        if(is_link($dest))throw new RuntimeException('Destino inválido.');
        $tmp=tempnam($dir,'.image-');if(!$tmp)throw new RuntimeException('Armazenamento indisponível.');
        try{chmod($tmp,0600);if(file_put_contents($tmp,$bytes)!==strlen($bytes)||!rename($tmp,$dest))throw new RuntimeException('Falha ao gravar imagem.');}finally{if(is_file($tmp))unlink($tmp);}
        $name=basename(str_replace('\\','/',$name));if(!manual_text($name,180))$name='Imagem '.$id;
        $m=['id'=>$id,'mime'=>$mime,'ext'=>$ext,'bytes'=>strlen($bytes),'width'=>$info[0],'height'=>$info[1],'name'=>$name,'created_at'=>gmdate('c'),'actor'=>$actor];
        manual_atomic($dir.'/'.$id.'.json',$m);return $m;
    });
}
function studio_media_send(string $root,string $id):void{
    $m=studio_media_meta($root,$id);
    if(!$m){http_response_code(404);exit;}
    $file=studio_dir($root,'studio-media').'/'.$id.'.'.$m['ext'];
    if(!hash_equals($id,hash_file('sha256',$file))){http_response_code(404);exit;}
    header('Content-Type: '.$m['mime']);header('Content-Length: '.filesize($file));
    header('Content-Disposition: inline; filename="'.$id.'.'.$m['ext'].'"');header('X-Content-Type-Options: nosniff');
    header("Content-Security-Policy: default-src 'none'; sandbox");header('Cache-Control: no-store');
    readfile($file);exit;
}
function studio_legacy_figures(array $all):array{
    $out=[];foreach($all as $a)foreach($a['figures']??[] as $f){
        if(is_string($f['src']??null)&&studio_media_from_src($f['src'])===null)$out[$f['src']]=$f['sha256']??'';
    }return $out;
}
function studio_validate(array $a,array $all,string $root,array $legacy):void{
    assert_article($a,$a['id']??'');
    manual_require(studio_id($a['id']),'ID inválido.');
    $allowed=['id','slug','title','summary','theme','tags','sections','sources','relations','figures','tableHeaders','coverImageId','revision','publishedAt','readingMinutes','firstPublishedAt'];
    manual_require(!array_diff(array_keys($a),$allowed),'Campos de publicação inválidos.');
    // Reuse original validation for texts, links and references; permit lists-only sections.
    $copy=$a;unset($copy['figures'],$copy['tableHeaders'],$copy['coverImageId'],$copy['firstPublishedAt']);
    manual_validate($copy,$all,true);
    $refs=array_fill_keys(array_column($a['sources'],'id'),true);$figIds=[];$srcs=[];
    $figures=$a['figures']??[];
    manual_require(is_array($figures)&&array_is_list($figures)&&count($figures)<=32,'Até 32 imagens por publicação.');
    foreach($figures as $f){
        manual_require(is_array($f)&&!array_diff(array_keys($f),['id','src','sha256','title','alt','caption','source_ids'])&&is_string($f['id']??null)&&preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D',$f['id'])&&!isset($figIds[$f['id']]),'ID de imagem inválido ou repetido.');
        $src=$f['src']??'';$sha=$f['sha256']??'';
        manual_require(is_string($src)&&is_string($sha)&&studio_media_id($sha)&&!isset($srcs[$src]),'Referência de imagem inválida ou repetida.');
        $mid=studio_media_from_src($src);
        if($mid!==null){manual_require($mid===$sha&&studio_media_meta($root,$mid)!==null,'Imagem não encontrada na biblioteca.');}
        else{manual_require(isset($legacy[$src])&&hash_equals($legacy[$src],$sha),'Imagem anterior não reconhecida.');}
        manual_require(manual_text($f['title']??null,180)&&manual_text($f['alt']??null,1500)&&manual_text($f['caption']??null,2000),'Informe título, descrição alternativa e legenda da imagem.');
        manual_require(is_array($f['source_ids']??null)&&array_is_list($f['source_ids']),'Referências da imagem inválidas.');
        foreach($f['source_ids'] as $ref)manual_require(is_string($ref)&&isset($refs[$ref]),'Fonte de imagem não cadastrada.');
        $figIds[$f['id']]=true;$srcs[$src]=true;
    }
    $cover=$a['coverImageId']??null;
    manual_require($cover===null||(is_string($cover)&&isset($figIds[$cover])),'Selecione uma imagem principal da galeria.');
    foreach($a['sections'] as $s){
        manual_require(!array_diff(array_keys($s),['title','kind','paragraphs','bullets','source_ids']),'Campos de seção inválidos.');
        $bullets=$s['bullets']??[];manual_require(is_array($bullets)&&array_is_list($bullets)&&count($bullets)<=200,'Lista inválida.');
        foreach($bullets as $b)manual_require(manual_text($b,20000),'Item inválido.');
        manual_require(count($s['paragraphs'])+count($bullets)>0,'Seção sem texto ou itens.');
    }
    $headers=$a['tableHeaders']??[];
    manual_require(is_array($headers)&&count($headers)<=100,'Tabelas inválidas.');
    foreach($headers as $title=>$columns){
        $matches=array_values(array_filter($a['sections'],static fn($s)=>$s['title']===$title));
        manual_require(count($matches)===1&&is_array($columns)&&array_is_list($columns)&&count($columns)>=2&&count($columns)<=12,'Cabeçalho de tabela inválido.');
        foreach($columns as $col)manual_require(manual_text($col,100),'Coluna inválida.');
        foreach($matches[0]['bullets']??[] as $line)manual_require(count(explode(' | ',$line))===count($columns),'Linha de tabela não corresponde às colunas: '.$title);
    }
}
function studio_overlay(string $root,array $base):array{
    $by=$base;$records=studio_records($root,'studio-live');$legacy=studio_legacy_figures($base);
    $candidates=$base;$conflicts=[];$accepted=[];
    foreach($records as $id=>$r)if(studio_valid_record($r,$id)){
        if(isset($base[$id])&&$base[$id]['slug']!==$r['article']['slug'])continue;
        $candidates[$id]=$r['article'];
    }
    foreach($records as $id=>$r){
        try{
            if(!studio_valid_record($r,$id))throw new RuntimeException('invalid_record');
            $a=$r['article'];
            if(isset($base[$id])){
                manual_require($a['slug']===$base[$id]['slug'],'Endereço divergente.');
                // An upstream update is never allowed to silently replace an approved Studio revision.
                if(($r['upstream_sha256']??null)!==studio_hash($base[$id]))$conflicts[$id]='upstream_changed';
            }else manual_require((int)substr($id,4)>=500,'Estudo original ausente.');
            studio_validate($a,array_values($candidates),$root,$legacy);
            $by[$id]=$a;$accepted[$id]=$r['sha256'];
        }catch(Throwable $e){error_log('estudos studio: rejected '.$id);}
    }
    foreach(array_keys($accepted) as $id)$by[$id]['relations']=array_values(array_filter($by[$id]['relations'],static fn($r)=>isset($by[$r['target_id']])));
    return ['articles'=>$by,'revisions'=>$accepted,'conflicts'=>$conflicts];
}
function studio_find(array $all,string $id):?array{foreach($all as $a)if($a['id']===$id)return $a;return null;}
function studio_token(?array $draft,?array $current):string{return $draft?studio_hash($draft):($current?studio_hash($current):'new');}
function studio_new():array{return ['id'=>'','slug'=>'','title'=>'','summary'=>'','theme'=>['id'=>'editorial-manual','label'=>'Estudos manuais'],'tags'=>[],'sections'=>[['title'=>'Introdução','kind'=>'analise','paragraphs'=>[''],'bullets'=>[],'source_ids'=>[]]],'sources'=>[],'relations'=>[],'figures'=>[],'tableHeaders'=>new stdClass(),'coverImageId'=>null,'revision'=>0,'publishedAt'=>'','readingMinutes'=>1];}
function studio_prepare(array $a,string $id,?array $current,?array $upstream,array $all,string $root):array{
    $a['id']=$id;$a['revision']=max($current['revision']??0,$upstream['revision']??0)+1;
    $a['firstPublishedAt']=$current['firstPublishedAt']??$current['publishedAt']??gmdate('c');
    $a['publishedAt']=gmdate('c');
    if($current)manual_require(($a['slug']??null)===$current['slug'],'O endereço de uma publicação não pode ser alterado.');
    $words=0;foreach($a['sections']??[] as $s)foreach(array_merge($s['paragraphs']??[],$s['bullets']??[]) as $p)if(is_string($p))$words+=count(preg_split('/\s+/u',trim($p),-1,PREG_SPLIT_NO_EMPTY)?:[]);
    $a['readingMinutes']=max(1,(int)ceil($words/200));
    studio_validate($a,$all,$root,studio_legacy_figures($all));
    return $a;
}
function studio_archive(string $root,array $article,?array $record=null):void{
    $dir=studio_dir($root,'studio-history');manual_mkdir($dir);
    $p=$dir.'/'.$article['id'].'-r'.$article['revision'].'-'.substr(studio_hash($article),0,12).'.json';
    if(!is_file($p))manual_atomic($p,$record??['format'=>'JP_STUDIO_ARCHIVE_V1','sha256'=>studio_hash($article),'article'=>$article]);
}
function studio_save(string $root,string $id,string $token,array $article,string $actor,callable $catalog,callable $upstream,bool $publish):array{
    return manual_locked($root,function()use($root,$id,$token,$article,$actor,$catalog,$upstream,$publish){
        foreach(['studio-drafts','studio-live','studio-history'] as $d)manual_mkdir(studio_dir($root,$d));
        $all=$catalog();$base=$upstream();
        $allocated=$id==='';
        if($allocated){
            manual_require($token==='new','Formulário desatualizado.');
            $used=array_fill_keys(array_column($all,'id'),true)+manual_list($root,'drafts')+manual_list($root,'published')+studio_records($root,'studio-drafts')+studio_records($root,'studio-live');
            for($n=500;$n<=999;$n++){if(!isset($used['EST-'.$n])){$id='EST-'.$n;break;}}
            manual_require($id!=='','Limite de IDs atingido.');
        }
        manual_require(studio_id($id),'ID inválido.');
        $current=studio_find($all,$id);$up=studio_find($base,$id);$draft=studio_get($root,'studio-drafts',$id);$live=studio_get($root,'studio-live',$id);
        manual_require($current!==null||$draft!==null||($allocated&&$token==='new'),'Estudo não encontrado.');
        manual_require(hash_equals(studio_token($draft,$current),$token),'Outra sessão alterou esta publicação. Reabra o editor.');
        $baseHash=$current?studio_hash($current):'new';
        if($draft)manual_require(($draft['base_sha256']??null)===$baseHash,'Publicação alterada após o início do rascunho; exporte seu texto e reabra a versão atual.');
        $upHash=$up?studio_hash($up):null;
        if($draft)manual_require(($draft['upstream_sha256']??null)===$upHash,'Origem alterada durante a edição; reabra o estudo.');
        $article['id']=$id;
        if(!$publish){
            foreach(['title','slug','summary'] as $k)manual_require(is_string($article[$k]??null),'Rascunho inválido.');
            foreach(['tags','sections','sources','relations','figures'] as $k)manual_require(is_array($article[$k]??null)&&array_is_list($article[$k]),'Estrutura de rascunho inválida.');
            manual_require(is_array($article['theme']??null)&&is_string($article['theme']['id']??null)&&is_string($article['theme']['label']??null),'Tema inválido.');
            $r=['article'=>$article,'base_sha256'=>$baseHash,'upstream_sha256'=>$upHash,'actor'=>$actor,'updated_at'=>gmdate('c')];
            manual_atomic(studio_dir($root,'studio-drafts').'/'.$id.'.json',$r);return ['id'=>$id,'published'=>false];
        }
        $a=studio_prepare($article,$id,$current,$up,$all,$root);
        if($current)studio_archive($root,$current,$live&&studio_valid_record($live,$id)&&studio_hash($current)===$live['sha256']?$live:null);
        if($up&&(!$current||studio_hash($up)!==studio_hash($current)))studio_archive($root,$up);
        $r=['format'=>'JP_STUDIO_V1','article'=>$a,'sha256'=>studio_hash($a),'upstream_sha256'=>$upHash,'actor'=>$actor,'published_at'=>gmdate('c')];
        manual_atomic(studio_dir($root,'studio-live').'/'.$id.'.json',$r);
        $p=studio_dir($root,'studio-drafts').'/'.$id.'.json';if(is_file($p))unlink($p);
        return ['id'=>$id,'published'=>true];
    });
}
