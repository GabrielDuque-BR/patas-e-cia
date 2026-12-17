// Adaptador de execução para GitHub Pages.
// O PHP continua sendo executado pelo motor WebAssembly.
const chave = 'patas-e-cia-php-v1';
const tela = document.getElementById('site');
const status = document.getElementById('status');
const paginas = ['index.php','servicos.php','agendar.php','contato.php','login.php','admin.php','sair.php','atendimento.php'];
const encoder = new TextEncoder();
const decoder = new TextDecoder();
function codificar(texto) {
    const bytes = encoder.encode(texto);
    let binario = '';
    for (let i = 0; i < bytes.length; i += 8192) {
        binario += String.fromCharCode(...bytes.subarray(i, i + 8192));
    }
    return btoa(binario);
}
function decodificar(texto) {
    return decoder.decode(Uint8Array.from(atob(texto), c => c.charCodeAt(0)));
}
let registros = {};
let sessao = null;
try {
    const salvo = JSON.parse(localStorage.getItem(chave) || '{}');
    registros = salvo.registros || salvo || {};
    sessao = sessionStorage.getItem(chave) || null;
} catch (e) { /* Navegador sem dados anteriores. */ }

const preparar = async () => {
    const resposta = await fetch('./arquivos.json', {cache:'no-store'});
    if (!resposta.ok) throw new Error('Arquivos PHP não encontrados.');
    const arquivos = await resposta.json();
    const {PhpWeb} = await import('https://cdn.jsdelivr.net/npm/php-wasm@0.2.0/PhpWeb.mjs');
    const php = new PhpWeb();
    let saida = [];
    php.addEventListener('output', e => saida.push(...e.detail));
    php.addEventListener('error', e => saida.push(...e.detail));
    await new Promise((resolve,reject) => {
        const timer = setTimeout(() => reject(new Error('Não foi possível iniciar o PHP.')), 90000);
        php.addEventListener('ready', () => {clearTimeout(timer);resolve();}, {once:true});
    });
    return {arquivos, executar:async codigo => {
        await php.refresh();
        saida = [];
        await php.run(codigo);
        await new Promise(r => setTimeout(r, 0));
        return saida.join('');
    }};
};

