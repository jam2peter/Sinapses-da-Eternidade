<?php
declare(strict_types=1);
require __DIR__.'/AdminAuth.php';
use Sinapses\AdminAuth;
// Provision only from a trusted private CLI. No HTTP bootstrap endpoint.
if(PHP_SAPI!=='cli'||$argc!==1||getenv('SDE_BOOTSTRAP_CONFIRM')!=='CREATE_ADMIN_ONCE'){
    if(PHP_SAPI!=='cli')http_response_code(404);
    exit(1);
}
try{
    $schema=getenv('SDE_DB_NAME');
    $host=getenv('SDE_DB_HOST');$user=getenv('SDE_DB_USER');$pass=getenv('SDE_DB_PASSWORD');
    if(!$schema||!preg_match('/^[a-zA-Z0-9_]{1,64}$/D',$schema)||!$host||!preg_match('/^[a-zA-Z0-9.-]+$/D',$host)||!$user||$pass===false||$pass==='')throw new RuntimeException();
    // Require a locally trusted socket/tunnel or a deployment-specific verified TLS adapter.
    // The initial implementation permits loopback only; do not weaken for remote databases.
    if($host!=='127.0.0.1')throw new RuntimeException();
    $db=new PDO('mysql:host=127.0.0.1;dbname='.$schema.';charset=utf8mb4',$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    if($db->query('SELECT DATABASE()')->fetchColumn()!==$schema)throw new RuntimeException();
    $input=stream_get_contents(STDIN,130);
    if($input===false||strlen($input)>=130)throw new RuntimeException();
    // Exactly the password bytes, with at most one terminating newline.
    $password=preg_replace('/\r?\n$/D','',$input);
    (new AdminAuth($db))->bootstrap($password);
    echo "ADMIN_BOOTSTRAP=CREATED\n";
}catch(Throwable $e){
    fwrite(STDERR,"ADMIN_BOOTSTRAP=REFUSED\n");
    exit(1);
}
