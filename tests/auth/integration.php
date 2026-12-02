<?php
declare(strict_types=1);
require __DIR__.'/../../app/auth/AdminAuth.php';
use Sinapses\AdminAuth;
use Sinapses\AuthError;
function check(bool $ok,string $label):void{
    if(!$ok)throw new RuntimeException($label);
    echo $label." PASS\n";
}
function denied(callable $op,string $code):bool{
    try{$op();}catch(AuthError $e){return $e->getMessage()===$code;}return false;
}
function db(string $user):PDO{
    if(getenv('RUNNER_ENVIRONMENT')!=='github-hosted'||getenv('SDE_AUTH_TEST')!=='1')throw new RuntimeException('DISPOSABLE_RUNNER_REQUIRED');
    $p=new PDO('mysql:host=127.0.0.1;port=3306;dbname=sinapses_storage_ci;charset=utf8mb4',$user,'synthetic-ci-only',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    if($p->query('SELECT DATABASE()')->fetchColumn()!=='sinapses_storage_ci')throw new RuntimeException('SCHEMA_GUARD');
    return $p;
}
try{
    $installer=db('sde_bootstrap_ci');$runtime=db('sde_auth_ci');
    $auth=new AdminAuth($runtime);$boot=new AdminAuth($installer);
    $temporary=bin2hex(random_bytes(24));$replacement=bin2hex(random_bytes(24));
    check(denied(fn()=>$boot->bootstrap('admin'),'PASSWORD_POLICY'),'WEAK_BOOTSTRAP_DENIED');
    $boot->bootstrap($temporary);
    $record=$runtime->query("SELECT * FROM sde_users WHERE username='admin'")->fetch(PDO::FETCH_ASSOC);
    check($record['role_code']==='admin'&&(int)$record['must_change']===1&&password_get_info($record['password_hash'])['algoName']==='argon2id'&&password_verify($temporary,$record['password_hash'])&&$record['password_hash']!==$temporary,'ADMIN_BOOTSTRAP_HASHED');
    $duplicate=false;try{$boot->bootstrap($replacement);}catch(PDOException $e){$duplicate=$e->getCode()==='23000';}
    check($duplicate,'BOOTSTRAP_CANNOT_RESET_ACCOUNT');
    check($auth->login('unknown',$temporary)===null&&$auth->login('admin','wrong-password')===null,'INVALID_LOGIN_DENIED');
    $first=$auth->login('admin',$temporary);
    check(is_array($first)&&$first['must_change_password']===true,'FIRST_LOGIN_RESTRICTED');
    $token=$first['token'];
    $stored=$runtime->query('SELECT token_hash FROM sde_auth_sessions')->fetchColumn();
    check($stored===hash('sha256',$token)&&$stored!==$token,'SESSION_TOKEN_HASHED');
    check(denied(fn()=>$auth->requireAdmin($token),'PASSWORD_CHANGE_REQUIRED'),'ADMIN_ACCESS_BLOCKED_BEFORE_ROTATION');
    check(denied(fn()=>$auth->changePassword($token,$temporary,'admin'),'PASSWORD_POLICY'),'WEAK_NEW_PASSWORD_DENIED');
    check(denied(fn()=>$auth->changePassword($token,'wrong-password',$replacement),'AUTH_REQUIRED'),'CURRENT_PASSWORD_REQUIRED');
    check(denied(fn()=>$auth->changePassword($token,$temporary,$temporary),'PASSWORD_REUSE'),'TEMPORARY_PASSWORD_REUSE_DENIED');
    $auth->changePassword($token,$temporary,$replacement);
    check(denied(fn()=>$auth->requireAdmin($token),'AUTH_REQUIRED'),'PRE_ROTATION_SESSION_REVOKED');
    check($auth->login('admin',$temporary)===null,'OLD_PASSWORD_DENIED');
    $new=$auth->login('admin',$replacement);
    check(is_array($new)&&!$new['must_change_password']&&$auth->requireAdmin($new['token'])==='admin','NEW_PASSWORD_ADMIN_ACCESS');
    $other=$auth->login('admin',$replacement);
    check(denied(fn()=>$auth->requireAdmin($new['token']),'AUTH_REQUIRED'),'PREVIOUS_LOGIN_REVOKED');
    $auth->logout($other['token']);
    check(denied(fn()=>$auth->requireAdmin($other['token']),'AUTH_REQUIRED'),'LOGOUT_REVOKES_SESSION');
    $noInsert=false;try{$auth->bootstrap($replacement);}catch(PDOException $e){$noInsert=in_array($e->getCode(),['42000','HY000'],true);}
    check($noInsert,'RUNTIME_CANNOT_PROVISION');
    for($i=0;$i<5;$i++)check($auth->login('admin','wrong-password')===null,'FAILED_LOGIN_'.($i+1));
    check($auth->login('admin',$replacement)===null,'RATE_LIMIT_LOCKOUT');
    echo "ADMIN_FIRST_LOGIN=PASS\n";
}catch(Throwable $e){
    fwrite(STDERR,"ADMIN_FIRST_LOGIN=FAIL ".get_class($e)."\n");
    if(get_class($e)===RuntimeException::class)fwrite(STDERR,$e->getMessage()."\n");
    exit(1);
}
