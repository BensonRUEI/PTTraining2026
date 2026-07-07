from flask import Flask, request, render_template_string
import os

app = Flask(__name__)
# 一個假的機密(給 {{config}} 資訊洩漏那一步當作中繼線索;真正 flag 在 /flag.txt)
app.config['SECRET_KEY'] = os.environ.get('DECOY', 'flag_is_not_here_try_rce')

PAGE = '''<!doctype html>
<html lang="zh-Hant"><head><meta charset="utf-8"><title>賀卡產生器</title>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">
<style>body{padding-top:30px}.container{max-width:640px}
.out{white-space:pre-wrap;word-break:break-all}</style></head>
<body><div class="container">
<h2>&#127881; &#36027;&#21345;&#29986;&#29983;&#22120; (Greeting Card)</h2>
<p class="text-muted">&#36664;&#20837;&#20320;&#30340;&#21517;&#23383;,&#31995;&#32113;&#26371;&#22871;&#36914;&#36027;&#21345;&#27169;&#26495;&#36865;&#32102;&#20320;&#12290;</p>
<form method="get">
  <input class="form-control mb-2" name="name" placeholder="Your name" value="">
  <button class="btn btn-primary">Generate</button>
</form>
<hr>__CARD__
<small class="text-muted">Powered by Jinja2 templating</small>
</div></body></html>'''

@app.route('/')
def index():
    name = request.args.get('name', '')
    card = ''
    if name:
        # 【漏洞】把使用者輸入直接串進模板字串後 render => Server-Side Template Injection
        tpl = 'Hello, ' + name + '!'
        rendered = render_template_string(tpl)
        card = '<div class="alert alert-success out">' + rendered + '</div>'
    return PAGE.replace('__CARD__', card)

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000)
