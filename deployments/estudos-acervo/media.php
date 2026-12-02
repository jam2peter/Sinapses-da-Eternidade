<?php
declare(strict_types=1);
define('JP_ESTUDOS_LIBRARY',true);require __DIR__.'/index.php';
$id=is_string($_GET['id']??null)?$_GET['id']:'';
if(!studio_media_id($id)){http_response_code(404);exit;}
try{
    $apps=dirname(__DIR__);$root=manual_root($apps);$catalog=load_acervo($apps,$root);
    foreach(array_filter(array_merge([$catalog['foundation']??null],$catalog['articles'])) as $a)foreach($a['figures']??[] as $f){
        if(studio_media_from_src($f['src'])===$id&&($f['sha256']??null)===$id)studio_media_send($root,$id);
    }
}catch(Throwable $e){error_log('estudos: media unavailable');}
http_response_code(404);
