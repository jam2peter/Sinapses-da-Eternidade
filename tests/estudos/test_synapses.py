import tempfile,subprocess,unittest
from scripts.estudos.build import ROOT
class Synapses(unittest.TestCase):
    def test_lifecycle_and_projection(self):
        with tempfile.TemporaryDirectory() as d:
            code=r'''
define('JP_ESTUDOS_LIBRARY',true);require $argv[1];require dirname($argv[1],2).'/estudos-organizacao/synapses.php';
$apps=$argv[2];$root=$argv[3].'/editorial';
$all=static function()use($apps,$root){$c=load_acervo($apps,$root,true,false);return array_merge([$c['foundation']],$c['articles']);};
function ck($v){if(!$v)throw new RuntimeException('assert');}
$r=syn_read($root);ck(count($r['ports'])===34);
$p=syn_save($root,0,'',['origin'=>'EST-024','title'=>'Teste','question'=>'Pergunta?','tags'=>'DNA, DNA','kind'=>'hipotese','state'=>'open','priority'=>'high'],'test',$all);ck($p['id']==='EST-024-P007');ck($p['tags']===['DNA']);
try{syn_save($root,0,'',[],'test',$all);throw new RuntimeException('stale');}catch(InvalidArgumentException $e){}
org_save($root,0,['EST-015'=>['state'=>'consolidated','target'=>'EST-014','confirmed'=>true],'EST-022'=>['state'=>'disabled']],'test',$all);
$public=syn_project($all(),org_read($root),syn_read($root));$by=array_column($public['ports'],null,'id');ck($by['EST-015-P001']['owner']==='EST-014');ck(!isset($by['EST-022-P001']));ck(count($public['studies'])===21);$active=array_fill_keys(array_column($public['studies'],'id'),true);ck(count($public['relations'])>0);foreach($public['relations'] as $e)ck(isset($active[$e['source']],$active[$e['target']]));
$p=syn_save($root,1,$p['id'],['title'=>'Teste','question'=>'Pergunta?','tags'=>'DNA','kind'=>'hipotese','state'=>'discarded','priority'=>'high'],'test',$all);ck(!isset(array_column(syn_project($all(),org_read($root),syn_read($root))['ports'],null,'id')[$p['id']]));ck(count(glob($root.'/synapses-history/*.json'))===2);echo 'PASS';
'''
            self.assertEqual(subprocess.check_output(['php','-r',code,str(ROOT/'deployments/estudos-acervo/index.php'),str(ROOT/'deployments'),d],text=True),'PASS')
