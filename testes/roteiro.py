"""Verificação técnica isolada do projeto PHP. Não faz parte da entrega."""
import datetime as dt
import http.cookiejar
import json
import os
import re
import subprocess
import time
import traceback
import urllib.parse as url
import urllib.request as req
from pathlib import Path
from zoneinfo import ZoneInfo
from bs4 import BeautifulSoup

root = Path.cwd()
base = 'http://127.0.0.1:8765/'
today = dt.datetime.now(ZoneInfo('America/Sao_Paulo')).date()
now = dt.datetime.now(ZoneInfo('America/Sao_Paulo'))
def day(n):
    d = today
    while n:
        d += dt.timedelta(days=1)
        if d.weekday() != 6:
            n -= 1
    return d.isoformat()
def br(d):
    return dt.date.fromisoformat(d).strftime('%d/%m/%Y')
sunday = today + dt.timedelta(days=(6-today.weekday()) or 7)
yesterday = (today-dt.timedelta(days=1)).isoformat()
source = {p.name:p.read_text() for p in root.glob('*.php')}
allcode = '\n'.join(source.values())
public = ['index.php','servicos.php','agendar.php','contato.php','login.php']
pages = public + ['admin.php','atendimento.php']
class RedirectTracker(req.HTTPRedirectHandler):
    def redirect_request(self, request, fp, code, msg, headers, newurl):
        self.redirected = True
        return super().redirect_request(request, fp, code, msg, headers, newurl)
class Page:
    def __init__(self,r,requested):
        self.address=r.geturl()
        self.name=url.urlparse(self.address).path.rsplit('/',1)[-1]
        self.redirected=tracker.redirected
        self.content=r.read().decode()
        self.dom=BeautifulSoup(self.content,'html.parser')
        self.text=self.dom.get_text(' ',strip=True)
    def one(self,css): return self.dom.select_one(css)
    def many(self,css): return self.dom.select(css)
    def ok(self): return not re.search(r'(Fatal error|Parse error|Warning:|Notice:)',self.content)
    def success(self): return self.one('.alerta.sucesso')
    def error(self): return self.one('.alerta.erro')
def get(p,**fields):
    target=base+p+('?' + url.urlencode(fields) if fields else '')
    tracker.redirected=False
    with client.open(target,timeout=15) as r:
        return Page(r,target)
def post(p,**fields):
    target=base+p
    tracker.redirected=False
    with client.open(target,url.urlencode(fields).encode(),timeout=15) as r:
        return Page(r,target)
def booking(**kw):
    fields=dict(data=day(2),horario='09:00',tutor='Pessoa Teste',telefone='(11) 99999-8888',pet='Thor',servico='Banho')
    fields.update(kw)
    return post('agendar.php',**fields)
def contact(**kw):
    fields=dict(nome='Pessoa Teste',email='teste@example.com',assunto='Teste',mensagem='Uma mensagem de teste fictícia.')
    fields.update(kw)
    return post('contato.php',**fields)
def login(senha='senha123'):
    return post('login.php',email='admin@patasecia.com',senha=senha)
def records(name='agendamentos'):
    p=root/'dados'/f'{name}.json'
    return json.loads(p.read_text()) if p.exists() else []
def clear():
    global client, tracker
    tracker=RedirectTracker()
    client=req.build_opener(req.HTTPCookieProcessor(http.cookiejar.CookieJar()), tracker)
    for f in (root/'dados').glob('*.json'):
        f.unlink()
def val(p,css):
    return p.one(css)['value']
def texts(p,css):
    return [x.get_text(' ',strip=True) for x in p.many(css)]
def reserved(p,h):
    return p.one(f'input[name=horario][value="{h}"]')
def say(p): return p.many('.msg.bot')[-1].get_text(' ',strip=True)
def bot(m): return post('atendimento.php',mensagem=m)
def missing(a): return a is None
checks=[]
def test(stage,label,fn):
    clear()
    try:
        success=bool(fn())
        if success: print(f'PASS {stage} {label}',flush=True)
        else: print(f'FAIL {stage} {label}',flush=True)
    except Exception as e:
        success=False
        print(f'FAIL {stage} {label}: {type(e).__name__}: {e}',flush=True)
    checks.append((stage,label,success))
