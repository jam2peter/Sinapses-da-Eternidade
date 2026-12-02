<?php
declare(strict_types=1);
// Disposable MySQL runner only. No production configuration or secrets.
function check(bool $ok, string $label): void {
    if (!$ok) { throw new RuntimeException($label . ' FAIL'); }
    echo $label . " PASS\n";
}
function uid(int $domain, int $n): string {
    return sprintf('%08x-0000-4000-8000-%012x', $domain, $n);
}
function rejects(callable $op): bool {
    try { $op(); } catch (PDOException $e) { return $e->getCode() === '23000'; }
    return false;
}
function neighborhood(PDO $db, string $root): array {
    // Filter both nodes and edges at every expansion, not after traversal.
    // UNION DISTINCT deduplicates (id, depth); depth bound terminates cycles.
    $q = $db->prepare("WITH RECURSIVE walk(id, depth) AS (
        SELECT id, 0 FROM pilot_nodes WHERE id=? AND visibility='public'
        UNION DISTINCT
        SELECT e.target_id, w.depth+1 FROM walk w
        JOIN pilot_edges e ON e.source_id=w.id AND e.visibility='public'
        JOIN pilot_nodes n ON n.id=e.target_id AND n.visibility='public'
        WHERE w.depth<3
    ) SELECT id, MIN(depth) AS hops FROM walk GROUP BY id ORDER BY hops,id LIMIT 100");
    $q->execute([$root]);
    return $q->fetchAll(PDO::FETCH_ASSOC);
}
$db = new PDO('mysql:host=127.0.0.1;port=3306;dbname=sinapses_pilot;charset=utf8mb4',
    'pilot', 'synthetic-ci-only', [
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES=>false,
        PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    ]);