// Prepara uma requisição PHP com os dados enviados pela página.
const runtime = String.raw`<?php
$estado = json_decode(base64_decode('ESTADO_BASE64'), true);
date_default_timezone_set('America/Sao_Paulo');
ob_start();
ini_set('display_errors','0');
error_reporting(E_ALL);
function limparPasta($dir) {
    if (!is_dir($dir)) return;
    foreach (scandir($dir) as $f) {
        if ($f === '.' || $f === '..') continue;
        $p = $dir . '/' . $f;
        if (is_dir($p)) limparPasta($p); else unlink($p);
    }
    rmdir($dir);
}
chdir('/');
limparPasta('/patas');
mkdir('/patas/dados',0777,true);
foreach ($estado['arquivos'] as $nome => $conteudo) {
    file_put_contents('/patas/' . $nome, $conteudo);
}
foreach (['agendamentos.json','mensagens.json'] as $nome) {
    if (isset($estado['registros'][$nome])) {
        file_put_contents('/patas/dados/' . $nome, base64_decode($estado['registros'][$nome]));
    }
}
limparPasta('/tmp/patas-sessao');
mkdir('/tmp/patas-sessao',0777,true);
ini_set('session.save_path','/tmp/patas-sessao');
ini_set('session.use_cookies','0');
ini_set('session.cache_limiter','');
session_id('patasdemo');
if ($estado['sessao'] !== null) {
    file_put_contents('/tmp/patas-sessao/sess_patasdemo', base64_decode($estado['sessao']));
}
parse_str($estado['get'], $_GET);
parse_str($estado['post'], $_POST);
$_REQUEST = array_merge($_GET,$_POST);
$_COOKIE = [];
$_FILES = [];
$_SERVER['REQUEST_METHOD'] = $estado['metodo'];
$_SERVER['SCRIPT_NAME'] = '/' . $estado['pagina'];
$_SERVER['PHP_SELF'] = $_SERVER['SCRIPT_NAME'];
$_SERVER['REQUEST_URI'] = $_SERVER['SCRIPT_NAME'] . '?' . $estado['get'];
$_SERVER['QUERY_STRING'] = $estado['get'];
$_SERVER['HTTP_HOST'] = 'localhost';
class FimDaPagina extends Exception {}
function finalizarPagina() { throw new FimDaPagina(); }
function cabecalhoNavegador($texto) {
    if (stripos($texto,'Location:') === 0) $GLOBALS['destino'] = trim(substr($texto,9));
}
function lerNoNavegador($arquivo, ...$opcoes) {
    if (preg_match('~^https?://~i',$arquivo)) {
        return $GLOBALS['estado']['apis'][$arquivo] ?? false;
    }
    return file_get_contents($arquivo, ...$opcoes);
}
chdir('/patas');
// Separa as variáveis do motor das variáveis de cada página.
function executarPagina($arquivo) { require $arquivo; }
$destino = null;
$erro = null;
try {
    executarPagina('/patas/' . $estado['pagina']);
} catch (FimDaPagina $fim) {
} catch (Throwable $falha) {
    $erro = $falha->getMessage();
}
$id = session_id();
if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
$sessao = null;
if ($id !== '' && file_exists('/tmp/patas-sessao/sess_' . $id)) {
    $sessao = base64_encode(file_get_contents('/tmp/patas-sessao/sess_' . $id));
}
$registros = [];
foreach (['agendamentos.json','mensagens.json'] as $nome) {
    if (file_exists('dados/' . $nome)) {
        $registros[$nome] = base64_encode(file_get_contents('dados/' . $nome));
    }
}
$html = ob_get_clean();
echo 'PATAS_RESULTADO:' . base64_encode(json_encode([
    'html'=>$html,'destino'=>$destino,'erro'=>$erro,
    'registros'=>$registros,'sessao'=>$sessao
], JSON_INVALID_UTF8_SUBSTITUTE)) . ':PATAS_FIM';
`;
let motor;
let pagina = 'index.php';
let consulta = '';
let ocupado = false;
async function buscarApi(url) {
    try {
        const resposta = await fetch(url, {signal:AbortSignal.timeout(7000),cache:'no-store'});
        return resposta.ok ? await resposta.text() : null;
    } catch (e) { return null; }
}
async function requisicao(metodo, alvo, campos, limite = 0) {
    if (limite > 5) throw new Error('Muitos redirecionamentos.');
    const url = new URL(alvo || pagina, new URL(pagina, location.href));
    const nome = url.pathname.split('/').pop() || 'index.php';
    if (!paginas.includes(nome)) throw new Error('Página não disponível.');
    pagina = nome;
    const parametros = new URLSearchParams(campos || []);
    const get = metodo === 'GET' && campos ? parametros.toString() : url.search.slice(1);
    consulta = get;
    const post = metodo === 'POST' ? parametros.toString() : '';
    const apis = {};
    if (nome === 'index.php') {
        const u = 'https://api.open-meteo.com/v1/forecast?latitude=-23.55&longitude=-46.63&current=temperature_2m';
        apis[u] = await buscarApi(u);
    }
    if (nome === 'contato.php') {
        const cep = (new URLSearchParams(get).get('cep') || '').replace(/\D/g,'');
        if (cep.length === 8) {
            const u = 'https://viacep.com.br/ws/' + cep + '/json/';
            apis[u] = await buscarApi(u);
        }
    }
    const arquivos = {};
    for (const [nome, texto] of Object.entries(motor.arquivos)) {
        if (nome.endsWith('.php')) {
            arquivos[nome] = texto
                .replace(/\bfile_get_contents\s*\(/g,'lerNoNavegador(')
                .replace(/\bheader\s*\(/g,'cabecalhoNavegador(')
                .replace(/\bexit\s*;/g,'finalizarPagina();');
        }
    }
    const estado = {arquivos,registros,sessao,metodo,pagina:nome,get,post,apis};
    const bruto = await motor.executar(runtime.replace('ESTADO_BASE64',codificar(JSON.stringify(estado))));
    const resultado = bruto.match(/PATAS_RESULTADO:([A-Za-z0-9+/=]+):PATAS_FIM/);
    if (!resultado) throw new Error('O motor PHP não retornou uma resposta válida.');
    const dados = JSON.parse(decodificar(resultado[1]));
    if (dados.erro) throw new Error(dados.erro);
    registros = dados.registros || {};
    sessao = dados.sessao || null;
    try {
        localStorage.setItem(chave,JSON.stringify(registros));
        if (sessao) sessionStorage.setItem(chave,sessao); else sessionStorage.removeItem(chave);
    } catch(e) { /* Dados continuam em memória. */ }
    if (dados.destino) return requisicao('GET',dados.destino,null,limite + 1);

    // Liga os formulários e links ao PHP, sem trocar a lógica do site.
    const ponte = '<script>(' + function(){
        document.addEventListener('click', function(e){
            const link = e.target.closest('a[href]');
            if (!link) return;
            const href = link.getAttribute('href');
            if (/^https?:\/\//i.test(href) || href.startsWith('#')) return;
            e.preventDefault();
            parent.postMessage({patas:true,metodo:'GET',alvo:href,campos:null},'*');
        });
        document.addEventListener('submit', function(e){
            e.preventDefault();
            const f = e.target;
            const fd = new FormData(f);
            parent.postMessage({patas:true,metodo:(f.method || 'get').toUpperCase(),alvo:f.getAttribute('action') || '',campos:Array.from(fd.entries())},'*');
        });
    }.toString() + ')();<\/script>';
    let html = dados.html.replace(/<link rel="stylesheet" href="style\.css">/, '<style>' + motor.arquivos['style.css'] + '</style>');
    html = html.replace(/<script src="script\.js"><\/script>/, '<script>' + motor.arquivos['script.js'] + '<\/script>');
    html = html.replace(/src="pet\.svg"/g,'src="data:image/svg+xml;base64,' + codificar(motor.arquivos['pet.svg']) + '"');
    html = html.replace('</body>',ponte + '</body>');
    tela.srcdoc = html;
    status.hidden = true;
    tela.hidden = false;
}
async function navegar(metodo, alvo, campos) {
    if (ocupado) return;
    ocupado = true;
    try {
        await requisicao(metodo,alvo,campos);
    } catch(e) {
        status.textContent = 'Não foi possível carregar a página: ' + e.message + '. Recarregue o site para tentar novamente.';
        status.hidden = false;
    } finally { ocupado = false; }
}
window.addEventListener('message',e => {
    if (e.source !== tela.contentWindow || !e.data || e.data.patas !== true) return;
    if (!['GET','POST'].includes(e.data.metodo)) return;
    navegar(e.data.metodo,e.data.alvo,e.data.campos);
});
document.getElementById('limpar').addEventListener('click',() => {
    if (!confirm('Apagar os agendamentos, mensagens e sessão deste navegador?')) return;
    registros = {};
    sessao = null;
    try {localStorage.removeItem(chave);sessionStorage.removeItem(chave);} catch(e){}
    location.reload();
});
try {
    motor = await preparar();
    await navegar('GET','index.php',null);
} catch(e) {
    status.textContent = 'Não foi possível iniciar o PHP: ' + e.message + '. Recarregue a página.';
}
