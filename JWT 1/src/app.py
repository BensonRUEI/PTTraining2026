import warnings
warnings.filterwarnings("ignore")  # 忽略 PyJWT 對短金鑰的提示(本題刻意用弱金鑰)

from flask import Flask, request, make_response, redirect
import jwt

app = Flask(__name__)

# 【漏洞】使用弱的 HS256 簽章金鑰(存在於 rockyou 常見密碼字典中)
SECRET = "secret"

def read_flag():
    try:
        return open('/flag.txt').read().strip()
    except Exception:
        return 'CTFTraining{test_flag}'

PAGE_HEAD = '''<!doctype html><html lang="zh-Hant"><head><meta charset="utf-8">
<title>JWT 會員系統</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:30px}.container{max-width:640px}code{word-break:break-all}</style></head><body><div class="container">'''
PAGE_FOOT = '</div></body></html>'

@app.route('/')
def index():
    return PAGE_HEAD + '''
<h2>🔐 JWT 會員系統</h2>
<p class="text-muted">登入後會發給你一張 JWT(存在 cookie)。一般會員 role=user;只有 role=admin 看得到 flag。</p>
<form method="post" action="/login">
  <input class="form-control mb-2" name="username" placeholder="帳號 (試 guest)">
  <input class="form-control mb-2" type="password" name="password" placeholder="密碼 (試 guest)">
  <button class="btn btn-primary btn-block">登入</button>
</form>
<small class="text-muted">登入後前往 <a href="/portal">/portal</a></small>
''' + PAGE_FOOT

@app.route('/login', methods=['POST'])
def login():
    u = request.form.get('username', '')
    p = request.form.get('password', '')
    if u == 'guest' and p == 'guest':
        token = jwt.encode({'user': 'guest', 'role': 'user'}, SECRET, algorithm='HS256')
        resp = make_response(redirect('/portal'))
        resp.set_cookie('token', token)
        return resp
    return PAGE_HEAD + '<div class="alert alert-danger">帳號或密碼錯誤</div><a href="/">返回</a>' + PAGE_FOOT, 401

@app.route('/portal')
def portal():
    token = request.cookies.get('token', '')
    if not token:
        return redirect('/')
    try:
        # 【漏洞點】金鑰太弱:被破解後,攻擊者即可自行簽出 role=admin 的 token
        data = jwt.decode(token, SECRET, algorithms=['HS256'])
    except Exception as e:
        return PAGE_HEAD + '<div class="alert alert-warning">Token 無效:' + str(e) + '</div><a href="/">重新登入</a>' + PAGE_FOOT, 401
    role = data.get('role', 'user')
    body = '<h2>👤 會員專區</h2><p>Hello, <b>' + str(data.get('user')) + '</b>(role=<b>' + str(role) + '</b>)</p>'
    body += '<p class="text-muted">你目前的 JWT(可拿去 jwt.io 觀察 / 破解金鑰):</p><pre><code>' + token + '</code></pre>'
    if role == 'admin':
        body += '<div class="alert alert-success">🎉 歡迎管理員!FLAG:<b>' + read_flag() + '</b></div>'
    else:
        body += '<div class="alert alert-info">只有 role=admin 看得到 flag。想辦法讓伺服器相信你是 admin。</div>'
    return PAGE_HEAD + body + PAGE_FOOT

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
