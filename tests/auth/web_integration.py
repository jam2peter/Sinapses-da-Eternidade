"""Real HTTP integration on a disposable runner, not a production TLS test.
Secure cookies are manually replayed by this test client only on loopback.
"""
import http.client
from http.cookies import SimpleCookie
import os
import re
import secrets
import subprocess
import time
import urllib.parse

assert os.environ.get("RUNNER_ENVIRONMENT") == "github-hosted"
assert os.environ.get("SDE_HTTP_TEST") == "1"
root = dict(os.environ, SDE_DB_NAME="sinapses_web_ci", SDE_DB_HOST="127.0.0.1")
temporary = secrets.token_hex(24)
replacement = secrets.token_hex(24)
boot_env = dict(root, SDE_DB_USER="sde_bootstrap_ci", SDE_DB_PASSWORD="synthetic-ci-only", SDE_BOOTSTRAP_CONFIRM="CREATE_ADMIN_ONCE")
boot = subprocess.run(["php", "app/auth/bootstrap_admin.php"], input=(temporary+"\n").encode(), env=boot_env, capture_output=True)
assert boot.returncode == 0 and b"ADMIN_BOOTSTRAP=CREATED" in boot.stdout, "bootstrap failed"
web_env = dict(root, SDE_AUTH_DB_USER="sde_auth_ci", SDE_AUTH_DB_PASSWORD="synthetic-ci-only")
jar = {}
def request(method, page, values=None, cookies=None, port=8765, extra=None):
    conn = http.client.HTTPConnection("127.0.0.1", port, timeout=10)
    headers = {"Cookie": "; ".join(k+"="+v for k,v in (jar if cookies is None else cookies).items())}
    headers.update(extra or {})
    body = None
    if values is not None:
        body = urllib.parse.urlencode(values)
        headers["Content-Type"] = "application/x-www-form-urlencoded"
    try:
        conn.request(method, "/?page="+page, body=body, headers=headers)
        r = conn.getresponse()
        data = r.read().decode()
        for header, val in r.getheaders():
            if header.lower()=="set-cookie":
                assert "secure" in val.lower() and "httponly" in val.lower() and "samesite=strict" in val.lower()
                assert "path=/" in val.lower() and "domain=" not in val.lower()
                parsed=SimpleCookie()
                parsed.load(val)
                for key,m in parsed.items():
                    # PHP expires an empty cookie using a nonempty 'deleted' value.
                    if m['max-age'] == '0' or not m.value:
                        jar.pop(key,None)
                    else:
                        jar[key]=m.value
        assert r.getheader("Cache-Control") == "no-store, max-age=0"
        assert "frame-ancestors 'none'" in r.getheader("Content-Security-Policy", "")
        assert temporary not in data and replacement not in data
        return r.status, r.getheader("Location"), data
    finally:
        conn.close()
def check(ok,label):
    assert ok,label
    print(label+" PASS")
def csrf():
    return jar["__Host-sde_csrf"]
def location(r,page):
    return r[0]==303 and r[1]=="./?page="+page
def start(port,env):
    p=subprocess.Popen(["php","-S",f"127.0.0.1:{port}","-t","app/public"],env=env,stdout=subprocess.DEVNULL,stderr=subprocess.DEVNULL)
    for _ in range(100):
        try:
            c=http.client.HTTPConnection("127.0.0.1",port,timeout=.5)
            c.connect();c.close()
            return p
        except OSError:time.sleep(.1)
    p.terminate()
    raise RuntimeError("server unavailable")

server=None
strict=None
try:
    strict_env=dict(web_env)
    strict_env.pop("SDE_HTTP_TEST",None)
    strict=start(8766,strict_env)
    check(request("GET","login",port=8766,extra={"X-Forwarded-Proto":"https"})[0]==403,"HTTP_TLS_REQUIRED_FORGED_HEADER_DENIED")
    server=start(8765,web_env)
    check(location(request("GET","panel"),"login"),"UNAUTHENTICATED_PANEL_DENIED")
    r=request("GET","login")
    check(r[0]==200 and 'name="username"' in r[2] and 'name="csrf"' in r[2],"LOGIN_FORM_RENDERED")
    check(location(request("GET","change"),"login"),"UNAUTHENTICATED_CHANGE_DENIED")
    check(request("POST","login",{"username":"admin","password":temporary,"csrf":"bad"})[0]==403,"LOGIN_CSRF_DENIED")
    old_csrf=csrf()
    check(location(request("POST","login",{"username":"admin","password":temporary,"csrf":csrf()}),"change"),"FIRST_LOGIN_REDIRECT")
    check(csrf()!=old_csrf,"CSRF_ROTATED")
    restricted=jar["__Host-sde_session"]
    check(location(request("GET","panel"),"change"),"PANEL_BLOCKED_BEFORE_CHANGE")
    check(request("GET","change")[0]==200,"CHANGE_FORM_RENDERED")
    check(request("POST","change",{"csrf":csrf(),"current":temporary,"replacement":replacement,"confirm":"wrong"})[0]==400,"PASSWORD_CONFIRMATION_REQUIRED")
    check(request("POST","change",{"csrf":"bad","current":temporary,"replacement":replacement,"confirm":replacement})[0]==403,"CHANGE_CSRF_DENIED")
    check(location(request("POST","change",{"csrf":csrf(),"current":temporary,"replacement":replacement,"confirm":replacement}),"login"),"PASSWORD_ROTATION_RELOGIN")
    check("__Host-sde_session" not in jar,"SESSION_COOKIE_CLEARED")
    check(location(request("GET","panel",cookies={"__Host-sde_session":restricted,"__Host-sde_csrf":csrf()}),"login"),"OLD_SESSION_REVOKED")
    check(request("POST","login",{"username":"admin","password":temporary,"csrf":csrf()})[0]==401,"OLD_PASSWORD_DENIED")
    check(location(request("POST","login",{"username":"admin","password":replacement,"csrf":csrf()}),"panel"),"NEW_PASSWORD_LOGIN")
    token=jar["__Host-sde_session"]
    check(request("GET","panel")[0]==200,"ADMIN_PANEL_ACCESS")
    check(request("GET","logout")[0]==405,"GET_LOGOUT_DENIED")
    check(request("POST","logout",{"csrf":"bad"})[0]==403,"LOGOUT_CSRF_DENIED")
    check(location(request("POST","logout",{"csrf":csrf()}),"login"),"LOGOUT_REDIRECT")
    check(location(request("GET","panel",cookies={"__Host-sde_session":token,"__Host-sde_csrf":csrf()}),"login"),"LOGOUT_SESSION_REVOKED")
    check(request("GET","../auth/bootstrap_admin.php")[0]==404,"UNKNOWN_PAGE_DENIED")
    print("WEB_ADMIN_FLOW=PASS")
finally:
    for p in (server,strict):
        if p:
            p.terminate()
            p.wait(timeout=10)
