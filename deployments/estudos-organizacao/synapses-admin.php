<?php
declare(strict_types=1);
if(!defined('JP_STUDIO_AUTHORIZED')){http_response_code(404);exit;}
require_once __DIR__.'/synapses.php';
$all=$catalog();$by=array_column($all,null,'id');$record=syn_read($root);$ports=$record['ports'];$id=is_string($_GET['port']??null)?$_GET['port']:'';$error='';
if($post){
    if($action!=='synapses_save')stop(400,'Ação inválida.');
    try{$version=filter_var($_POST['version']??null,FILTER_VALIDATE_INT);manual_require(is_int($version),'Versão inválida.');$p=syn_save($root,$version,(string)($_POST['id']??''),$_POST,$actor,$catalog);audit($pdo,$actor,'estudos.synapses.save','PASS',$p['origin']);header('Location: ./?organization=1&synapses=1&port='.rawurlencode($p['id']).'&saved=1',true,303);exit;}catch(InvalidArgumentException $e){$error=$e->getMessage();}catch(Throwable $e){$error='Não foi possível salvar a porta.';}
}
$p=$ports[$id]??['id'=>'','origin'=>'EST-000','title'=>'','question'=>'','tags'=>[],'kind'=>'hipotese','state'=>'open','priority'=>'normal','target'=>null,'answer'=>''];
head_page('Sinapses — Eternidade Studio');
echo '<section class="panel"><h1>Sinapses · Rede de investigação</h1><p><a href="./">Studio</a> · <a href="?organization=1">Organização</a> · <a href="../estudos/#sinapses">Rede pública ↗</a></p>';
if($error)echo '<p class="error" role="alert">'.h($error).'</p>';if(isset($_GET['saved']))echo '<p class="success">Porta salva.</p>';
echo '<details><summary>Portas cadastradas ('.count($ports).')</summary><p><a href="?organization=1&amp;synapses=1">+ Nova porta</a></p>';
foreach($ports as $v)echo '<p><a href="?organization=1&amp;synapses=1&amp;port='.h($v['id']).'">'.h($v['id'].' · '.$v['title'].' · '.syn_states()[$v['state']]).'</a></p>';
echo '</details><h2>'.h($p['id']?:'Nova porta').'</h2><form method="post">'.csrf().'<input type="hidden" name="action" value="synapses_save"><input type="hidden" name="version" value="'.(int)$record['version'].'"><input type="hidden" name="id" value="'.h($p['id']).'">';
foreach(['origin'=>'Estudo de origem','target'=>'Estudo resultante (se vinculada)'] as $k=>$label){echo '<label>'.h($label).'<select name="'.$k.'"'.($k==='origin'&&$p['id']?' disabled':'').'><option value="">Selecione</option>';foreach($all as $a)echo '<option value="'.h($a['id']).'"'.($p[$k]===$a['id']?' selected':'').'>'.h($a['id'].' · '.$a['title']).'</option>';echo '</select></label>';}
echo '<label>Nome<input name="title" required maxlength="120" value="'.h($p['title']).'"></label><label>Pergunta<textarea name="question" required rows="4">'.h($p['question']).'</textarea></label><label>Tags separadas por vírgulas<input name="tags" value="'.h(implode(', ',$p['tags'])).'"></label>';
foreach(['kind'=>['fonte'=>'Fonte','tradicao'=>'Tradição','analise'=>'Análise','hipotese'=>'Hipótese'],'state'=>syn_states(),'priority'=>['low'=>'Baixa','normal'=>'Normal','high'=>'Alta']] as $k=>$options){echo '<label>'.h(['kind'=>'Natureza','state'=>'Estado','priority'=>'Prioridade'][$k]).'<select name="'.$k.'">';foreach($options as $v=>$label)echo '<option value="'.$v.'"'.($p[$k]===$v?' selected':'').'>'.h($label).'</option>';echo '</select></label>';}
echo '<label>Resposta ou nota de investigação (pública se a porta estiver visível)<textarea name="answer" rows="5">'.h($p['answer']).'</textarea></label><button>Salvar porta</button></form><p>IDs e origem são permanentes. Portas descartadas ficam no histórico e não aparecem publicamente.</p></section>';foot_page();
