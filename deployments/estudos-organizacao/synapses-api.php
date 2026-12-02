<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');header('X-Content-Type-Options: nosniff');
try{define('JP_ESTUDOS_LIBRARY',true);require dirname(__DIR__).'/estudos-acervo/index.php';require __DIR__.'/synapses.php';$apps=dirname(__DIR__);$root=manual_root($apps);$c=load_acervo($apps,$root,true,false);$all=array_merge([$c['foundation']],$c['articles']);echo manual_json(syn_project($all,org_read($root),syn_read($root)));}catch(Throwable $e){http_response_code(503);echo '{"error":"synapses_unavailable"}';}