def group1():
    test(1,'variaveis',lambda: all(v in source['dados.php'] for v in ('$nomeLoja','$telefoneLoja','$anoFundacao')))
    test(1,'nome em variavel',lambda: bool(re.search(r"\$nomeLoja\s*=\s*['\"]Patas",allcode)))
    test(1,'data atual',lambda: ('Hoje é '+br(today.isoformat())) in get('index.php').text)
    test(1,'ano no rodape',lambda: '© '+str(today.year) in get('index.php').one('footer').get_text(' ',strip=True))
    test(1,'idade calculada',lambda: f'há {today.year-2015} anos' in get('index.php').text and "date('Y') - $anoFundacao" in source['index.php'])
    test(1,'inicio sem erros',lambda: get('index.php').ok())
def group2():
    saludo='Bom dia' if 5<=now.hour<12 else ('Boa tarde' if 12<=now.hour<18 else 'Boa noite')
    opened=now.weekday()!=6 and 8<=now.hour<18
    test(2,'saudacao',lambda: get('index.php').one('.hero h1').get_text(strip=True).startswith(saludo))
    def badge():
        a=get('index.php').one('.selo')
        return ('aberto' if opened else 'fechado') in a['class'] and ('Aberto agora' if opened else 'Fechado agora') in a.text
    test(2,'selo de funcionamento',badge)
    test(2,'condicional',lambda: 'elseif' in source['index.php'])
    test(2,'10 horarios',lambda: [i['value'] for i in get('agendar.php',data=day(2)).many('input[name=horario]')]==[f'{i:02}:00' for i in range(8,18)])
    test(2,'laco de horarios',lambda: 'for (' in source['agendar.php'] and source['agendar.php'].count('type="radio"')==1)
def group3():
    test(3,'arquivos comuns',lambda: all(n in source for n in ('dados.php','funcoes.php','cabecalho.php','rodape.php')))
    test(3,'formatacao de precos',lambda: 'function formatarPreco' in allcode and 'formatarPreco(' in source['servicos.php'] and 'R$ 150,00' in get('servicos.php').text)
    test(3,'catalogo com laco',lambda: 'foreach' in source['servicos.php'] and source['servicos.php'].count('class="servico"')==1 and len(get('servicos.php').many('.servico'))==6)
    test(3,'tres destaques',lambda: len(get('index.php').many('.servico'))==3 and get('index.php').one('.servico h3').text=='Banho' and source['index.php'].count('class="servico"')==1)
    test(3,'reuso nas sete paginas',lambda: all('cabecalho.php' in source[n] and 'rodape.php' in source[n] and '<nav' not in source[n] for n in pages))
    test(3,'seis opcoes de servico',lambda: len([v for v in get('agendar.php',data=day(2)).many('select[name=servico] option') if v.get('value',v.text)])==6)
    test(3,'paginas publicas sem erros',lambda: all(get(n).ok() for n in public))
def group4():
    test(4,'busca tosa',lambda: len(get('servicos.php',busca='TOSA').many('.servico'))==2 and all('tosa' in n.lower() for n in texts(get('servicos.php',busca='tosa'),'.servico h3')))
    test(4,'filtro saude',lambda: texts(get('servicos.php',categoria='Saúde'),'.servico .categoria')==['Saúde','Saúde'])
    test(4,'mantem busca',lambda: val(get('servicos.php',busca='banho'),'input[name=busca]')=='banho')
    def noresult():
        p=get('servicos.php',busca='xyz')
        return p.one('.vazio') and not p.many('.servico') and p.one('.resultado').text.startswith('0')
    test(4,'busca vazia',noresult)
    test(4,'confirmacao do pet',lambda: 'Thor' in booking().success().text)
    test(4,'sem envio sem confirmacao',lambda: missing(get('agendar.php').success()))
    test(4,'data oculta',lambda: val(get('agendar.php',data=day(4)),'form[method=post] input[name=data]')==day(4))
    test(4,'contato com nome',lambda: 'Pessoa Teste' in contact().success().text)
