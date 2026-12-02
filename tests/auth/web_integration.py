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
web_env = dict(root, SDE_AUTH_DB_USER="sde_auth_ci", SDE_AUTH_DB_PASSWORD="synthetic-ci-only", SDE_STORAGE_DB_USER="sde_runtime_ci", SDE_STORAGE_DB_PASSWORD="synthetic-ci-only")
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
    check(location(request("GET","knowledge&kind=node"),"change"),"FIRST_ACCESS_KNOWLEDGE_DENIED")
    check(request("POST","change",{"csrf":csrf(),"current":temporary,"replacement":replacement,"confirm":"wrong"})[0]==400,"PASSWORD_CONFIRMATION_REQUIRED")
    check(request("POST","change",{"csrf":"bad","current":temporary,"replacement":replacement,"confirm":replacement})[0]==403,"CHANGE_CSRF_DENIED")
    check(location(request("POST","change",{"csrf":csrf(),"current":temporary,"replacement":replacement,"confirm":replacement}),"login"),"PASSWORD_ROTATION_RELOGIN")
    check("__Host-sde_session" not in jar,"SESSION_COOKIE_CLEARED")
    check(location(request("GET","panel",cookies={"__Host-sde_session":restricted,"__Host-sde_csrf":csrf()}),"login"),"OLD_SESSION_REVOKED")
    check(request("POST","login",{"username":"admin","password":temporary,"csrf":csrf()})[0]==401,"OLD_PASSWORD_DENIED")
    check(location(request("POST","login",{"username":"admin","password":replacement,"csrf":csrf()}),"panel"),"NEW_PASSWORD_LOGIN")
    token=jar["__Host-sde_session"]
    check(request("GET","panel")[0]==200,"ADMIN_PANEL_ACCESS")
    # Knowledge editor is available only to a fully authenticated administrator.
    node_page="knowledge&kind=node"
    edge_page="knowledge&kind=edge"
    data={"csrf":csrf(),"action":"save","expected":"0","type_id":"concept","title":"<script>fixture</script> עברית","summary":"Resumo sintético","body":"Texto 🌐","epistemic":"hypothesis","grounding":"unverified"}
    check(request("POST",node_page,dict(data,csrf="bad"))[0]==403,"KNOWLEDGE_CSRF_DENIED")
    check(request("GET",node_page+"&new=1")[0]==200,"NODE_FORM")
    r=request("POST",node_page,data)
    match=re.fullmatch(r"\./\?page=knowledge&kind=node&id=([0-9a-f-]{36})",r[1] or "")
    check(r[0]==303 and match is not None,"NODE_CREATED")
    node=match.group(1)
    r=request("GET",node_page)
    check(r[0]==200 and "&lt;script&gt;fixture&lt;/script&gt;" in r[2] and "<script>fixture</script>" not in r[2],"NODE_LIST_XSS_ESCAPED")
    r=request("POST",node_page,dict(data,title="Segundo nó"))
    match=re.fullmatch(r"\./\?page=knowledge&kind=node&id=([0-9a-f-]{36})",r[1] or "")
    check(r[0]==303 and match is not None,"SECOND_NODE_CREATED")
    target=match.group(1)
    record=node_page+"&id="+node
    check(request("GET",record)[0]==200,"NODE_READ")
    edit=dict(data,expected="1",title="Título revisado",epistemic="refuted",visibility="public",approval="approved",modified_by="forged")
    check(request("POST",record,edit)[0]==303,"NODE_EDIT_APPEND")
    check(request("POST",record,edit)[0]==409,"STALE_EDIT_DENIED")
    r=request("GET",record)
    check(r[0]==200 and "Título revisado" in r[2] and "private · draft" in r[2] and "Revisão 2 / 2" in r[2] and "Alterado por admin" in r[2] and "forged" not in r[2],"NO_APPROVAL_ESCALATION")
    r=request("GET",record+"&revision=1")
    check(r[0]==200 and "&lt;script&gt;fixture&lt;/script&gt;" in r[2],"HISTORICAL_REVISION_PRESERVED")
    check(request("POST",record,{"csrf":csrf(),"action":"restore","expected":"2","old":"1"})[0]==303,"RESTORE_AS_NEW_REVISION")
    r=request("GET",record)
    check(r[0]==200 and "Revisão 3 / 3" in r[2] and "&lt;script&gt;fixture&lt;/script&gt;" in r[2],"RESTORED_CURRENT_RECORD")
    edge=dict(data,type_id="analogy",title="Sinapse sintética",source=node,target=target,direction="directed",justification="Justificação fictícia")
    check(request("POST",edge_page,dict(edge,target=node))[0]==400,"SELF_EDGE_DENIED")
    check(request("POST",edge_page,dict(edge,target="00000000-0000-4000-8000-000000000099"))[0]==400,"ORPHAN_EDGE_DENIED")
    r=request("POST",edge_page,edge)
    match=re.fullmatch(r"\./\?page=knowledge&kind=edge&id=([0-9a-f-]{36})",r[1] or "")
    check(r[0]==303 and match is not None,"EDGE_CREATED")
    edge_id=match.group(1)
    check(request("POST",edge_page+"&id="+edge_id,dict(edge,expected="1",direction="symmetric"))[0]==303,"EDGE_EDIT")
    check(request("GET",node_page+"&id="+edge_id)[0]==400,"ENTITY_KIND_CONFUSION_DENIED")
    check(request("GET",edge_page,cookies={})[0]==303,"ANONYMOUS_KNOWLEDGE_DENIED")
    # The above anonymous request creates a separate CSRF cookie in the synthetic client;
    # keep its value for the next POST, still bound to the legitimate session.
    print("KNOWLEDGE_EDITOR_FLOW=PASS")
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
