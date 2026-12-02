<?php
declare(strict_types=1);
require __DIR__.'/../auth/AdminAuth.php';
require __DIR__.'/../admin/knowledge.php';
use Sinapses\AdminAuth;
use Sinapses\AuthError;

ini_set('display_errors','0');
header('Cache-Control: no-store, max-age=0');
header('Content-Type: text/html; charset=UTF-8');
header("Content-Security-Policy: default-src 'none'; style-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

const SESSION_COOKIE='__Host-sde_session';
const CSRF_COOKIE='__Host-sde_csrf';
function esc(string $v):string{return htmlspecialchars($v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function validToken(mixed $v):bool{return is_string($v)&&preg_match('/^[a-f0-9]{64}$/D',$v)===1;}
function cookie(string $name,string $value,int $expiry=0):void{
    setcookie($name,$value,['expires'=>$expiry,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
}
function clearSession():void{cookie(SESSION_COOKIE,'',1);}
function csrfNew():string{$v=bin2hex(random_bytes(32));cookie(CSRF_COOKIE,$v);return $v;}
function csrfField(string $token):string{return '<input type="hidden" name="csrf" value="'.esc($token).'">';}
function redirect(string $page):never{
    header('Location: ./?page='.$page,true,303);
    exit;
}
function render(string $title,string $body,int $status=200):never{
    http_response_code($status);
    echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.esc($title).' — Sinapses da Eternidade</title><link rel="stylesheet" href="./assets/auth.css"></head><body><main><header><span class="mark" aria-hidden="true">✦</span><div><p class="eyebrow">SINAPSES DA ETERNIDADE</p><p class="sub">Ambiente administrativo</p></div></header><section class="panel"><h1>'.esc($title).'</h1>'.$body.'</section><footer>Gestão do conhecimento · Acesso restrito</footer></main></body></html>';
    exit;
}
function field(string $name,string $label,string $auto):string{
    return '<label for="'.esc($name).'">'.esc($label).'</label><input id="'.esc($name).'" name="'.esc($name).'" type="password" autocomplete="'.esc($auto).'" maxlength="128" required>';
}
function loginView(string $csrf,bool $error=false):never{
    render('Entrar',($error?'<p class="error" role="alert">Não foi possível entrar. Verifique os dados ou tente novamente mais tarde.</p>':'<p>Entre com a sua conta administrativa.</p>').'<form method="post" action="./?page=login">'.csrfField($csrf).'<label for="username">Usuário</label><input id="username" name="username" autocomplete="username" maxlength="64" value="admin" required>'.field('password','Senha','current-password').'<button>Entrar</button></form>',$error?401:200);
}
function rotateView(string $csrf,bool $error=false):never{
    render('Alterar senha',($error?'<p class="error" role="alert">Não foi possível alterar a senha. Confira a senha atual e a confirmação.</p>':'<p>No primeiro acesso, a alteração da senha é obrigatória. O painel permanece bloqueado até a conclusão.</p>').'<form method="post" action="./?page=change">'.csrfField($csrf).field('current','Senha atual','current-password').field('replacement','Nova senha','new-password').field('confirm','Confirmar nova senha','new-password').'<p class="hint">Escolha uma senha longa, exclusiva e diferente da temporária (mínimo de 15 bytes UTF-8).</p><button>Alterar senha</button></form><form class="secondary" method="post" action="./?page=logout">'.csrfField($csrf).'<button>Sair</button></form>',$error?400:200);
}
function auth():AdminAuth{
    $schema=getenv('SDE_DB_NAME');
    $host=getenv('SDE_DB_HOST');
    $user=getenv('SDE_AUTH_DB_USER');
    $password=getenv('SDE_AUTH_DB_PASSWORD');
    if(!is_string($schema)||!preg_match('/^[A-Za-z0-9_]{1,64}$/D',$schema)||$host!=='127.0.0.1'||!$user||!$password)throw new RuntimeException('CONFIG_REQUIRED');
    $db=new PDO('mysql:host=127.0.0.1;dbname='.$schema.';charset=utf8mb4',$user,$password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES=>false]);
    if($db->query('SELECT DATABASE()')->fetchColumn()!==$schema)throw new RuntimeException('SCHEMA_MISMATCH');
    return new AdminAuth($db);
}
function gate(AdminAuth $auth,string $token):string{
    try{$auth->requireAdmin($token);return 'panel';}
    catch(AuthError $e){
        if($e->getMessage()==='PASSWORD_CHANGE_REQUIRED')return 'change';
        if($e->getMessage()==='AUTH_REQUIRED')return 'login';
        throw $e;
    }
}
function postValue(string $name):string{
    $value=$_POST[$name]??null;
    if(!is_string($value)||strlen($value)>128||str_contains($value,"\0"))throw new AuthError('INVALID_INPUT');
    return $value;
}

try{
    // The web server, not an untrusted X-Forwarded-Proto header, asserts TLS.
    // Explicit loopback-only CI harness; never enabled on a deployed server.
    $test=PHP_SAPI==='cli-server'&&getenv('RUNNER_ENVIRONMENT')==='github-hosted'&&getenv('SDE_HTTP_TEST')==='1'&&getenv('SDE_DB_NAME')==='sinapses_web_ci'&&($_SERVER['REMOTE_ADDR']??'')==='127.0.0.1'&&($_SERVER['HTTP_HOST']??'')==='127.0.0.1:8765';
    if(($_SERVER['HTTPS']??'')!=='on'&&!$test)render('Conexão segura necessária','<p>O acesso administrativo exige HTTPS.</p>',403);
    if(!$test)header('Strict-Transport-Security: max-age=31536000');
    $method=$_SERVER['REQUEST_METHOD']??'';
    if(!in_array($method,['GET','POST'],true)){header('Allow: GET, POST');render('Método não permitido','<p>Solicitação inválida.</p>',405);}
    $page=$_GET['page']??'panel';
    if(!is_string($page)||!in_array($page,['login','change','panel','logout','knowledge'],true))render('Página não encontrada','<p>Solicitação inválida.</p>',404);
    if($method==='POST'){
        if(!in_array($page,['login','change','logout','knowledge'],true))render('Método não permitido','<p>Solicitação inválida.</p>',405);
        if((int)($_SERVER['CONTENT_LENGTH']??0)>($page==='knowledge'?65536:8192))render('Solicitação muito grande','<p>Limite de entrada excedido.</p>',413);
        if(!str_starts_with(strtolower($_SERVER['CONTENT_TYPE']??''),'application/x-www-form-urlencoded'))render('Formato não permitido','<p>Solicitação inválida.</p>',415);
        $csrf=$_COOKIE[CSRF_COOKIE]??null;$given=$_POST['csrf']??null;
        if(!validToken($csrf)||!validToken($given)||!hash_equals($csrf,$given))render('Solicitação recusada','<p>Atualize a página e tente novamente.</p>',403);
    }else{
        if($page==='logout'){header('Allow: POST');render('Método não permitido','<p>Use o botão Sair.</p>',405);}
        $csrf=$_COOKIE[CSRF_COOKIE]??null;
        if(!validToken($csrf))$csrf=csrfNew();
    }
    $token=$_COOKIE[SESSION_COOKIE]??'';
    if(!validToken($token))$token='';
    $auth=auth();
    $state=gate($auth,$token);
    if($page==='knowledge'){
        if($state!=='panel')redirect($state);
        knowledgePage($method,$csrf,$auth->requireAdmin($token));
    }
    if($method==='GET'){
        if($page==='login'&&$state==='login')loginView($csrf);
        if($page==='change'&&$state==='change')rotateView($csrf);
        if($page!=='panel'||$state!=='panel')redirect($state);
        render('Painel administrativo','<p class="success" role="status">Acesso administrativo confirmado.</p><p>Você está conectado como <strong>admin</strong>. Selecione um módulo para administrar o conhecimento.</p><nav><a href="./?page=knowledge&amp;kind=node">Informações</a> · <a href="./?page=knowledge&amp;kind=edge">Sinapses</a></nav><form method="post" action="./?page=logout">'.csrfField($csrf).'<button>Sair</button></form>');
    }
    if($page==='login'){
        if($state!=='login')redirect($state);
        $result=$auth->login(postValue('username'),postValue('password'));
        if(!$result)loginView($csrf,true);
        cookie(SESSION_COOKIE,$result['token'],$result['expires_at']);
        csrfNew();
        redirect($result['must_change_password']?'change':'panel');
    }
    if($page==='logout'){
        if($token!=='')$auth->logout($token);
        clearSession();csrfNew();redirect('login');
    }
    if($state!=='change')redirect($state);
    try{
        $new=postValue('replacement');
        if($new!==postValue('confirm'))throw new AuthError('MISMATCH');
        $auth->changePassword($token,postValue('current'),$new);
    }catch(AuthError $e){
        // A wrong current password invalidates this session rather than allowing repeated guesses.
        if($e->getMessage()==='AUTH_REQUIRED'){
            $auth->logout($token);clearSession();csrfNew();redirect('login');
        }
        rotateView($csrf,true);
    }
    clearSession();csrfNew();redirect('login');
}catch(AuthError $e){render('Solicitação recusada','<p>Não foi possível completar a solicitação.</p>',403);}
catch(Throwable $e){render('Serviço indisponível','<p>O ambiente administrativo não está disponível.</p>',503);}
