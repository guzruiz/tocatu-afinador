<?php
declare(strict_types=1);
// TOCATU Afinador (afinador.tocatu.com)
// Este arquivo cuida dos endereços e monta a página. O resto fica em:
//   app/instrumentos.php  instrumentos e afinações
//   app/textos.php        textos em português, espanhol e inglês
//   app/visual.php        ícones, palheta e Batuta
//   app/app.php           ponte com os apps Android e iOS: manifest, links que abrem o app, modo app e API (/api/v1)
//   app/app-config.php    dados dos apps nas lojas (vazio enquanto não houver app)
//   app/textos-paginas.php  páginas de privacidade e ajuda
//   assets/nucleo.js      detector de notas (sem tela)
//   assets/afinador.js    a tela do afinador
//   assets/afinador.css   o visual

const VERSAO = '4.4';                         // troque a cada publicação: derruba o cache de CSS e JS
const LINGUAS = ['pt', 'es', 'en'];
const APRENDE = 'https://aprende.tocatu.com';
const REDES = [
    'Instagram' => 'https://www.instagram.com/tocatu.music/',
    'TikTok' => 'https://www.tiktok.com/@tocatu.music',
    'YouTube' => 'https://www.youtube.com/@tocatumusic',
    'Facebook' => 'https://www.facebook.com/profile.php?id=61596090043997',
];
// ordem dos botões de instrumento
const ORDEM = ['violao', 'guitarra', 'baixo', 'ukulele', 'cavaquinho', 'cromatico', 'viola-caipira', 'bandolim', 'violino', 'viola-de-arco', 'violoncelo', 'contrabaixo', 'banjo', 'guitarra-portuguesa'];
const LETRAS = ['C', 'D', 'E', 'F', 'G', 'A', 'B'];
const SOLFEJO = ['pt' => ['Dó', 'Ré', 'Mi', 'Fá', 'Sol', 'Lá', 'Si'], 'es' => ['Do', 'Re', 'Mi', 'Fa', 'Sol', 'La', 'Si'], 'en' => ['Do', 'Re', 'Mi', 'Fa', 'Sol', 'La', 'Si']];

$INST = require __DIR__ . '/app/instrumentos.php';
$TXT = require __DIR__ . '/app/textos.php';
require __DIR__ . '/app/visual.php';
require __DIR__ . '/app/app.php';
$LANG = 'pt'; $LOC = 'pt-BR'; $FORMAS = []; $APP = ''; $CHAVE = 'violao'; $HOME = true;