def group5():
    def empty():
        p=post('agendar.php',data=day(2))
        return p.error() and len(p.many('.alerta.erro li'))>=3 and not p.success()
    test(5,'formulario vazio',empty)
    def phone():
        p=booking(telefone='123')
        return p.error() and not p.success()
    test(5,'telefone invalido',phone)
    test(5,'telefone com mascara',lambda: booking().success())
    test(5,'servico invalido',lambda: booking(servico='Não existe').error())
    test(5,'preserva dados em erro',lambda: val(booking(tutor='Pessoa Teste',telefone=''),'input[name=tutor]')=='Pessoa Teste')
    def xss():
        p=booking(pet='<i>Rex</i>')
        return p.success() and '<i>Rex</i>' in p.text and '<i>Rex</i>' not in p.content
    test(5,'escapa HTML do usuario',xss)
    def badmail():
        p=contact(email='invalido')
        return p.error() and not p.success()
    test(5,'email invalido',badmail)
    test(5,'uso de htmlspecialchars',lambda: 'htmlspecialchars(' in allcode)
def group6():
    test(6,'funcoes JSON',lambda: all('function '+n in allcode for n in ('lerJson','salvarJson')))
    def saved():
        booking()
        r=records()
        return len(r)==1 and r[0]['pet']=='Thor' and r[0]['horario']=='09:00'
    test(6,'salva agendamento',saved)
    def two():
        booking()
        booking(horario='11:00',pet='Luna')
        return len(records())==2
    test(6,'preserva registros',two)
    def bad():
        booking(tutor='')
        return not records()
    test(6,'nao salva erro',bad)
    def redirected():
        p=booking()
        return p.redirected and 'Thor' in p.success().text
    test(6,'redireciona apos salvar',redirected)
    def message():
        p=contact()
        r=records('mensagens')
        return p.redirected and len(r)==1 and r[0]['nome']=='Pessoa Teste'
    test(6,'salva mensagem',message)
def group7():
    test(7,'redireciona sem sessao',lambda: get('admin.php').name=='login.php')
    def wrong():
        p=login('errada')
        return p.name=='login.php' and p.error()
    test(7,'recusa senha incorreta',wrong)
    def right():
        p=login()
        return p.name=='admin.php' and 'Olá, Administrador' in p.text
    test(7,'aceita senha correta',right)
    def ap():
        booking(pet='Bidu')
        p=login()
        r=p.many('table.agendamentos tbody tr')
        return len(r)==1 and 'Bidu' in r[0].text
    test(7,'painel lista agenda',ap)
    def ms():
        contact()
        p=login()
        r=p.many('table.mensagens tbody tr')
        return len(r)==1 and 'Pessoa Teste' in r[0].text
    test(7,'painel lista mensagens',ms)
    def logout():
        login()
        get('sair.php')
        return get('admin.php').name=='login.php'
    test(7,'sair encerra sessao',logout)
    test(7,'senha protegida por hash',lambda: 'password_verify(' in source['login.php'] and 'senha123' not in (source['login.php']+source['dados.php']))
def group8():
    test(8,'funcao busca JSON',lambda: 'function buscarJson(' in allcode)
    def cep(c):
        p=get('contato.php',cep=c)
        return 'Praça da Sé' in val(p,'input[name=rua]') and 'São Paulo' in val(p,'input[name=cidade]')
    test(8,'CEP simples',lambda: cep('01001000'))
    test(8,'CEP com mascara',lambda: cep('01001-000'))
    test(8,'erro CEP',lambda: get('contato.php',cep='123').error() and get('contato.php',cep='00000000').error())
    test(8,'temperatura API',lambda: bool(re.search(r'-?\d+\s*°C',get('index.php').one('.clima').text)) and 'open-meteo' in allcode)
    test(8,'sem erros de PHP com API',lambda: get('index.php').ok() and get('contato.php',cep='01001000').ok())
def group9():
    def occupied():
        booking(horario='10:00')
        p=get('agendar.php',data=day(2))
        a=reserved(p,'10:00')
        return a.has_attr('disabled') and not reserved(p,'11:00').has_attr('disabled') and 'ocupado' in a.parent['class']
    test(9,'ocupado no dia certo',occupied)
    def free():
        booking(horario='10:00')
        return not reserved(get('agendar.php',data=day(3)),'10:00').has_attr('disabled')
    test(9,'livre em outro dia',free)
    def repeated():
        booking(horario='10:00')
        p=booking(horario='10:00',pet='Luna')
        return p.error() and len(records())==1
    test(9,'nao duplica reserva',repeated)
    def past():
        p=booking(data=yesterday)
        return p.error() and not records()
    test(9,'recusa passado',past)
    def weekend():
        p=booking(data=sunday.isoformat())
        q=get('agendar.php',data=sunday.isoformat())
        return p.error() and q.error() and not records()
    test(9,'recusa domingo',weekend)
    test(9,'minimo hoje',lambda: get('agendar.php').one('input[type=date]')['min']==today.isoformat())
    def sorted_booking():
        booking(data=day(4),pet='Depois')
        booking(data=day(1),pet='Antes')
        r=login().many('table.agendamentos tbody tr')
        return len(r)==2 and 'Antes' in r[0].text and br(day(1)) in r[0].text
    test(9,'painel ordenado e data brasileira',sorted_booking)
