<?php
declare(strict_types=1);
namespace Sinapses;

use PDO;
use RuntimeException;
use Throwable;

final class AuthError extends RuntimeException {}
/** Server-side authentication kernel. Never serialize password hashes or session tokens to logs. */
final class AdminAuth {
    public function __construct(private PDO $db) {
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES,false);
    }
    private function query(string $sql,array $args=[]): \PDOStatement {
        $q=$this->db->prepare($sql);$q->execute($args);return $q;
    }
    private function atomic(callable $fn): mixed {
        if($this->db->inTransaction())throw new AuthError('NESTED_TRANSACTION');
        $this->db->beginTransaction();
        try{$out=$fn();$this->db->commit();return $out;}
        catch(Throwable $e){if($this->db->inTransaction())$this->db->rollBack();throw $e;}
    }
    private static function acceptable(string $password): bool {
        return strlen($password)>=15&&strlen($password)<=128&&preg_match('//u',$password)===1&&!str_contains($password,"\0");
    }
    private static function hashPassword(string $password): string {
        if(!self::acceptable($password))throw new AuthError('PASSWORD_POLICY');
        if(!defined('PASSWORD_ARGON2ID'))throw new AuthError('ARGON2ID_REQUIRED');
        return password_hash($password,PASSWORD_ARGON2ID,['memory_cost'=>65536,'time_cost'=>3,'threads'=>1]);
    }
    // Installation-only connection. Unique key makes repeated provisioning fail,
    // including races. Never update an existing admin password here.
    public function bootstrap(string $temporaryPassword): void {
        $hash=self::hashPassword($temporaryPassword);
        $this->query("INSERT INTO sde_users(username,role_code,password_hash,must_change,temporary_until) VALUES('admin','admin',?,1,?)",[$hash,time()+86400]);
    }
    private static function tokenHash(string $token): string {
        if(preg_match('/^[0-9a-f]{64}$/D',$token)!==1)throw new AuthError('AUTH_REQUIRED');
        return hash('sha256',$token);
    }
    private function userForUpdate(): array|false {
        return $this->query("SELECT * FROM sde_users WHERE username='admin' FOR UPDATE")->fetch(PDO::FETCH_ASSOC);
    }
    /** Returns a bearer token to a trusted server-side caller, or null on denial. */
    public function login(string $username,string $password): ?array {
        if($username!=='admin'||strlen($password)>128||str_contains($password,"\0"))return null;
        return $this->atomic(function()use($password){
            $u=$this->userForUpdate();$now=time();
            if(!$u||(int)$u['locked_until']>$now||((int)$u['must_change']===1&&(int)$u['temporary_until']<=$now))return null;
            if(!password_verify($password,$u['password_hash'])){
                $attempts=(int)$u['failed_attempts']+1;
                $this->query("UPDATE sde_users SET failed_attempts=?,locked_until=? WHERE username='admin'",[$attempts>=5?0:$attempts,$attempts>=5?$now+900:0]);
                return null;
            }
            $this->query("UPDATE sde_users SET failed_attempts=0,locked_until=0 WHERE username='admin'");
            // One active session; a new successful login invalidates the old one.
            $this->query("DELETE FROM sde_auth_sessions WHERE username='admin'");
            $token=bin2hex(random_bytes(32));
            $restricted=(int)$u['must_change']===1;
            $expires=$restricted?min($now+900,(int)$u['temporary_until']):$now+3600;
            $this->query("INSERT INTO sde_auth_sessions VALUES(?,?,?,?)",[self::tokenHash($token),'admin',$u['password_version'],$expires]);
            return ['token'=>$token,'must_change_password'=>$restricted,'expires_at'=>$expires];
        });
    }
    private function session(string $token): array {
        $row=$this->query("SELECT u.username,u.role_code,u.must_change,u.temporary_until,u.password_version,s.expires_at FROM sde_auth_sessions s JOIN sde_users u ON u.username=s.username AND u.password_version=s.password_version WHERE s.token_hash=?",[self::tokenHash($token)])->fetch(PDO::FETCH_ASSOC);
        if(!$row||(int)$row['expires_at']<=time()||((int)$row['must_change']===1&&(int)$row['temporary_until']<=time()))throw new AuthError('AUTH_REQUIRED');
        return $row;
    }
    public function requireAdmin(string $token): string {
        $u=$this->session($token);
        if((int)$u['must_change']===1)throw new AuthError('PASSWORD_CHANGE_REQUIRED');
        if($u['role_code']!=='admin')throw new AuthError('FORBIDDEN');
        return $u['username'];
    }
    public function changePassword(string $token,string $current,string $replacement): void {
        if(strlen($current)>128||str_contains($current,"\0"))throw new AuthError('AUTH_REQUIRED');
        // Validate policy before locking; never log the supplied values.
        if(!self::acceptable($replacement))throw new AuthError('PASSWORD_POLICY');
        $this->atomic(function()use($token,$current,$replacement){
            $u=$this->userForUpdate();
            $s=$this->session($token);
            if(!$u||$s['username']!=='admin'||!password_verify($current,$u['password_hash']))throw new AuthError('AUTH_REQUIRED');
            if(password_verify($replacement,$u['password_hash']))throw new AuthError('PASSWORD_REUSE');
            $hash=self::hashPassword($replacement);
            $this->query("UPDATE sde_users SET password_hash=?,must_change=0,temporary_until=0,password_version=password_version+1,failed_attempts=0,locked_until=0 WHERE username='admin'",[$hash]);
            $this->query("DELETE FROM sde_auth_sessions WHERE username='admin'");
        });
        // Caller must authenticate again with replacement; no elevation of old session.
    }
    public function logout(string $token): void {
        $this->query('DELETE FROM sde_auth_sessions WHERE token_hash=?',[self::tokenHash($token)]);
    }
}