// ---------------------------------------------------------------- utilidades
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function host(): string {
    $h = strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''));
    return preg_match('/^[a-z0-9.-]+$/', $h) ? $h : 'afinador.tocatu.com';
}
function base(): string {
    $h = host();
    if (preg_match('/^afinador\.tocatu\.(com|pt|com\.br)$/', $h)) return 'https://' . $h;
    if ($h === 'localhost' || $h === '127.0.0.1') return 'http://' . $_SERVER['HTTP_HOST'];
    return 'https://afinador.tocatu.com';
}
/** Idiomas que o navegador pede, em ordem ("pt-br", "en"...). */
function pedidos(): array {
    $out = [];
    foreach (explode(',', strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')) as $p) { $t = trim(explode(';', $p)[0]); if ($t !== '') $out[] = $t; }
    return $out;
}
/** Idioma para quem chega na raiz do site. */
function lingua_inicial(): string {
    $c = $_COOKIE['tc_lang'] ?? '';
    if (in_array($c, LINGUAS, true)) return $c;
    $h = host();
    if (str_ends_with($h, '.pt') || str_ends_with($h, '.com.br')) return 'pt';
    $ped = pedidos();
    foreach ($ped as $t) if (in_array(substr($t, 0, 2), LINGUAS, true)) return substr($t, 0, 2);
    return $ped ? 'en' : 'pt';
}
/** Português do Brasil ou de Portugal: pelo domínio, pela escolha da pessoa ou pelo navegador. */
function variante_pt(): string {
    $h = host();
    if (str_ends_with($h, '.com.br')) return 'pt-BR';
    if (str_ends_with($h, '.pt')) return 'pt-PT';
    $c = $_COOKIE['tc_var'] ?? '';
    if ($c === 'PT') return 'pt-PT';
    if ($c === 'BR') return 'pt-BR';
    foreach (pedidos() as $t) if (str_starts_with($t, 'pt')) return ($t === 'pt' || $t === 'pt-br') ? 'pt-BR' : 'pt-PT';
    return 'pt-BR';
}

/** Troca {chaves} e, em Portugal, o vocabulário. */
function fmt(string $s, array $v = []): string {
    global $TXT, $LOC, $FORMAS;
    foreach ($v + $FORMAS as $k => $x) $s = str_replace('{' . $k . '}', (string)$x, $s);
    if ($LOC === 'pt-PT') $s = str_replace(array_keys($TXT['pt-PT']['trocas']), array_values($TXT['pt-PT']['trocas']), $s);
    return $s;
}
function t(string $k, array $v = []): string {
    global $TXT, $LANG, $LOC;
    $s = ($LOC === 'pt-PT' && isset($TXT['pt-PT'][$k]) && is_string($TXT['pt-PT'][$k])) ? $TXT['pt-PT'][$k] : ($TXT[$LANG][$k] ?? $k);
    return fmt($s, $v);
}
function mai(string $s): string { return mb_strtoupper(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

/** Formas do nome do instrumento para as frases: "o violão", "do violão", "seu violão"... */
function formas(array $inst): array {
    global $LANG, $LOC;
    [$n, $g] = $inst['nome'][$LOC];
    $f = $g === 'f';
    if ($LANG === 'pt') return ['inst' => $n, 'Inst' => mai($n), 'o_inst' => ($f ? 'a ' : 'o ') . $n, 'do_inst' => ($f ? 'da ' : 'do ') . $n, 'no_inst' => ($f ? 'na ' : 'no ') . $n, 'um_inst' => ($f ? 'uma ' : 'um ') . $n,
        'seu_inst' => ($LOC === 'pt-PT' ? ($f ? 'a sua ' : 'o seu ') : ($f ? 'sua ' : 'seu ')) . $n];
    if ($LANG === 'es') return ['inst' => $n, 'Inst' => mai($n), 'o_inst' => ($f ? 'la ' : 'el ') . $n, 'do_inst' => ($f ? 'de la ' : 'del ') . $n, 'no_inst' => ($f ? 'en la ' : 'en el ') . $n, 'um_inst' => ($f ? 'una ' : 'un ') . $n, 'seu_inst' => 'tu ' . $n];
    return ['inst' => $n, 'Inst' => mai($n), 'o_inst' => 'the ' . $n, 'do_inst' => 'the ' . $n, 'no_inst' => 'the ' . $n, 'um_inst' => (preg_match('/^[aeio]/i', $n) ? 'an ' : 'a ') . $n, 'seu_inst' => 'your ' . $n];
}

// ---------------------------------------------------------------- notas
/** "F#3" -> ['l' => 'F', 'a' => '#', 'o' => 3, 'm' => 54] (m = número MIDI) */
function nota(string $s): array {
    if (!preg_match('/^([A-G])([#b]?)(\d)$/', $s, $m)) throw new InvalidArgumentException('Nota inválida: ' . $s);
    $semi = [0, 2, 4, 5, 7, 9, 11][array_search($m[1], LETRAS, true)];
    return ['l' => $m[1], 'a' => $m[2], 'o' => (int)$m[3], 'm' => 12 * ((int)$m[3] + 1) + $semi + ($m[2] === '#' ? 1 : ($m[2] === 'b' ? -1 : 0))];
}
/** "B2+B3 E4" -> lista de cordas; 'p' é a outra nota do par em oitava (ou null) */
function cordas(string $notas): array {
    $out = [];
    foreach (explode(' ', trim($notas)) as $tok) {
        $pp = explode('+', $tok);
        $n = nota($pp[0]);
        $n['p'] = isset($pp[1]) ? nota($pp[1]) : null;
        $out[] = $n;
    }
    return $out;
}
function acid(string $a): string { return $a === '#' ? '♯' : ($a === 'b' ? '♭' : ''); }
function letra(array $n): string { return $n['l'] . acid($n['a']); }
function solfejo(array $n): string { global $LANG; return SOLFEJO[$LANG][array_search($n['l'], LETRAS, true)] . acid($n['a']); }
function hz(int $midi, float $a4 = 440.0): string {
    global $LANG;
    return number_format($a4 * 2 ** (($midi - 69) / 12), 2, $LANG === 'en' ? '.' : ',', '');
}
function rotulo_corda(string $tipo, int $n): string { return t($tipo === 'par' ? 'par_n' : 'corda_n', ['n' => $n]); }

// ---------------------------------------------------------------- endereços
function url_inst(string $chave, ?string $lang = null, bool $home = false): string {
    global $INST, $LANG;
    $lang ??= $LANG;
    return '/' . $lang . ($home ? '' : '/' . $INST[$chave]['slug'][$lang]);
}
function achar_inst(string $lang, string $slug): ?string {
    global $INST;
    foreach ($INST as $k => $i) if ($i['slug'][$lang] === $slug) return $k;
    return null;
}

// ---------------------------------------------------------------- roteador
$caminho = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$limpo = trim($caminho, '/');
$partes = $limpo === '' ? [] : explode('/', $limpo);

if ($limpo === 'sitemap.xml') { sitemap(); exit; }
// para os apps: links que abrem o app, manifest e dados em JSON (app/app.php)
if ($limpo === '.well-known/assetlinks.json') { assetlinks(); exit; }
if ($limpo === '.well-known/apple-app-site-association' || $limpo === 'apple-app-site-association') { aasa(); exit; }
if ($limpo === 'site.webmanifest') { manifesto(); exit; }
if ($partes && $partes[0] === 'api') { api($partes); exit; }

$APP = app_modo();
if (!$partes) { header('Vary: Accept-Language, Cookie'); header('Cache-Control: no-store'); header('Location: /' . lingua_inicial() . consulta_que_fica(), true, 302); exit; }

$LANG = in_array($partes[0], LINGUAS, true) ? $partes[0] : '';
if ($LANG === '') { $LANG = lingua_inicial(); $LOC = $LANG === 'pt' ? variante_pt() : $LANG; pagina_404(); exit; }
$LOC = $LANG === 'pt' ? variante_pt() : $LANG;
if (count($partes) > 2) { pagina_404(); exit; }
$HOME = count($partes) === 1;
$TEXTO = $HOME ? false : array_search($partes[1], array_column(PAGINAS, $LANG), true);      // página de privacidade ou de ajuda?
$CHAVE = $HOME || $TEXTO !== false ? 'violao' : achar_inst($LANG, $partes[1]);
if ($CHAVE === null) { pagina_404(); exit; }
if (str_ends_with($caminho, '/')) { header('Location: /' . $limpo . consulta_que_fica(), true, 301); exit; }
if ($TEXTO !== false) { pagina_texto(array_keys(PAGINAS)[$TEXTO]); exit; }
$FORMAS = formas($INST[$CHAVE]);

if (isset($_GET['parcial'])) {
    header('Content-Type: application/json; charset=utf-8'); header('X-Robots-Tag: noindex'); header('Cache-Control: no-cache'); header('Vary: Accept-Language, Cookie');
    echo json_encode(['inst' => $CHAVE, 'home' => $HOME, 'titulo' => titulo(), 'desc' => descricao(), 'canonico' => base() . url_inst($CHAVE, null, $HOME), 'conteudo' => conteudo()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
pagina();
exit;

// ---------------------------------------------------------------- textos da página
function titulo(): string {
    global $HOME, $CHAVE;
    return $HOME ? t('titulo_home') : ($CHAVE === 'cromatico' ? t('titulo_crom') : t('titulo_inst'));
}
function h1(): string {
    global $HOME, $CHAVE;
    return $HOME ? t('h1_home') : ($CHAVE === 'cromatico' ? t('h1_crom') : t('h1_inst'));
}
function intro(string $chave): string { global $TXT, $LANG; return fmt($TXT[$LANG]['intro'][$chave]); }
function lead(): string { global $HOME, $CHAVE; return $HOME ? t('lead_home') : intro($CHAVE); }
function descricao(): string {
    global $HOME, $CHAVE;
    if ($HOME) return t('desc_home');
    return ($CHAVE === 'cromatico' ? t('h1_crom') : t('h1_inst')) . ': ' . mb_strtolower(mb_substr(t('lead_home'), 0, 1)) . mb_substr(t('lead_home'), 1) . ' ' . intro($CHAVE);
}
function dicas(string $chave): array {
    global $TXT, $LANG, $INST;
    $d = $TXT[$LANG]['dicas'];
    $lista = $d[$chave] ?? (in_array($INST[$chave]['icone'], ['violino', 'violoncelo'], true) ? $d['arco'] : $d['violao']);
    return array_map(fn($x) => fmt($x[0] === '@' ? $d[substr($x, 1)] : $x), $lista);
}
/** Perguntas frequentes: a primeira é montada com a afinação mais usada do instrumento. */
function perguntas(): array {
    global $TXT, $LANG, $INST, $CHAVE;
    $out = [];
    $i = $INST[$CHAVE];
    if ($i['afinacoes']) {
        $cs = cordas($i['afinacoes'][0]['notas']);
        $comum = in_array($CHAVE, ['viola-caipira', 'guitarra-portuguesa', 'banjo', 'cavaquinho'], true);   // instrumentos sem uma afinação "padrão" única
        $out[] = [t($comum ? 'faq_comum_q' : 'faq_padrao_q'), t($i['cordas'] === 'par' ? 'faq_padrao_a_par' : 'faq_padrao_a', ['n' => count($cs), 'notas' => implode(', ', array_map('solfejo', $cs)), 'letras' => implode($LANG === 'en' ? ', ' : ' ', array_map('letra', $cs))])];
    }
    foreach ($TXT[$LANG]['faq'] as [$q, $a]) $out[] = [fmt($q), fmt($a)];
    return $out;
}

// ---------------------------------------------------------------- dados para o JavaScript
function dados_js(): array {
    global $INST, $TXT, $LANG, $LOC, $CHAVE, $HOME, $FORMAS, $APP;
    $guarda = $FORMAS;
    $insts = [];
    foreach (ORDEM as $k) {
        $i = $INST[$k];
        $FORMAS = formas($i);
        $afs = [];
        foreach ($i['afinacoes'] as $a) {
            $afs[] = ['id' => $a['id'], 'nome' => $a['nome'][$LANG], 'cordas' => array_map(fn($c) => ['l' => $c['l'], 'a' => acid($c['a']), 'o' => $c['o'], 'm' => $c['m'], 'p' => $c['p']['m'] ?? null, 'po' => $c['p']['o'] ?? null], cordas($a['notas']))];
        }
        $insts[$k] = [
            'nome' => mai($FORMAS['inst']), 'tipo' => $i['cordas'], 'af' => $afs,
            'url' => url_inst($k), 'h1' => $k === 'cromatico' ? t('h1_crom') : t('h1_inst'), 'lead' => intro($k),
            'alt' => ['pt' => url_inst($k, 'pt'), 'es' => url_inst($k, 'es'), 'en' => url_inst($k, 'en')],
        ];
    }
    $FORMAS = $guarda;
    $chaves = ['auto', 'mic_ligar', 'mic_desligar', 'mic_desligar_curto', 'ouvir', 'parar', 'pronto', 'pronto_crom', 'pedindo', 'ouvindo', 'ouvindo_crom', 'ruido_fundo', 'baixa', 'alta', 'mbaixa', 'malta', 'afinada', 'crom_baixa', 'crom_alta', 'crom_ok',
        'oitava', 'tocou', 'corda_n', 'par_n', 'sel_mic', 'sel_ouvido', 'tom_ref', 'tom_ref_crom', 'tudo_t', 'tudo_p', 'de_novo', 'ref_la', 'pausado', 'err_negado', 'err_sem_mic', 'err_inapp', 'err_suporte', 'err_geral', 'copiado',
        'freq_p', 'par_oitava', 'cta_btn', 'afinacao', 'instrumento', 'app_abrir'];
    $tx = [];
    foreach ($chaves as $c) $tx[$c] = $TXT[$LANG][$c] ?? $c;
    if ($LOC === 'pt-PT') foreach ($tx as $c => $s) $tx[$c] = str_replace(array_keys($TXT['pt-PT']['trocas']), array_values($TXT['pt-PT']['trocas']), $s);
    return ['lang' => $LANG, 'loc' => $LOC, 'versao' => VERSAO, 'inst' => $CHAVE, 'home' => $HOME, 'homeUrl' => '/' . $LANG, 'homeH1' => t('h1_home'), 'homeLead' => t('lead_home'),
        'insts' => $insts, 'sol' => SOLFEJO[$LANG], 'decimal' => $LANG === 'en' ? '.' : ',', 'aprende' => APRENDE . '/' . $LANG, 't' => $tx,
        'app' => $APP, 'api' => API_VERSAO];
}
/** Nas páginas de texto o JavaScript só cuida do idioma, do botão de compartilhar e dos links. */
function dados_js_curto(): array {
    global $LANG, $LOC, $APP;
    return ['lang' => $LANG, 'loc' => $LOC, 'versao' => VERSAO, 'app' => $APP, 'api' => API_VERSAO, 't' => ['copiado' => t('copiado'), 'app_abrir' => t('app_abrir')]];
}

// ---------------------------------------------------------------- pedaços de HTML
function chips(): string {
    global $INST, $CHAVE, $FORMAS;
    $guarda = $FORMAS;
    $h = '<nav class="insts" id="insts" aria-label="' . e(t('instrumento')) . '">';
    foreach (ORDEM as $k) {
        $FORMAS = formas($INST[$k]);
        $h .= '<a href="' . e(url_inst($k)) . '" data-inst="' . $k . '"' . ($k === $CHAVE ? ' aria-current="page"' : '') . '>' . icone($INST[$k]['icone'], 20) . '<span>' . e(mai($FORMAS['inst'])) . '</span></a>';
    }
    $FORMAS = $guarda;
    return $h . '</nav>';
}

function afinador(): string {
    global $INST, $CHAVE;
    $i = $INST[$CHAVE];
    $crom = $i['cordas'] === 'nenhuma';
    $h = '<section class="af" id="afinador" aria-label="' . e(h1()) . '" data-modo="' . ($crom ? 'crom' : 'corda') . '" data-mic="off" data-tom="" data-ativo="0">';
    // afinação e automático
    $h .= '<div class="af-cab"><label class="af-sel"><span class="so-leitor">' . e(t('afinacao')) . '</span><select id="af-afinacao">';
    foreach ($i['afinacoes'] as $n => $a) $h .= '<option value="' . $n . '">' . e($a['nome'][$GLOBALS['LANG']] . ' · ' . implode(' ', array_map('letra', cordas($a['notas'])))) . '</option>';
    $h .= '</select>' . icone('seta', 16, 'af-sel-seta') . '</label>'
        . '<button type="button" class="af-auto" id="af-auto" role="switch" aria-checked="true" aria-label="' . e(t('auto_nome')) . '" title="' . e(t('auto_dica')) . '"><span class="af-auto-trilho"><span class="af-auto-bola"></span></span>' . e(t('auto')) . '</button></div>';
    // visor
    $h .= '<div class="af-visor"><div class="af-nota frase" id="af-nota">' . e(t($crom ? 'pronto_crom' : 'pronto')) . '</div>'
        . '<p class="af-sub" id="af-sub"></p>'
        . '<div class="af-medidor" id="af-medidor" aria-hidden="true"><div class="af-palheta" id="af-palheta">' . palheta_svg() . '</div><div class="af-barras" id="af-barras">';
    for ($b = 0; $b < 31; $b++) {
        $alt = (int)round(30 + 70 * exp(-(($b - 15) ** 2) / 62));
        $h .= '<i style="--h:' . $alt . '%;--i:' . $b . ';--d:' . abs($b - 15) . '"' . ($b === 15 ? ' class="centro"' : '') . '></i>';
    }
    $h .= '</div><div class="af-escala"><span class="lado-b">♭ ' . e(t('lado_baixo')) . '</span><span class="af-cents" id="af-cents"></span><span class="lado-a">' . e(t('lado_alto')) . ' ♯</span></div></div>'
        . '<p class="af-fala" id="af-fala" role="status" aria-live="polite"></p></div>';
    // botões
    $h .= '<div class="af-acoes"><button type="button" class="botao principal" id="af-mic">' . icone('mic', 22) . '<span>' . e(t('mic_ligar')) . '</span></button>'
        . '<button type="button" class="botao sec" id="af-ouvir" aria-pressed="false">' . icone('som', 22) . '<span>' . e(t('ouvir')) . '</span></button></div>'
        . '<p class="af-aviso" id="af-aviso" role="alert" hidden></p>'
        . '<noscript><p class="af-aviso">' . e(t('sem_js')) . '</p></noscript>';
    // cordas (o JavaScript redesenha conforme a afinação e os nomes das notas)
    $h .= '<div class="af-cordas" id="af-cordas" role="group" aria-label="' . e(t('afinacao')) . '">';
    if ($i['afinacoes']) {
        $cs = cordas($i['afinacoes'][0]['notas']);
        foreach ($cs as $n => $c) {
            $num = count($cs) - $n;
            $h .= '<button type="button" class="corda" data-i="' . $n . '" aria-pressed="false" aria-label="' . e(rotulo_corda($i['cordas'], $num) . ': ' . letra($c) . $c['o'] . ' (' . solfejo($c) . ')') . '">'
                . '<span class="corda-fio"></span><span class="corda-bola"><b>' . e($c['l']) . '</b>' . ($c['a'] ? '<sup>' . acid($c['a']) . '</sup>' : '') . '</span><span class="corda-num">' . $num . '</span></button>';
        }
    }
    $h .= '</div>';
    // ajustes
    $h .= '<div class="af-ajustes"><div class="af-ref" role="group" aria-label="' . e(t('ref')) . '"><button type="button" id="af-ref-menos" aria-label="' . e(t('ref_menos')) . '">' . icone('menos', 18) . '</button>'
        . '<button type="button" class="af-ref-valor" id="af-ref-valor" title="' . e(t('ref_volta')) . '"><span>' . e(t('ref_la')) . ' = </span><b id="af-ref-hz">440</b><span> Hz</span></button>'
        . '<button type="button" id="af-ref-mais" aria-label="' . e(t('ref_mais')) . '">' . icone('mais', 18) . '</button></div>'
        . '<div class="seg" role="group" aria-label="' . e(t('nomes')) . '"><button type="button" data-nomes="abc" aria-pressed="true">C D E</button><button type="button" data-nomes="do" aria-pressed="false">' . e(t('nomes_do')) . '</button></div></div>'
        . '<p class="af-privado">' . icone('escudo', 16) . '<span>' . e(t('privado')) . '</span></p>';
    // festa (aparece quando todas as cordas ficam afinadas)
    $h .= '<div class="af-festa" id="af-festa" hidden><div class="confete" id="af-confete" aria-hidden="true"></div>'
        . '<button type="button" class="af-festa-fechar" id="af-festa-fechar" aria-label="' . e(t('fechar')) . '">' . icone('fechar', 20) . '</button>' . batuta_svg(84, 'feliz')
        . '<p class="af-festa-t">' . e(t('tudo_t')) . '</p><p>' . e(t('tudo_p')) . '</p>'
        . '<div class="af-festa-botoes"><button type="button" class="botao principal" id="af-de-novo">' . e(t('de_novo')) . '</button>'
        . (mostra_aulas() ? '<a class="botao sec" href="' . e(APRENDE . '/' . $GLOBALS['LANG']) . '">' . icone('livro', 20) . '<span>' . e(t('cta_btn')) . '</span></a>' : '') . '</div></div>';
    return $h . '</section>';
}

/** Tudo que fica abaixo do afinador: como afinar, tabelas, dicas, perguntas, outros instrumentos e convite para as aulas. */
function conteudo(): string {
    global $INST, $CHAVE, $TXT, $LANG, $FORMAS;
    $i = $INST[$CHAVE];
    $crom = $i['cordas'] === 'nenhuma';
    $h = '';
    // como afinar
    $h .= '<section class="cartao c-como"><h2>' . icone('lista', 22) . '<span>' . e(t($crom ? 'como_crom_t' : 'como_t')) . '</span></h2><ol class="passos">';
    foreach ($TXT[$LANG][$crom ? 'passos_crom' : 'passos'] as [$tt, $pp]) $h .= '<li><h3>' . e(fmt($tt)) . '</h3><p>' . e(fmt($pp)) . '</p></li>';
    $h .= '</ol></section>';
    // afinações e frequências
    if (!$crom) {
        $h .= '<section class="cartao c-tab"><h2>' . icone('ajuste', 22) . '<span>' . e(t('tab_t')) . '</span></h2>';
        if (count($i['afinacoes']) > 1) {
            $h .= '<p class="suave">' . e(t('tab_p')) . '</p><div class="rolagem"><table class="tabela"><thead><tr><th>' . e(t('tab_afinacao')) . '</th><th>' . e(t('tab_notas')) . '</th><th><span class="so-leitor">' . e(t('tab_usar')) . '</span></th></tr></thead><tbody>';
            foreach ($i['afinacoes'] as $n => $a) {
                $h .= '<tr><th scope="row">' . e($a['nome'][$LANG]) . '</th><td class="notas">' . e(implode(' ', array_map('letra', cordas($a['notas'])))) . '</td>'
                    . '<td><button type="button" class="mini" data-usar="' . $n . '">' . e(t('tab_usar')) . '</button></td></tr>';
            }
            $h .= '</tbody></table></div>';
        }
        $h .= '<h3 class="sub">' . e(t('freq_t')) . '</h3><p class="suave" id="freq-p">' . e(t('freq_p', ['af' => $i['afinacoes'][0]['nome'][$LANG], 'a4' => '440'])) . '</p>'
            . '<div class="rolagem"><table class="tabela" id="freq"><thead><tr><th>' . e(t('freq_corda')) . '</th><th>' . e(t('freq_nota')) . '</th><th>' . e(t('freq_hz')) . '</th></tr></thead><tbody>';
        $cs = cordas($i['afinacoes'][0]['notas']);
        foreach ($cs as $n => $c) {
            $par = $c['p'];
            $h .= '<tr><th scope="row">' . e(rotulo_corda($i['cordas'], count($cs) - $n)) . '</th><td><b class="notas">' . e(letra($c) . $c['o'] . ($par ? ' + ' . letra($par) . $par['o'] : '')) . '</b> ' . e(solfejo($c)) . '</td>'
                . '<td>' . e(hz($c['m']) . ($par ? ' + ' . hz($par['m']) : '')) . ' Hz</td></tr>';
        }
        $h .= '</tbody></table></div></section>';
    } else {
        $h .= '<section class="cartao c-tab"><h2>' . icone('ajuste', 22) . '<span>' . e(t('freq_t')) . '</span></h2><div class="rolagem"><table class="tabela" id="freq"><thead><tr><th>' . e(t('freq_nota')) . '</th><th>' . e(t('freq_hz')) . '</th></tr></thead><tbody>';
        foreach (['C4', 'C#4', 'D4', 'D#4', 'E4', 'F4', 'F#4', 'G4', 'G#4', 'A4', 'A#4', 'B4'] as $s) { $c = nota($s); $h .= '<tr><th scope="row"><b class="notas">' . e(letra($c) . $c['o']) . '</b> ' . e(solfejo($c)) . '</th><td>' . e(hz($c['m'])) . ' Hz</td></tr>'; }
        $h .= '</tbody></table></div></section>';
    }
    // dicas
    $h .= '<section class="cartao c-dicas"><h2>' . icone('lampada', 22) . '<span>' . e(t('dicas_t')) . '</span></h2><ul class="dicas">';
    foreach (dicas($CHAVE) as $d) $h .= '<li>' . e($d) . '</li>';
    $h .= '</ul></section>';
    // perguntas
    $h .= '<section class="cartao c-faq"><h2>' . icone('pergunta', 22) . '<span>' . e(t('faq_t')) . '</span></h2><div class="faq">';
    foreach (perguntas() as [$q, $a]) $h .= '<details><summary>' . e($q) . '</summary><p>' . e($a) . '</p></details>';
    $h .= '</div></section>';
    // outros instrumentos
    $guarda = $FORMAS;
    $h .= '<section class="cartao c-outros"><h2>' . icone('onda', 22) . '<span>' . e(t('outros_t')) . '</span></h2><div class="outros">';
    foreach (ORDEM as $k) {
        if ($k === $CHAVE) continue;
        $FORMAS = formas($INST[$k]);
        $h .= '<a href="' . e(url_inst($k)) . '" data-inst="' . $k . '" data-subir="1">' . icone($INST[$k]['icone'], 22) . '<span>' . e($k === 'cromatico' ? t('h1_crom') : mai($FORMAS['inst'])) . '</span></a>';
    }
    $FORMAS = $guarda;
    $h .= '</div></section>';
    // app nas lojas (só aparece com app publicado) e convite para as aulas
    $h .= bloco_app();
    if (mostra_aulas()) $h .= '<section class="cta">' . batuta_svg(92) . '<div><h2>' . e(t('cta_t')) . '</h2><p>' . e(t('cta_p')) . '</p>'
        . '<a class="botao escuro" href="' . e(APRENDE . '/' . $LANG) . '">' . icone('livro', 20) . '<span>' . e(t('cta_btn')) . '</span></a></div></section>';
    return $h;
}

/** Botões das lojas. Vazio enquanto não houver app publicado, e sempre vazio dentro do app. */
function botoes_lojas(): string {
    global $APP;
    $lojas = $APP === '' ? lojas_no_site() : [];
    if (!$lojas) return '';
    $h = '<div class="lojas" id="app-lojas">';
    foreach ($lojas as $k => $l) $h .= '<a class="botao escuro" href="' . e($l['url']) . '" data-loja="' . $k . '" data-id="' . e($l['id']) . '" rel="noopener">' . icone('baixar', 20) . '<span>' . e($l['nome']) . '</span></a>';
    return $h . '</div>';
}
function bloco_app(): string {
    $b = botoes_lojas();
    return $b === '' ? '' : '<section class="cartao c-app"><h2>' . icone('celular', 22) . '<span>' . e(t('app_t')) . '</span></h2><p>' . e(t('app_p')) . '</p>' . $b . '</section>';
}

function idiomas(array $urls): string {
    global $LANG, $LOC;
    $ops = [['pt', 'BR', 'pt-BR', 'Português (Brasil)', 'br'], ['pt', 'PT', 'pt-PT', 'Português (Portugal)', 'pt'], ['es', '', 'es', 'Español', 'es'], ['en', '', 'en', 'English', 'gb']];
    $agora = ['pt-BR' => 'br', 'pt-PT' => 'pt', 'es' => 'es', 'en' => 'gb'][$LOC] ?? 'gb';
    $h = '<details class="idioma" id="idioma"><summary aria-label="' . e(t('idioma')) . '">' . bandeira($agora, 14) . '<span>' . strtoupper($LANG === 'pt' ? $LOC : $LANG) . '</span></summary><div class="idioma-lista">';
    foreach ($ops as [$l, $var, $loc, $nome, $pais]) {
        $h .= '<a href="' . e($urls[$l]) . '" hreflang="' . $loc . '" lang="' . $loc . '" data-lang="' . $l . '" data-var="' . $var . '"' . ($loc === $LOC ? ' aria-current="true"' : '') . '>' . bandeira($pais) . '<span>' . e($nome) . '</span></a>';
    }
    return $h . '</div></details>';
}

/** Bandeira pequena (desenho simplificado), para o menu de idiomas: br, pt, es, gb ou eu. Decorativa: o nome vai em texto ao lado. */
function bandeira(string $pais, int $alt = 15): string {
    static $n = 0; $n++;
    $d = [
        'br' => '<rect width="30" height="20" fill="#009C3B"/><path d="M15 2.4 27.4 10 15 17.6 2.6 10Z" fill="#FFDF00"/><circle cx="15" cy="10" r="4.3" fill="#002776"/>',
        'pt' => '<rect width="30" height="20" fill="#DA291C"/><rect width="12" height="20" fill="#046A38"/><circle cx="12" cy="10" r="4.4" fill="#FFE900"/><path d="M10.1 7.4h3.8v3.4a1.9 1.9 0 0 1-3.8 0Z" fill="#fff" stroke="#DA291C" stroke-width=".9"/>',
        'es' => '<rect width="30" height="20" fill="#AA151B"/><rect y="5" width="30" height="10" fill="#F1BF00"/>',
        'eu' => '<rect width="30" height="20" fill="#003399"/>' . implode('', array_map(fn($k) => '<circle cx="' . round(15 + 6 * sin($k * M_PI / 6), 2) . '" cy="' . round(10 - 6 * cos($k * M_PI / 6), 2) . '" r=".95" fill="#FFCC00"/>', range(0, 11))),
        'gb' => '<clipPath id="bgb' . $n . '"><path d="M15 10h15v10zv10H0zH0V0zV0h15z"/></clipPath><rect width="30" height="20" fill="#012169"/><path d="M0 0l30 20M30 0L0 20" stroke="#fff" stroke-width="4"/><path d="M0 0l30 20M30 0L0 20" stroke="#C8102E" stroke-width="2" clip-path="url(#bgb' . $n . ')"/><path d="M15 0v20M0 10h30" stroke="#fff" stroke-width="6"/><path d="M15 0v20M0 10h30" stroke="#C8102E" stroke-width="3.4"/>',
    ][$pais] ?? '';
    return $d === '' ? '' : '<svg class="bandeira" viewBox="0 0 30 20" width="' . (int)round($alt * 1.5) . '" height="' . $alt . '" aria-hidden="true" focusable="false">' . $d . '</svg>';
}


function cabeca(string $titulo, string $desc, ?string $canonico, array $alt = [], string $extra = ''): string {
    global $LOC, $APP;
    $b = base();
    // no iPhone, com o app na App Store, o Safari mostra a faixa "Abrir no app"
    $lojas = $APP === '' && $canonico ? lojas_no_site() : [];
    if (isset($lojas['ios'])) $extra .= '<meta name="apple-itunes-app" content="app-id=' . e($lojas['ios']['id']) . ', app-argument=' . e($canonico) . '">';
    $h = '<!doctype html><html lang="' . $LOC . '"' . ($APP !== '' ? ' data-app="' . $APP . '"' : '') . '><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">'
        . '<title>' . e($titulo) . '</title><meta name="description" content="' . e($desc) . '">'
        . '<meta name="theme-color" content="#2B2B33"><meta name="color-scheme" content="light dark"><meta name="application-name" content="TOCATU Afinador"><meta name="apple-mobile-web-app-title" content="Afinador">';
    if ($canonico) $h .= '<link rel="canonical" href="' . e($canonico) . '">';
    foreach ($alt as $l => $u) $h .= '<link rel="alternate" hreflang="' . $l . '" href="' . e($b . $u) . '">';
    $h .= '<meta property="og:type" content="website"><meta property="og:site_name" content="TOCATU"><meta property="og:title" content="' . e($titulo) . '"><meta property="og:description" content="' . e($desc) . '">'
        . '<meta property="og:image" content="' . $b . '/assets/og-afinador.png"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">'
        . ($canonico ? '<meta property="og:url" content="' . e($canonico) . '">' : '')
        . '<meta name="twitter:card" content="summary_large_image">'
        . '<link rel="icon" href="/favicon.ico" sizes="48x48"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/apple-touch-icon.png"><link rel="manifest" href="/site.webmanifest?lang=' . $LOC . '">'
        . '<link rel="preload" href="/assets/fonts/fredoka-700.woff2" as="font" type="font/woff2" crossorigin><link rel="preload" href="/assets/fonts/grotesk-700.woff2" as="font" type="font/woff2" crossorigin>'
        . '<link rel="stylesheet" href="/assets/afinador.css?v=' . VERSAO . '">' . $extra . '</head><body>';
    return $h;
}

/** Barra "Sites da TOCATU": em cima do topo de cada site, leva aos outros. $aqui marca o site atual. Igual em todos os sites (o estilo vai junto). */
function tocatu_familia(string $aqui, string $lang = 'pt'): string {
    if (!in_array($lang, ['pt', 'es', 'en'], true)) $lang = 'pt';
    $sites = [['equipa', 'EQUIPA', 'https://equipa.tocatu.com/' . $lang, '#FF5A5F'], ['aprende', 'APRENDE', 'https://aprende.tocatu.com/' . $lang, '#4DA3FF'], ['toca', 'TOCA', 'https://toca.tocatu.com/' . $lang, '#FF9F1C'],
        ['tocatudo', 'tocatudo', 'https://tocatudo.com/' . $lang, '#00C2A8'], ['news', 'News', 'https://news.tocatu.com/' . $lang, '#C9C9DE']];
    $h = '<style>.fam{background:#14142B;color:#fff;font:700 .78rem/1 "Space Grotesk",system-ui,sans-serif;letter-spacing:.07em;padding-top:env(safe-area-inset-top,0px)}'
        . '.fam-in{display:flex;align-items:center;gap:2px;overflow-x:auto;scrollbar-width:none;padding:0 max(8px,calc(4vw - 8px),env(safe-area-inset-right,0px)) 0 max(8px,calc(4vw - 8px),env(safe-area-inset-left,0px))}'
        . '.fam-in::-webkit-scrollbar{display:none}'
        . '.fam a{display:inline-flex;align-items:center;gap:7px;flex:none;min-height:40px;padding:0 10px;border-radius:8px;color:#fff;text-decoration:none;white-space:nowrap;opacity:.84}'
        . '.fam a::before{content:"";width:8px;height:8px;border-radius:50%;background:var(--c)}'
        . '.fam a:hover{opacity:1;background:rgba(255,255,255,.1)}'
        . '.fam a:focus-visible{outline:2px solid #fff;outline-offset:-3px;opacity:1}'
        . '.fam a[aria-current]{opacity:1;color:var(--c);box-shadow:inset 0 -3px 0 var(--c);border-radius:8px 8px 0 0}'
        . '.fam a.fam-casa{font:700 .95rem/1 Fredoka,"Space Grotesk",system-ui,sans-serif;letter-spacing:.01em;opacity:1;margin-right:4px;gap:1px}'
        . '.fam a.fam-casa::before{display:none}.fam a.fam-casa span{color:#FF9F1C;font-size:.72em}'
        . '.fam a.fam-tt{font-family:Fredoka,"Space Grotesk",system-ui,sans-serif;font-size:.9rem;letter-spacing:0}'
        . '@media (max-width:560px){.fam{font-size:.72rem;letter-spacing:.03em}.fam-in{gap:0;-webkit-mask-image:linear-gradient(90deg,#000 calc(100% - 22px),transparent);mask-image:linear-gradient(90deg,#000 calc(100% - 22px),transparent)}.fam a{padding:0 6px;gap:5px}.fam a::before{width:6px;height:6px}.fam a.fam-casa{font-size:.86rem;margin-right:0}.fam a.fam-tt{font-size:.82rem}}'
        . '[data-app] .fam{display:none}@media print{.fam{display:none}}</style>'
        . '<nav class="fam" aria-label="TOCATU.com"><div class="fam-in"><a class="fam-casa" href="https://tocatu.com/" translate="no">TOCATU<span>.com</span></a>';
    foreach ($sites as [$k, $nome, $url, $cor])
        $h .= '<a' . ($k === 'tocatudo' ? ' class="fam-tt"' : '') . ' href="' . $url . '" style="--c:' . $cor . '" translate="no"' . ($k === $aqui ? ' aria-current="true"' : '') . '>' . $nome . '</a>';
    return $h . '</div></nav>';
}

/** $urls: a página em cada idioma, para o menu. Dentro do app não há topo: o menu de idioma vai ao lado do título. */
function topo(array $urls, string $pular = '#afinador'): string {
    global $LANG, $APP;
    $h = '<a class="pular" href="' . $pular . '">' . e(t($pular === '#afinador' ? 'pular' : 'pular_texto')) . '</a>' . icones_bloco();
    if ($APP !== '') return $h;
    return $h . tocatu_familia('', $LANG) . '<header class="topo"><a class="marca" href="/' . $LANG . '" data-home="1" aria-label="TOCATU Afinador"><img src="/assets/logo-afinador-fundo-escuro.svg?v=' . VERSAO . '" width="178" height="40" alt="TOCATU Afinador"></a>'
        . '<nav aria-label="TOCATU"><a class="lk" href="' . e(APRENDE . '/' . $LANG) . '">' . icone('livro', 20) . '<span>' . e(t('nav_aulas')) . '</span></a>' . idiomas($urls) . '</nav></header>';
}
function url_pagina(string $qual, ?string $lang = null): string {
    global $LANG;
    $lang ??= $LANG;
    return '/' . $lang . '/' . PAGINAS[$qual][$lang];
}

function rodape(): string {
    global $LANG, $APP;
    if ($APP !== '') return pe_app();
    $h = '<footer class="rodape"><div class="rodape-dentro"><p class="lema"><b class="c1">EQUIPA</b><i>·</i><b class="c2">APRENDE</b><i>·</i><b class="c3">TOCA</b></p><p>' . e(t('rodape')) . '</p><p class="rodape-links">';
    foreach (REDES as $n => $u) $h .= '<a href="' . e($u) . '" rel="noopener">' . $n . '</a>';
    $h .= '<a href="' . e(APRENDE . '/' . $LANG) . '">' . e(t('nav_aulas')) . '</a><a href="' . url_pagina('ajuda') . '">' . e(t('ajuda')) . '</a><a href="' . url_pagina('privacidade') . '">' . e(t('privacidade')) . '</a>'
        . '<button type="button" class="link" id="compartilhar">' . icone('enviar', 16) . '<span>' . e(t('compartilhar')) . '</span></button></p>'
        . '<p class="pequeno">© ' . date('Y') . ' TOCATU · ' . e(t('direitos')) . ' <a href="https://torremundi.com" target="_blank" rel="noopener">@torremundi.com</a></p></div></footer>';
    return $h;
}
/** Rodapé de dentro do app: só ajuda, privacidade, compartilhar e a versão. */
function pe_app(): string {
    return '<footer class="app-pe"><a href="' . url_pagina('ajuda') . '">' . e(t('ajuda')) . '</a><a href="' . url_pagina('privacidade') . '">' . e(t('privacidade')) . '</a>'
        . '<button type="button" class="link" id="compartilhar">' . icone('enviar', 16) . '<span>' . e(t('compartilhar')) . '</span></button>'
        . '<span class="pequeno">' . e(t('app_nome')) . ' · ' . e(t('versao')) . ' ' . VERSAO . '</span></footer>';
}

function pagina(): void {
    global $LANG, $LOC, $CHAVE, $HOME, $INST, $APP;
    $b = base();
    $canonico = $b . url_inst($CHAVE, null, $HOME);
    $alt = [];
    foreach (LINGUAS as $l) $alt[$l] = url_inst($CHAVE, $l, $HOME);
    $urls = $alt;
    $alt['x-default'] = url_inst($CHAVE, 'en', $HOME);
    // dados estruturados
    $faq = [];
    foreach (perguntas() as [$q, $a]) $faq[] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    $trilha = [['@type' => 'ListItem', 'position' => 1, 'name' => t('h1_home'), 'item' => $b . '/' . $LANG]];
    if (!$HOME) $trilha[] = ['@type' => 'ListItem', 'position' => 2, 'name' => h1(), 'item' => $canonico];
    $ld = ['@context' => 'https://schema.org', '@graph' => [
        ['@type' => 'WebApplication', 'name' => h1() . ' TOCATU', 'url' => $canonico, 'description' => descricao(), 'applicationCategory' => 'MusicApplication', 'operatingSystem' => 'Any', 'inLanguage' => $LOC, 'isAccessibleForFree' => true,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'EUR'], 'publisher' => ['@type' => 'Organization', 'name' => 'TOCATU', 'url' => 'https://tocatu.com']],
        ['@type' => 'FAQPage', 'mainEntity' => $faq],
        ['@type' => 'BreadcrumbList', 'itemListElement' => $trilha],
    ]];
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-cache');
    header('Vary: Accept-Language, Cookie');
    header('Content-Language: ' . $LOC);
    echo cabeca(titulo(), descricao(), $canonico, $alt, '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . '</script>');
    echo topo($urls);
    echo '<main><div class="intro"><h1 id="h1">' . e(h1()) . '</h1><p id="lead">' . e(lead()) . '</p>' . ($APP !== '' ? idiomas($urls) : '') . '</div>' . chips()
        . '<div class="palco">' . afinador() . '</div><div class="conteudo" id="conteudo">' . conteudo() . '</div></main>';
    echo rodape();
    echo '<script>window.AF=' . json_encode(dados_js(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . ';</script>'
        . '<script src="/assets/nucleo.js?v=' . VERSAO . '" defer></script><script src="/assets/afinador.js?v=' . VERSAO . '" defer></script></body></html>';
}

function pagina_404(): void {
    global $INST, $FORMAS, $LANG, $APP;
    // dentro do app, endereço que não existe volta para o afinador (no app Android em tela cheia, uma página 404 derruba o app)
    if ($APP !== '') { header('Cache-Control: no-store'); header('Location: /' . $LANG . consulta_que_fica(), true, 302); return; }
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex');
    echo cabeca(t('titulo_404'), t('p_404'), null);
    echo '<a class="pular" href="#lista">' . e(t('pular')) . '</a>' . icones_bloco()
        . ($GLOBALS['APP'] !== '' ? '' : tocatu_familia('', $LANG) . '<header class="topo"><a class="marca" href="/' . $LANG . '" aria-label="TOCATU Afinador"><img src="/assets/logo-afinador-fundo-escuro.svg?v=' . VERSAO . '" width="178" height="40" alt="TOCATU Afinador"></a></header>');
    echo '<main class="pag-404"><div class="intro"><h1>' . e(t('h1_404')) . '</h1><p>' . e(t('p_404')) . '</p></div><section class="cartao" id="lista"><div class="outros">';
    foreach (ORDEM as $k) {
        $FORMAS = formas($INST[$k]);
        echo '<a href="' . e(url_inst($k)) . '">' . icone($INST[$k]['icone'], 22) . '<span>' . e($k === 'cromatico' ? t('h1_crom') : mai($FORMAS['inst'])) . '</span></a>';
    }
    echo '</div></section></main>' . rodape() . '</body></html>';
}

// ---------------------------------------------------------------- páginas de texto (privacidade e ajuda)
/** Texto com {nome}, {email}, {cnpd} e {privacidade} trocados pelos links. */
function rico(string $s): string {
    return strtr(e(fmt($s)), [
        '{nome}' => '<strong>Luís Gustavo Ruiz</strong>',
        '{email}' => '<a href="mailto:' . CONTATO . '">' . CONTATO . '</a>',
        '{cnpd}' => '<a href="https://www.cnpd.pt" rel="noopener">cnpd.pt</a>',
        '{privacidade}' => '<a href="' . url_pagina('privacidade') . '">' . e(t('politica')) . '</a>',
    ]);
}

function pagina_texto(string $qual): void {
    global $LANG, $LOC, $APP;
    $P = (require __DIR__ . '/app/textos-paginas.php')[$LANG][$qual];
    $b = base();
    $alt = [];
    foreach (LINGUAS as $l) $alt[$l] = url_pagina($qual, $l);
    $urls = $alt;
    $alt['x-default'] = $alt['en'];
    $tem_app = (bool)lojas_no_site();
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-cache');
    header('Vary: Accept-Language, Cookie');
    header('Content-Language: ' . $LOC);
    echo cabeca(fmt($P['titulo']), fmt($P['desc']), $b . url_pagina($qual), $alt);
    echo topo($urls, '#conteudo');
    echo '<main class="pag-texto" id="conteudo"><a class="voltar" href="/' . $LANG . '">' . icone('seta', 18) . '<span>' . e(t('voltar_afinador')) . '</span></a>'
        . '<div class="intro"><h1>' . e(fmt($P['h1'])) . '</h1>' . ($APP !== '' ? idiomas($urls) : '') . '</div>';
    if (isset($P['atualizado'])) echo '<p class="suave data">' . e(fmt($P['atualizado'])) . '</p>';
    if (isset($P['resumo'])) {
        echo '<ul class="resumo">';
        foreach ($P['resumo'] as $r) echo '<li>' . icone('check', 20) . '<span>' . e(fmt($r)) . '</span></li>';
        echo '</ul>';
    }
    foreach ($P['secoes'] as $sec) {
        if (($sec['se'] ?? '') === 'app' && (!$tem_app || $APP !== '')) continue;
        echo '<section class="cartao texto"><h2>' . e(fmt($sec['t'])) . '</h2>';
        foreach ($sec['b'] as $bl) {
            if (is_string($bl)) echo '<p>' . rico($bl) . '</p>';
            elseif (isset($bl['ul']) || isset($bl['ol'])) {
                $tag = isset($bl['ol']) ? 'ol' : 'ul';
                echo '<' . $tag . '>';
                foreach ($bl[$tag] as $li) echo '<li>' . rico($li) . '</li>';
                echo '</' . $tag . '>';
            }
            elseif (isset($bl['afinador'])) echo '<p><a class="botao principal" href="/' . $LANG . '">' . icone('mic', 20) . '<span>' . e(t('abrir_afinador')) . '</span></a></p>';
            elseif (isset($bl['lojas'])) echo botoes_lojas();
        }
        echo '</section>';
    }
    echo '</main>' . rodape();
    echo '<script>window.AF=' . json_encode(dados_js_curto(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . ';</script>'
        . '<script src="/assets/afinador.js?v=' . VERSAO . '" defer></script></body></html>';
}

function sitemap(): void {
    global $INST;
    $b = base();
    header('Content-Type: application/xml; charset=utf-8');
    echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
    $grupos = [[null, true]];
    foreach (ORDEM as $k) $grupos[] = [$k, false];
    foreach ($grupos as [$k, $home]) {
        foreach (LINGUAS as $l) {
            echo '<url><loc>' . $b . url_inst($k ?? 'violao', $l, $home) . '</loc>';
            foreach (LINGUAS as $l2) echo '<xhtml:link rel="alternate" hreflang="' . $l2 . '" href="' . $b . url_inst($k ?? 'violao', $l2, $home) . '"/>';
            echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . $b . url_inst($k ?? 'violao', 'en', $home) . '"/></url>' . "\n";
        }
    }
    foreach (array_keys(PAGINAS) as $qual) {
        foreach (LINGUAS as $l) {
            echo '<url><loc>' . $b . url_pagina($qual, $l) . '</loc>';
            foreach (LINGUAS as $l2) echo '<xhtml:link rel="alternate" hreflang="' . $l2 . '" href="' . $b . url_pagina($qual, $l2) . '"/>';
            echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . $b . url_pagina($qual, 'en') . '"/></url>' . "\n";
        }
    }
    echo '</urlset>';
}
