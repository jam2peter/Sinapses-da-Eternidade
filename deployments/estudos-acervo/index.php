<?php
declare(strict_types=1);
// Read-only flat-file catalogue. No request-controlled filesystem paths.
require_once __DIR__.'/manual.php';
require_once __DIR__.'/studio.php';
require_once __DIR__.'/source-images.php';
function read_json_file(string $path): array {
    if (is_link($path) || !is_file($path) || filesize($path) > 8388608) {
        throw new RuntimeException('missing_or_invalid_file');
    }
    $raw = file_get_contents($path);
    if ($raw === false) throw new RuntimeException('read_failed');
    $data = json_decode($raw, true, 128, JSON_THROW_ON_ERROR);
    if (!is_array($data)) throw new RuntimeException('invalid_json');
    return $data;
}
function assert_article(array $a, string $id): void {
    if (($a['id'] ?? '') !== $id || !preg_match('/^EST-[0-9]{3}$/D', $id)
        || !is_int($a['revision'] ?? null) || $a['revision'] < 1
        || !preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $a['slug'] ?? '')
        || !is_string($a['title'] ?? null) || !is_string($a['summary'] ?? null)
        || !is_array($a['theme'] ?? null) || !is_array($a['tags'] ?? null)
        || !is_array($a['sections'] ?? null) || !is_array($a['sources'] ?? null)
        || !is_array($a['relations'] ?? null) || !is_string($a['publishedAt'] ?? null)) {
        throw new RuntimeException('invalid_article');
    }
}
require_once dirname(__DIR__).'/estudos-organizacao/organization.php';
function load_acervo(string $root, ?string $manualRoot = null, bool $includeStudio=true, bool $publicOnly=true): array {
    $legacy = read_json_file($root . '/estudos/catalog.json');
    $byId = [];
    foreach ($legacy['articles'] as $a) {
        assert_article($a, $a['id']);
        $byId[$a['id']] = $a;
    }
    foreach ($legacy['externalArticles'] ?? [] as $ref) {
        if (!preg_match('#^\.\./(estudos-[a-z-]+/est-[0-9]{3}(?:-r[0-9]+)?\.json)$#D', $ref['src'], $m)) throw new RuntimeException('legacy_reference');
        $path = $root . '/' . $m[1];
        if (!is_file($path) || is_link($path) || !hash_equals($ref['sha256'], hash_file('sha256', $path))) throw new RuntimeException('legacy_hash');
        $a = read_json_file($path);
        assert_article($a, $ref['id']);
        $byId[$a['id']] = $a;
    }
    $independent = [];
    foreach (glob($root . '/estudos-publicacao-est-*', GLOB_ONLYDIR) ?: [] as $dir) {
        $package = basename($dir);
        if (is_link($dir) || !preg_match('/^estudos-publicacao-est-([0-9]{3})$/D', $package, $m)) continue;
        try {
            $id = 'EST-' . $m[1];
            $marker = read_json_file($dir . '/.jampeter-release.json');
            $path = $dir . '/article.json';
            $a = read_json_file($path);
            $sha = hash_file('sha256', $path);
            $manifest = hash('sha256', "article.json\0" . $sha . "\n");
            if (($marker['format'] ?? '') !== 'JAMPETER_RELEASE_MARKER_V1'
                || ($marker['target'] ?? '') !== 'apps/' . $package
                || !hash_equals($manifest, $marker['manifest_sha256'] ?? '')) throw new RuntimeException('unverified_release');
            assert_article($a, $id);
            if (isset($byId[$id])) {
                $prev = $byId[$id];
                if ($a['slug'] !== $prev['slug'] || $a['revision'] < $prev['revision']) throw new RuntimeException('stale_or_changed_slug');
                if ($a['revision'] === $prev['revision'] && $a != $prev) throw new RuntimeException('same_revision_changed');
            }
            foreach ($byId as $otherId => $other) {
                if ($otherId !== $id && $other['slug'] === $a['slug']) throw new RuntimeException('duplicate_slug');
            }
            $byId[$id] = $a;
            $independent[$id] = $sha;
        } catch (Throwable $e) {
            // A failed independent release must not erase the existing library.
            error_log('estudos: independent publication rejected: ' . $package);
        }
    }
    $manualRoot = $manualRoot ?? manual_root($root);
    $manual = [];
    $records = manual_list($manualRoot,'published');
    // Validate against all intact candidate records, then omit broken cross-links.
    $candidates=$byId;
    foreach($records as $id=>$r) if(!isset($candidates[$id])&&manual_record_valid($r,$id)) $candidates[$id]=$r['article'];
    foreach($records as $id=>$r){
        try {
            if(isset($byId[$id])||!manual_record_valid($r,$id)) throw new RuntimeException('manual_record');
            $a=$r['article'];
            assert_article($a,$id);
            manual_validate($a,array_values($candidates));
            $byId[$id]=$a;$manual[$id]=$r['sha256'];
        } catch(Throwable $e){ error_log('estudos: manual publication rejected: '.$id); }
    }
    foreach(array_keys($manual) as $id) {
        $byId[$id]['relations']=array_values(array_filter($byId[$id]['relations'],static fn($r)=>isset($byId[$r['target_id']])));
    }
    $sourceMarker=source_marker($manualRoot);$sourceEntries=$sourceMarker?source_manifest():[];
    if($sourceMarker)foreach($byId as $id=>$a)$byId[$id]=source_attach_one($manualRoot,$a,$sourceEntries);
    // EST-000 is editorially managed, but is the root, never a derived article.
    try{
        $foundation=read_json_file(__DIR__.'/foundation.json');
        assert_article($foundation,'EST-000');
        $byId['EST-000']=$foundation;
    }catch(Throwable $e){error_log('estudos: foundation unavailable');}
    $studio=['revisions'=>[],'conflicts'=>[]];
    if($includeStudio){$studio=studio_overlay($manualRoot,$byId);$byId=$studio['articles'];}
    if($sourceMarker&&$includeStudio)foreach($studio['revisions'] as $id=>$sha){
        $record=studio_get($manualRoot,'studio-live',$id);
        if($record&&strcmp($record['published_at'],$sourceMarker['published_at'])<0)$byId[$id]=source_attach_one($manualRoot,$byId[$id],$sourceEntries);
    }
    $org=$includeStudio?org_read($manualRoot):['version'=>0,'entries'=>[]];$projection=org_public($byId,$org);
    if($publicOnly)$byId=$projection['articles'];
    $foundation=$byId['EST-000']??null;unset($byId['EST-000']);
    $articles = array_values($byId);
    usort($articles, static function ($a, $b) {
        return strtotime($b['publishedAt']) <=> strtotime($a['publishedAt']) ?: strcmp($a['id'], $b['id']);
    });
    ksort($independent);
    return ['schemaVersion'=>1, 'author'=>$legacy['author'],
        'revision'=>hash('sha256', json_encode([$foundation,$articles], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)),
        'articles'=>$articles, 'foundation'=>$foundation, 'organization'=>$projection['organization'], 'externalArticles'=>[], 'tableHeaders'=>$legacy['tableHeaders'] ?? [],
        'engineVersion'=>'3.0.0', 'sourceImagesImported'=>$sourceMarker!==null, 'studioPublications'=>$studio['revisions'] ?: new stdClass(), 'studioConflicts'=>$studio['conflicts'] ?: new stdClass(), 'independentPublications'=>$independent ?: new stdClass(), 'manualPublications'=>$manual ?: new stdClass()];
}
function load_atlas(string $root, array $catalog): array {
    $atlas = read_json_file($root . '/estudos-mapa/topics.json');
    $entries = [];
    foreach ($atlas['published'] as $entry) $entries[$entry['id']] = $entry;
    $live = array_fill_keys(array_column($catalog['articles'], 'id'), true);
    $valid = $live + array_fill_keys(array_column($atlas['topics'], 'id'), true);
    $published = [];
    foreach ($catalog['articles'] as $a) {
        $entry = $entries[$a['id']] ?? null;
        if (!$entry || $entry['revision'] !== $a['revision']) {
            $group = $entry['group'] ?? $a['theme']['id'];
            if (!isset($atlas['groups'][$group])) $atlas['groups'][$group] = $a['theme']['label'];
            $links = [];
            foreach (array_slice($a['sources'], 0, 2) as $source) $links[] = ['label'=>$source['title'], 'url'=>$source['url']];
            $relations = [];
            foreach ($a['relations'] as $r) $relations[] = ['target'=>$r['target_id'], 'kind'=>$r['kind'], 'label'=>$r['label']];
            $entry = ['id'=>$a['id'], 'title'=>$a['title'], 'slug'=>$a['slug'], 'short'=>function_exists('mb_substr') ? mb_substr($a['title'],0,40) : $a['title'],
                'group'=>$group, 'state'=>$entry['state'] ?? 'acervo', 'question'=>$a['summary'],
                'imageIds'=>$entry['imageIds'] ?? [], 'status'=>'published', 'revision'=>$a['revision'],
                'sourceLinks'=>$links, 'connections'=>$relations];
        }
        $entry['connections'] = array_values(array_filter($entry['connections'], static fn($r)=>isset($valid[$r['target']]) && $r['target'] !== $a['id']));
        $published[] = $entry;
    }
    usort($published, static fn($a,$b)=>strcmp($a['id'],$b['id']));
    $atlas['published'] = $published;
    foreach($atlas['topics'] as &$topic){if(isset($topic['connections']))$topic['connections']=array_values(array_filter($topic['connections'],static fn($r)=>isset($valid[$r['target']])));}unset($topic);
    foreach($atlas['images'] as &$image){if(isset($image['published']))$image['published']=array_values(array_filter($image['published'],static fn($id)=>isset($live[$id])));}unset($image);
    $atlas['images']=array_values(array_filter($atlas['images'],static fn($image)=>!empty($image['published'])||!empty($image['topics'])));
    $atlas['imageCount']=count($atlas['images']);
    $imageIds=array_fill_keys(array_column($atlas['images'],'id'),true);
    foreach(['published','topics'] as $group)foreach($atlas[$group] as &$entry)$entry['imageIds']=array_values(array_filter($entry['imageIds'],static fn($id)=>isset($imageIds[$id])));unset($entry);
    return $atlas;
}
if(defined('JP_ESTUDOS_LIBRARY')) return;
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
try {
    $root = dirname(__DIR__);
    $catalog = load_acervo($root);
    $view = $_GET['view'] ?? 'catalog';
    if ($view === 'atlas') $result = load_atlas($root, $catalog);
    elseif ($view === 'catalog') $result = $catalog;
    elseif ($view === 'foundation' && $catalog['foundation']) $result = $catalog['foundation'];
    else { http_response_code(404); $result = ['error'=>'not_found']; }
    echo json_encode($result, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR) . "\n";
} catch (Throwable $e) {
    http_response_code(503);
    error_log('estudos: catalogue unavailable');
    echo '{"error":"catalogue_unavailable"}';
}
