<?php
declare(strict_types=1);
if(!defined('JP_STUDIO_AUTHORIZED')){http_response_code(404);exit;}
if(isset($_GET['synapses'])||$action==='synapses_save'){require __DIR__.'/synapses-admin.php';exit;}
$all=$catalog();$record=org_read($root);$entries=org_complete($all,$record);$error='';
if($post){
    if($action!=='organization_save')stop(400,'Ação inválida.');
    try{
        $version=filter_var($_POST['version']??null,FILTER_VALIDATE_INT);
        manual_require(is_int($version),'Versão inválida.');
        $requested=[];foreach($_POST['state']??[] as $id=>$state){
            $requested[$id]=['state'=>$state,'parent'=>$_POST['parent'][$id]??null,'target'=>$_POST['target'][$id]??null,'confirmed'=>($_POST['confirmed'][$id]??'')==='yes'];
        }
        org_save($root,$version,$requested,$actor,$catalog);audit($pdo,$actor,'estudos.organization.save','PASS');
        header('Location: ./?organization=1&saved=1',true,303);exit;
    }catch(InvalidArgumentException $e){$error=$e->getMessage();}catch(Throwable $e){$error='Não foi possível salvar a organização.';}
}
head_page('Organização e publicação — Eternidade Studio');
echo '<section class="panel"><h1>Organização e publicação</h1><p>Defina estado, pai na árvore e destino de cada estudo. Altere vários registros de uma vez para mover os filhos. O conteúdo e as revisões permanecem intactos.</p><p><a href="./">Voltar ao Studio</a> · <a href="?organization=1&amp;synapses=1">Sinapses</a> · <a href="../estudos/#mapa">Árvore pública ↗</a></p>';
if($error)echo '<p class="error" role="alert">'.h($error).'</p>';
if(isset($_GET['saved']))echo '<p class="success">Organização salva.</p>';
echo '<form method="post">'.csrf().'<input type="hidden" name="action" value="organization_save"><input type="hidden" name="version" value="'.(int)$record['version'].'">';
foreach($all as $a){
    $id=$a['id'];$e=$entries[$id];echo '<fieldset style="margin:1rem 0;border:1px solid #cdd5c7;padding:1rem"><legend>'.h($id.' · '.$a['title']).'</legend>';
    if($id==='EST-000'){echo '<p>Alicerce permanente — público ativo.</p></fieldset>';continue;}
    echo '<label>Estado<select name="state['.h($id).']">';
    foreach(['active'=>'Público ativo','disabled'=>'Desativado','consolidated'=>'Consolidado'] as $k=>$v)echo '<option value="'.$k.'"'.($e['state']===$k?' selected':'').'>'.h($v).'</option>';
    echo '</select></label>';
    foreach(['parent'=>'Estudo pai (se ativo)','target'=>'Destino (se consolidado)'] as $key=>$title){
        echo '<label>'.h($title).'<select name="'.$key.'['.h($id).']"><option value="">Selecione</option>';
        foreach($all as $other)if($other['id']!==$id&&($key!=='target'||$other['id']!=='EST-000'))echo '<option value="'.h($other['id']).'"'.(($e[$key]??null)===$other['id']?' selected':'').'>'.h($other['id'].' · '.$other['title']).'</option>';
        echo '</select></label>';
    }
    echo '<label class="check"><input type="checkbox" name="confirmed['.h($id).']" value="yes"> Confirmo que o destino já incorpora todo o conteúdo, fontes e imagens relevantes.</label></fieldset>';
}
echo '<button>Salvar organização</button></form><p>Estudos desativados e consolidados deixam de aparecer no catálogo público. Arquivos estáticos históricos continuam acessíveis por URLs diretas enquanto não forem migrados para armazenamento privado.</p></section>';foot_page();