check($db->query('SELECT DATABASE()')->fetchColumn()==='sinapses_pilot','DISPOSABLE_SCHEMA');
check((int)$db->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()")->fetchColumn()===0,'EMPTY_SCHEMA');
$schema=file_get_contents(__DIR__.'/schema.sql');
if ($schema===false) throw new RuntimeException('schema missing');
foreach (explode(';',$schema) as $sql) {
    $sql=trim($sql); if ($sql!=='') $db->exec($sql);
}
$node=$db->prepare("INSERT INTO pilot_nodes(id,kind,title,body,epistemic,visibility) VALUES (?,'concept',?,?,'hypothesis',?)");
$edge=$db->prepare("INSERT INTO pilot_edges(id,source_id,target_id,kind,justification,epistemic,visibility) VALUES (?,?,?,'analogy','synthetic fixture','hypothesis',?)");
$a=uid(1,1);$b=uid(1,2);$hidden=uid(1,3);$beyond=uid(1,4);$privateEdgeTarget=uid(1,5);
foreach ([[$a,'public'],[$b,'public'],[$hidden,'private'],[$beyond,'public'],[$privateEdgeTarget,'public']] as [$id,$vis]) {
    $node->execute([$id,'Fixture '.$id,'עברית — informação sintética',$vis]);
}
foreach ([[$a,$b,'public'],[$b,$a,'public'],[$a,$hidden,'public'],[$hidden,$beyond,'public'],[$a,$privateEdgeTarget,'private']] as $k=>[$s,$t,$v]) {
    $edge->execute([uid(2,$k+1),$s,$t,$v]);
}
$got=array_column(neighborhood($db,$a),'id');
check($got===[$a,$b],'CYCLE_AND_PRIVATE_PATH_FILTER');
check(neighborhood($db,$hidden)===[],'PRIVATE_ROOT_FILTER');
check(rejects(fn()=> $edge->execute([uid(2,99),$a,uid(1,99),'public'])),'ORPHAN_REJECTED');
$ref=uid(3,1);$resource=uid(4,1);$hash=hash('sha256','synthetic file');
$db->prepare("INSERT INTO pilot_references(id,title,author,visibility) VALUES (?,?,?,'private')")->execute([$ref,'Synthetic reference','Fixture author']);
$db->prepare("INSERT INTO pilot_resources(id,sha256,media_type,original_name) VALUES (?,?,'text/plain','fixture.txt')")->execute([$resource,$hash]);
check(rejects(fn()=> $db->prepare("INSERT INTO pilot_resources(id,sha256,media_type,original_name) VALUES (?,?,'text/plain','duplicate.txt')")->execute([uid(4,2),$hash])),'HASH_DEDUPLICATION');
$db->prepare('INSERT INTO pilot_node_refs VALUES (?,?,?)')->execute([$a,$ref,'p. 1']);
$db->prepare('INSERT INTO pilot_edge_refs VALUES (?,?,?)')->execute([uid(2,1),$ref,'p. 2']);
$db->prepare('INSERT INTO pilot_node_resources VALUES (?,?)')->execute([$a,$resource]);
$db->prepare('INSERT INTO pilot_node_resources VALUES (?,?)')->execute([$b,$resource]);
$db->prepare('INSERT INTO pilot_edge_resources VALUES (?,?)')->execute([uid(2,1),$resource]);
check((int)$db->query('SELECT COUNT(*) FROM pilot_node_refs')->fetchColumn()===1 &&
      (int)$db->query('SELECT COUNT(*) FROM pilot_edge_refs')->fetchColumn()===1,'PROVENANCE_NODE_EDGE');
check((int)$db->query('SELECT COUNT(*) FROM pilot_node_resources')->fetchColumn()===2 &&
      (int)$db->query('SELECT COUNT(*) FROM pilot_edge_resources')->fetchColumn()===1 &&
      (int)$db->query('SELECT COUNT(*) FROM pilot_resources')->fetchColumn()===1,'RESOURCE_REUSE');
$db->beginTransaction();
$node->execute([uid(1,98),'Rollback','fixture','private']);
$db->rollBack();
$q=$db->prepare('SELECT COUNT(*) FROM pilot_nodes WHERE id=?');
$q->execute([uid(1,98)]);
check((int)$q->fetchColumn()===0,'TRANSACTION_ROLLBACK');
$scenarios=[1000,10000,100000];
$totalNodes=5; $totalEdges=5;
foreach ($scenarios as $case=>$n) {
    $nd=10+$case;$ed=20+$case;
    $start=hrtime(true);
    $db->beginTransaction();
    for ($i=0;$i<$n;$i++) {
        $node->execute([uid($nd,$i),'Fixture '.$i,'synthetic','public']);
    }
    for ($i=0;$i<$n;$i++) {
        for ($j=1;$j<=5;$j++) {
            // Deterministic mixed offsets. Within each synthetic component.
            $target=($i+($j*$j*17)+1)%$n;
            $edge->execute([uid($ed,$i*5+$j),uid($nd,$i),uid($nd,$target),'public']);
        }
    }
    $db->commit();
    $ingestMs=(hrtime(true)-$start)/1e6;
    $totalNodes+=$n; $totalEdges+=5*$n;
    check((int)$db->query('SELECT COUNT(*) FROM pilot_nodes')->fetchColumn()===$totalNodes,'CUMULATIVE_NODE_COUNT');
    check((int)$db->query('SELECT COUNT(*) FROM pilot_edges')->fetchColumn()===$totalEdges,'CUMULATIVE_EDGE_COUNT');
    $times=[];
    for ($j=0;$j<20;$j++) {
        $root=uid($nd,($j*97)%$n);
        $start=hrtime(true);
        $rows=neighborhood($db,$root);
        $times[]=(hrtime(true)-$start)/1e6;
        if (count($rows)<2 || count($rows)>100 || $rows[0]['id']!==$root) throw new RuntimeException('BOUNDED_NEIGHBORHOOD FAIL');
    }
    sort($times);
    printf("BENCH nodes=%d edges=%d ingest_ms=%.1f p50_ms=%.3f p95_ms=%.3f samples=20 limit=100 depth=3 total_nodes=%d total_edges=%d\n",$n,5*$n,$ingestMs,$times[9],$times[18],$totalNodes,$totalEdges);
}
echo "MYSQL_GRAPH_PILOT PASS\n";