def group10():
    def whatsapp():
        a=booking(horario='15:00').one('a.btn-whats')
        dest=url.urlsplit(a['href'])
        text=url.parse_qs(dest.query)['text'][0]
        return dest.netloc=='wa.me' and 'Thor' in text and '15:00' in text and br(day(2)) in text
    test(10,'link WhatsApp',whatsapp)
    test(10,'codificacao da mensagem',lambda: '%20' in booking().one('a.btn-whats')['href'] and 'rawurlencode(' in source['agendar.php'])
    def initial():
        m=get('atendimento.php').many('.msg')
        return len(m)==1 and 'bot' in m[0]['class'] and all(x in m[0].text for x in ['1','2','3','4'])
    test(10,'menu inicial Mel',initial)
    test(10,'resposta com precos',lambda: 'R$ 150,00' in say(bot('2')) and 'Vacinação' in say(get('atendimento.php')))
    def upper():
        p=bot('Qual o PREÇO?')
        q=bot('qual o horário?')
        return 'R$' in say(p) and '8h' in say(q)
    test(10,'palavras maiusculas',upper)
    def history():
        bot('oi')
        q=bot('3')
        return texts(q,'.msg.cliente')==['oi','3'] and q.redirected
    test(10,'historico na sessao',history)
    test(10,'fallback da Mel',lambda: 'não entendi' in say(bot('abacaxi')).lower())
    def reset():
        bot('oi')
        return len(get('atendimento.php',limpar='1').many('.msg'))==1
    test(10,'limpa conversa',reset)
def extras():
    test('extra','busca sem acento e em caixa alta',lambda: all(texts(get('servicos.php',busca=s),'.servico h3')==['Vacinação'] for s in ['VACINAÇÃO','vacinacao','vacinação']))
    test('extra','todos os horarios de domingo bloqueados',lambda: len([r for r in get('agendar.php',data=sunday.isoformat()).many('input[name=horario]') if r.has_attr('disabled')])==10)
    test('extra','intencao agendar vence horario',lambda: 'Acesse Agendar' in say(bot('Quero agendar um horário')))
    def elapsed():
        h=now.strftime('%H:%M')
        if h<='08:00' or today.weekday()==6:
            # Horário de hoje não é testável agora; conferimos a condição explícita.
            return "$data == $hoje && $horario < date('H:i')" in source['agendar.php']
        p=booking(data=today.isoformat(),horario='08:00')
        return p.error() and not records() and reserved(p,'08:00').has_attr('disabled')
    test('extra','bloqueio de horario ja passado',elapsed)
    test('extra','gerador de hash no navegador',lambda: get('gerar-hash.php').text.startswith('$2'))
    def protected():
        try:
            get('dados/agendamentos.json')
            return False
        except Exception as e:
            return getattr(e,'code',None)==403
    test('extra','bloqueio acesso direto JSON',protected)
    test('extra','codigo online igual ao PHP',lambda: all((root/n).read_text()==v for n,v in json.loads((root/'docs/arquivos.json').read_text()).items()))
if __name__=='__main__':
    log=open('/tmp/patas-php.log','w')
    p=subprocess.Popen(['php','-S','127.0.0.1:8765','router.php'],stdout=log,stderr=log)
    try:
        time.sleep(1)
        for group in [group1,group2,group3,group4,group5,group6,group7,group8,group9,group10,extras]:
            group()
        print('RESUMO:',sum(x[2] for x in checks if x[0]!='extra'),'de',sum(x[0]!='extra' for x in checks),'criterios; extras:',sum(x[2] for x in checks if x[0]=='extra'),'de',sum(x[0]=='extra' for x in checks))
        for stage,label,ok in checks:
            if not ok: print('PENDENCIA',stage,label)
        raise SystemExit(0 if all(x[2] for x in checks) else 1)
    finally:
        p.terminate()
        log.close()
