<?php
declare(strict_types=1);
function source_manifest():array{
    $v=read_json_file(__DIR__.'/source-manifest.json');
    return $v['images'];
}
function source_marker(string $root):?array{
    $p=$root.'/source-import-20261128.json';
    if(!is_file($p))return null;
    try{$m=read_json_file($p);return ($m['manifest']??'')===hash_file('sha256',__DIR__.'/source-manifest.json')&&is_string($m['published_at']??null)?$m:null;}catch(Throwable $e){return null;}
}
function source_entry(string $id):array{
    foreach(source_manifest() as $m)if($m['id']===$id)return $m;
    throw new InvalidArgumentException('Imagem não pertence ao inventário.');
}
function source_part(string $root,array $m):string{
    return $root.'/source-incoming/'.$m['sha256'].'.part';
}
function source_stored(string $root,array $m,bool $verify=false):bool{
    $meta=studio_media_meta($root,$m['sha256']);
    if(!$meta||$meta['bytes']!==$m['bytes'])return false;
    return !$verify||hash_equals($m['sha256'],hash_file('sha256',studio_dir($root,'studio-media').'/'.$m['sha256'].'.'.$meta['ext']));
}
function source_status(string $root):array{
    $items=[];
    foreach(source_manifest() as $m){
        $p=source_part($root,$m);
        $items[$m['id']]=['stored'=>source_stored($root,$m),'offset'=>is_file($p)&&!is_link($p)?filesize($p):0];
    }
    return ['items'=>$items,'published'=>source_marker($root)!==null];
}
function source_chunk(string $root,array $m,int $offset,string $tmp,string $actor):array{
    manual_require(is_file($tmp)&&!is_link($tmp),'Parte ausente.');
    $size=filesize($tmp);
    manual_require($size>0&&$size<=524288&&$offset>=0&&$offset+$size<=$m['bytes'],'Tamanho de parte inválido.');
    return manual_locked($root,function()use($root,$m,$offset,$tmp,$actor,$size){
        if(source_stored($root,$m,true))return ['stored'=>true,'offset'=>$m['bytes']];
        $dir=$root.'/source-incoming';manual_mkdir($dir);
        $p=source_part($root,$m);
        if(is_link($p))throw new RuntimeException('Destino inválido.');
        $at=is_file($p)?filesize($p):0;
        manual_require($at===$offset,'Parte fora de ordem. Reinicie a importação para retomar.');
        $data=file_get_contents($tmp);if($data===false||strlen($data)!==$size)throw new RuntimeException('Parte ilegível.');
        $h=fopen($p,'c+b');if(!$h)throw new RuntimeException('Falha de gravação.');
        try{chmod($p,0600);if(fseek($h,$offset)!==0||fwrite($h,$data)!==$size){ftruncate($h,$offset);throw new RuntimeException('Falha de gravação.');}fflush($h);}finally{fclose($h);}
        $next=$offset+$size;
        if($next<$m['bytes'])return ['stored'=>false,'offset'=>$next];
        if(!hash_equals($m['sha256'],hash_file('sha256',$p))){unlink($p);throw new InvalidArgumentException('SHA-256 não corresponde ao original.');}
        $info=@getimagesize($p);$types=['image/png'=>'png','image/jpeg'=>'jpg'];
        manual_require(is_array($info)&&isset($types[$info['mime']??''])&&$info[0]>0&&$info[1]>0&&$info[0]*$info[1]<=20000000,'Imagem original inválida.');
        $mime=$info['mime'];$ext=$types[$mime];if(class_exists('finfo'))manual_require((new finfo(FILEINFO_MIME_TYPE))->file($p)===$mime,'Formato inválido.');
        $media=studio_dir($root,'studio-media');manual_mkdir($media);
        $total=0;foreach(glob($media.'/*')?:[] as $file)if(is_file($file))$total+=filesize($file);
        manual_require($total+$m['bytes']<=268435456,'Limite de armazenamento da biblioteca.');
        $dest=$media.'/'.$m['sha256'].'.'.$ext;if(is_link($dest)||!rename($p,$dest))throw new RuntimeException('Falha ao guardar original.');
        manual_atomic($media.'/'.$m['sha256'].'.json',['id'=>$m['sha256'],'mime'=>$mime,'ext'=>$ext,'bytes'=>$m['bytes'],'width'=>$info[0],'height'=>$info[1],'name'=>basename($m['file']),'created_at'=>gmdate('c'),'actor'=>$actor]);
        return ['stored'=>true,'offset'=>$next];
    });
}
function source_publish(string $root,array $articles,string $actor):array{
    return manual_locked($root,function()use($root,$articles,$actor){
        $ids=array_fill_keys(array_column($articles,'id'),true);$links=0;
        foreach(source_manifest() as $m){
            manual_require(source_stored($root,$m,true),'Ainda falta o original '.$m['id'].'.');
            foreach($m['studies'] as $id){manual_require(isset($ids[$id]),'Estudo de destino ausente.');$links++;}
        }
        if(!source_marker($root))manual_atomic($root.'/source-import-20261128.json',['manifest'=>hash_file('sha256',__DIR__.'/source-manifest.json'),'published_at'=>gmdate('c'),'actor'=>$actor]);
        return ['published'=>true,'images'=>count(source_manifest()),'links'=>$links];
    });
}
function source_attach_one(string $root,array $a,array $entries):array{
    $original=$a['figures']??[];$figures=$original;$seen=array_fill_keys(array_column($figures,'sha256'),true);$ids=array_fill_keys(array_column($figures,'id'),true);
    foreach($entries as $m){
        if(!in_array($a['id'],$m['studies'],true)||isset($seen[$m['sha256']])||!source_stored($root,$m))continue;
        $id=strtolower($m['id']);if(isset($ids[$id]))$id.='-original';
        $figures[]=['id'=>$id,'src'=>studio_media_src($m['sha256']),'sha256'=>$m['sha256'],'title'=>$m['title'],'alt'=>$m['title'],'caption'=>'Material visual original da investigação ('.$m['id'].'). Documento de trabalho; analogias e hipóteses não equivalem a comprovação científica.','source_ids'=>[]];
        $seen[$m['sha256']]=true;$ids[$id]=true;
    }
    if($figures!==$original){
        $a['figures']=$figures;
        if(!$original&&!isset($a['coverImageId'])){
            $preferred=['EST-024'=>'img-026','EST-011'=>'img-013','EST-017'=>'img-014','EST-019'=>'img-015','EST-013'=>'img-002','EST-012'=>'img-004','EST-010'=>'img-012','EST-014'=>'img-003','EST-020'=>'img-005'];
            $pick=$preferred[$a['id']]??$figures[0]['id'];
            $a['coverImageId']=in_array($pick,array_column($figures,'id'),true)?$pick:$figures[0]['id'];
        }
    }
    return $a;
}
