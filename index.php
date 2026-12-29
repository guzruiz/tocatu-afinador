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

const VERSAO = '4.6';                         // troque a cada publicação: derruba o cache de CSS e JS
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
        . '<meta name="theme-color" content="#FFFFFF"><meta name="color-scheme" content="light dark"><meta name="application-name" content="TOCATU Afinador"><meta name="apple-mobile-web-app-title" content="Afinador">';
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
function tocatu_familia(string $aqui, string $lang = 'pt', ?array $conta = null): string {
    // Menu igual ao do tocatu.com (24/12/2026): logo, sites em pílulas e conta. $conta = [link, nome, inicial] em quem tem sessão própria;
    // sem $conta (EQUIPA, NEWS, afinador) o botão pergunta à central pelo /sso/eu, como na home.
    if (!in_array($lang, ['pt', 'es', 'en'], true)) $lang = 'pt';
    $x = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    [$tEntrar, $tConta] = ['pt' => ['Entrar', 'Minha conta'], 'es' => ['Entrar', 'Mi cuenta'], 'en' => ['Log in', 'My account']][$lang];
    $sites = [['equipa', 'EQUIPA', 'https://equipa.tocatu.com/' . $lang, '#FF5A5F'], ['aprende', 'APRENDE', 'https://aprende.tocatu.com/' . $lang, '#4DA3FF'], ['toca', 'TOCA', 'https://toca.tocatu.com/' . $lang, '#FF9F1C'],
        ['tocatudo', 'tocatudo', 'https://tocatudo.com/' . $lang, '#fff'], ['news', 'NEWS', 'https://news.tocatu.com/' . $lang, '#14142B']];
    $h = '<style>'
        . '.fam{background:#fff;color:#14142B;border-bottom:1px solid rgba(20,20,43,.08);padding-top:env(safe-area-inset-top,0px);font:700 .92rem/1.2 "Space Grotesk",system-ui,sans-serif}'
        . '.fam-in{display:flex;align-items:center;gap:16px;min-height:84px;box-sizing:border-box;padding:6px max(16px,4vw,env(safe-area-inset-right,0px)) 6px max(16px,4vw,env(safe-area-inset-left,0px))}'
        . '.fam a{text-decoration:none;box-sizing:border-box}'
        . '.fam a:focus-visible{outline:3px solid #1E6FD0;outline-offset:2px}'
        . '.fam-casa{display:block;flex:none;padding:10px 0}'
        . '.fam-casa svg{display:block;height:56px;width:auto}'
        . '.fam-sites{display:flex;align-items:center;gap:6px;min-width:0;overflow-x:auto;scrollbar-width:none;padding:3px 0}'
        . '.fam-sites::-webkit-scrollbar{display:none}'
        . '.fam-sites a{display:inline-flex;align-items:center;gap:7px;flex:none;min-height:42px;padding:8px 16px;border-radius:999px;background:var(--c);color:#14142B;font:700 .92rem/1.2 Fredoka,"Space Grotesk",system-ui,sans-serif;letter-spacing:.06em;white-space:nowrap;transition:transform .12s ease-out,filter .15s}'
        . '.fam-sites a:hover{color:#14142B;filter:brightness(1.07)}'
        . '.fam-sites a:active{transform:scale(.96)}'
        . '.fam-sites a:focus-visible{outline-offset:-3px;outline-color:#14142B}'
        . '.fam-aba{border-bottom:0}.fam-aba .fam-in{align-items:stretch;padding-bottom:0}.fam-aba .fam-casa,.fam-aba .fam-conta{align-self:center}'
        . '.fam-aba .fam-sites{padding:0 14px;margin-left:-14px}'
        . '.fam-sites a[aria-current]{position:relative;align-self:flex-end;min-height:60px;padding:8px 24px;border-radius:18px 18px 0 0;font-size:1.12rem}'      // a área aberta vira aba e encosta na linha de baixo, que tem a mesma cor (css de cada site)
        . '.fam-sites a[aria-current]:hover{filter:none}.fam-sites a[aria-current]:active{transform:none}'
        . '.fam-sites a[aria-current]::before,.fam-sites a[aria-current]::after{content:"";position:absolute;bottom:0;right:100%;width:12px;height:12px;background:radial-gradient(circle at 0 0,transparent 11.5px,var(--c) 12px)}'
        . '.fam-sites a[aria-current]::after{right:auto;left:100%;transform:scaleX(-1)}'
        . '.fam-sites a.fam-nw,.fam-sites a.fam-nw:hover{color:#fff}'
        . '.fam-sites a.fam-nw:hover{filter:brightness(1.6)}'
        . '.fam-sites a.fam-nw:focus-visible{outline-color:#fff}'
        . '.fam-sites a.fam-tt{padding:6px 14px 6px 12px;margin-left:6px;border:1.5px solid #14142B;letter-spacing:0}'
        . '.fam-tt svg{width:18px;height:19px;flex:none}'
        . '.fam-tt span{display:grid;gap:3px;text-align:left}'
        . '.fam-tt b{font:700 1.02rem/1 Fredoka,system-ui,sans-serif}'
        . '.fam-tt small{font:700 .62rem/1 "Space Grotesk",system-ui,sans-serif;opacity:.72;letter-spacing:.02em}'
        . '.fam-sites a.fam-tt:hover,.fam-sites a.fam-tt[aria-current]{background:#14142B;color:#fff;filter:none}'
        . '.fam-sites a.fam-tt[aria-current]{--c:#14142B!important;border:0;margin:0 6px 0 12px;padding:8px 22px 8px 20px}'
        . '.fam-sites a.fam-tt:focus-visible{outline-color:#4DA3FF}'
        . '.fam a.fam-conta{display:inline-flex;align-items:center;gap:9px;flex:none;margin-left:auto;min-height:48px;padding:10px 22px 10px 18px;border-radius:999px;background:#14142B;color:#fff;font:700 1rem/1.2 "Space Grotesk",system-ui,sans-serif;white-space:nowrap}'
        . '.fam a.fam-conta:hover{color:#fff;filter:brightness(1.6)}'
        . '.fam-conta svg{width:22px;height:22px;flex:none}'
        . '.fam-conta span{max-width:10em;overflow:hidden;text-overflow:ellipsis}'
        . '.fam-av{display:inline-grid;place-items:center;flex:none;width:28px;height:28px;border-radius:50%;background:#FF9F1C;color:#14142B;font:700 .95rem/1 Fredoka,system-ui,sans-serif}'
        . '@media (max-width:1060px){.fam-in{flex-wrap:wrap;gap:0 12px;min-height:0;padding-top:4px;padding-bottom:8px}.fam-casa svg{height:44px}.fam-sites{order:3;flex:1 1 100%;margin:0 calc(-1*max(16px,4vw));padding:2px max(16px,4vw)}.fam-sites a{min-height:40px;padding:8px 14px;font-size:.86rem}.fam-aba .fam-sites{margin:0 calc(-1*max(16px,4vw));padding:0 max(16px,4vw)}.fam-sites a[aria-current]{min-height:50px;padding:6px 18px;font-size:1rem}}'
        . '@media (max-width:480px){.fam a.fam-conta{min-height:44px;padding:9px 16px 9px 14px;font-size:.95rem}.fam-conta span{max-width:5.4em}}'
        . '@media (max-width:380px){.fam-casa svg{height:40px}.fam-conta span{max-width:4em}}@media (max-width:340px){.fam-casa svg{height:34px}}'
        . '@media (prefers-reduced-motion:reduce){.fam-sites a{transition:none}}'
        . '[data-app] .fam,html.tt-palco .fam{display:none}'
        . '@media print{.fam{display:none}}'
        . '</style><div class="fam' . (in_array($aqui, array_column($sites, 0), true) ? ' fam-aba' : '') . '"><div class="fam-in"><a class="fam-casa" href="https://tocatu.com/" aria-label="TOCATU.com" translate="no">'
        . '<svg xmlns="http://www.w3.org/2000/svg" viewBox="38 34 811 182" role="img" aria-label="TOCATU.com: EQUIPA, APRENDE, TOCA"><path d="M40 125 C40 172 64 214 112 214 C160 214 212 160 226 125 C212 90 160 36 112 36 C64 36 40 78 40 125 Z" fill="#14142B"/><rect x="73" y="105" width="14" height="40" rx="7" fill="#FF5A5F"/><rect x="97" y="85" width="14" height="80" rx="7" fill="#FF5A5F"/><rect x="121" y="69" width="14" height="112" rx="7" fill="#4DA3FF"/><rect x="145" y="89" width="14" height="72" rx="7" fill="#FF9F1C"/><rect x="169" y="103" width="14" height="44" rx="7" fill="#FF9F1C"/><path d="M310.27 63.34Q312.7 63.34 314.88 63.73Q317.06 64.11 318.53 66.16Q320 68.21 320 73.2Q320 78.06 318.53 80.18Q317.06 82.29 314.82 82.67Q312.58 83.06 310.14 83.06H292.48V141.68Q292.48 144.5 291.97 147.12Q291.46 149.74 289.09 151.41Q286.72 153.07 280.83 153.07Q275.2 153.07 272.77 151.34Q270.34 149.62 269.89 146.99Q269.44 144.37 269.44 141.55V83.06H251.65Q249.34 83.06 247.1 82.61Q244.86 82.16 243.39 80.11Q241.92 78.06 241.92 73.07Q241.92 68.21 243.39 66.16Q244.86 64.11 247.17 63.73Q249.47 63.34 251.78 63.34ZM359.68 154.48Q350.34 154.48 342.21 150.96Q334.08 147.44 327.94 141.17Q321.79 134.9 318.27 126.64Q314.75 118.38 314.75 109.04Q314.75 99.31 318.14 90.86Q321.54 82.42 327.55 76.02Q333.57 69.62 341.57 66.03Q349.57 62.45 358.66 62.45Q368 62.45 376.13 65.97Q384.26 69.49 390.4 75.76Q396.54 82.03 400 90.42Q403.46 98.8 403.46 108.53Q403.46 118 400.06 126.32Q396.67 134.64 390.59 140.98Q384.51 147.31 376.64 150.9Q368.77 154.48 359.68 154.48ZM359.04 131.06Q363.39 131.06 367.23 129.33Q371.07 127.6 373.95 124.59Q376.83 121.58 378.43 117.42Q380.03 113.26 380.03 108.53Q380.03 103.79 378.37 99.7Q376.7 95.6 373.82 92.46Q370.94 89.33 367.17 87.6Q363.39 85.87 359.17 85.87Q354.82 85.87 351.04 87.6Q347.26 89.33 344.38 92.46Q341.5 95.6 339.84 99.7Q338.18 103.79 338.18 108.53Q338.18 113.14 339.84 117.23Q341.5 121.33 344.38 124.46Q347.26 127.6 351.04 129.33Q354.82 131.06 359.04 131.06ZM452.1 154.35Q447.1 154.35 440.96 152.75Q434.82 151.15 428.61 147.7Q422.4 144.24 417.22 138.74Q412.03 133.23 408.9 125.55Q405.76 117.87 405.76 107.76Q405.76 98.03 408.9 90.61Q412.03 83.18 417.15 77.81Q422.27 72.43 428.48 69.1Q434.69 65.78 440.96 64.18Q447.23 62.58 452.48 62.58Q459.01 62.58 464 64.18Q468.99 65.78 472.13 67.5Q475.26 69.23 476.03 69.74Q478.59 71.41 480.83 73.39Q483.07 75.38 483.07 78.7Q483.07 80.37 482.37 82.16Q481.66 83.95 480.26 85.87Q477.7 89.46 475.46 91.12Q473.22 92.78 471.04 92.78Q469.38 92.78 467.84 92.02Q466.3 91.25 464.13 89.84Q463.23 89.2 461.82 88.37Q460.42 87.54 457.98 86.83Q455.55 86.13 451.58 86.13Q448.26 86.13 444.35 87.34Q440.45 88.56 436.99 91.18Q433.54 93.81 431.36 98.1Q429.18 102.38 429.18 108.4Q429.18 114.54 431.42 118.77Q433.66 122.99 437.12 125.62Q440.58 128.24 444.48 129.46Q448.38 130.67 451.58 130.67Q454.91 130.67 457.22 130.1Q459.52 129.52 461.38 128.5Q463.23 127.47 464.77 126.45Q466.18 125.42 467.84 124.66Q469.5 123.89 471.17 123.89Q473.34 123.89 475.52 125.68Q477.7 127.47 480.13 131.18Q481.54 133.36 482.24 135.22Q482.94 137.07 482.94 138.61Q482.94 141.81 480.7 143.73Q478.46 145.65 475.9 147.18Q475.01 147.7 472.06 149.49Q469.12 151.28 464.13 152.82Q459.14 154.35 452.1 154.35ZM569.22 136.82Q571.14 140.66 571.26 143.34Q571.39 146.03 569.6 148.08Q567.81 150.13 563.84 152.18Q557.7 155.12 554.37 154.03Q551.04 152.94 548.1 146.67L526.34 102.13L504.83 146.8Q501.76 152.82 498.43 153.9Q495.1 154.99 489.09 152.05Q485.12 150.13 483.26 148.08Q481.41 146.03 481.54 143.34Q481.66 140.66 483.58 136.82L515.71 70.26Q517.25 67.18 520.26 65.33Q523.26 63.47 526.46 63.47Q528.77 63.47 530.75 64.3Q532.74 65.14 534.4 66.67Q536.06 68.21 537.09 70.38ZM506.11 134.51 515.84 114.54H536.96L546.69 134.51ZM616.96 63.34Q619.39 63.34 621.57 63.73Q623.74 64.11 625.22 66.16Q626.69 68.21 626.69 73.2Q626.69 78.06 625.22 80.18Q623.74 82.29 621.5 82.67Q619.26 83.06 616.83 83.06H599.17V141.68Q599.17 144.5 598.66 147.12Q598.14 149.74 595.78 151.41Q593.41 153.07 587.52 153.07Q581.89 153.07 579.46 151.34Q577.02 149.62 576.58 146.99Q576.13 144.37 576.13 141.55V83.06H558.34Q556.03 83.06 553.79 82.61Q551.55 82.16 550.08 80.11Q548.61 78.06 548.61 73.07Q548.61 68.21 550.08 66.16Q551.55 64.11 553.86 63.73Q556.16 63.34 558.46 63.34ZM670.34 154.48Q660.61 154.48 653.25 150.58Q645.89 146.67 640.9 140.27Q635.9 133.87 633.41 126.19Q630.91 118.51 630.91 110.96V75.12Q630.91 72.18 631.42 69.49Q631.94 66.8 634.37 65.07Q636.8 63.34 642.69 63.34Q648.58 63.34 651.01 65.07Q653.44 66.8 653.95 69.49Q654.46 72.18 654.46 75.25V110.96Q654.46 115.18 655.87 119.79Q657.28 124.4 660.8 127.66Q664.32 130.93 670.72 130.93Q675.58 130.93 679.17 128.43Q682.75 125.94 684.74 121.39Q686.72 116.85 686.72 110.83V74.48Q686.72 71.66 687.3 69.17Q687.87 66.67 690.3 65.01Q692.74 63.34 698.5 63.34Q704.38 63.34 706.75 65.14Q709.12 66.93 709.63 69.62Q710.14 72.3 710.14 75.25V111.22Q710.14 118.9 707.58 126.51Q705.02 134.13 699.97 140.46Q694.91 146.8 687.49 150.64Q680.06 154.48 670.34 154.48Z" fill="#14142B"/><path d="M723.49 152.56Q720.1 152.56 718.72 151.22Q717.34 149.87 717.34 146.54Q717.34 144.18 717.95 142.83Q718.56 141.49 719.9 140.88Q721.25 140.27 723.55 140.27Q726.94 140.27 728.29 141.65Q729.63 143.02 729.63 146.48Q729.63 148.72 729.06 150.06Q728.48 151.41 727.14 151.98Q725.79 152.56 723.49 152.56ZM748.26 152.82Q745.63 152.82 742.72 151.76Q739.81 150.7 737.25 148.62Q734.69 146.54 733.09 143.41Q731.49 140.27 731.49 136.11Q731.49 132.02 733.09 128.91Q734.69 125.81 737.22 123.76Q739.74 121.71 742.66 120.66Q745.57 119.6 748.13 119.6Q750.56 119.6 752.35 120.11Q754.14 120.62 755.3 121.23Q756.45 121.84 756.96 122.16Q758.24 122.93 759.36 123.92Q760.48 124.91 760.48 126.58Q760.48 127.41 760.16 128.27Q759.84 129.14 759.14 130.22Q756.83 133.74 754.53 133.74Q753.5 133.74 752.74 133.39Q751.97 133.04 751.33 132.59Q750.69 132.14 749.95 131.79Q749.22 131.44 748.13 131.44Q746.85 131.44 745.76 132.08Q744.67 132.72 744.03 133.78Q743.39 134.83 743.39 136.18Q743.39 137.52 744.03 138.61Q744.67 139.7 745.73 140.34Q746.78 140.98 748 140.98Q748.9 140.98 749.5 140.78Q750.11 140.59 750.43 140.37Q750.75 140.14 750.82 140.14Q751.71 139.63 752.51 139.18Q753.31 138.74 754.14 138.74Q755.23 138.74 756.38 139.54Q757.54 140.34 758.94 142.13Q760.29 143.79 760.45 145.23Q760.61 146.67 759.71 147.92Q758.82 149.17 756.96 150.32Q756.77 150.45 755.65 151.06Q754.53 151.66 752.67 152.24Q750.82 152.82 748.26 152.82ZM780 153.07Q777.06 153.07 774.05 151.89Q771.04 150.7 768.51 148.5Q765.98 146.29 764.48 143.18Q762.98 140.08 762.98 136.24Q762.98 132.72 764.32 129.65Q765.66 126.58 768 124.24Q770.34 121.9 773.38 120.56Q776.42 119.22 779.87 119.22Q784.61 119.22 788.45 121.49Q792.29 123.76 794.59 127.6Q796.9 131.44 796.9 136.18Q796.9 140.21 795.36 143.34Q793.82 146.48 791.33 148.66Q788.83 150.83 785.86 151.95Q782.88 153.07 780 153.07ZM779.87 141.36Q780.83 141.36 782.08 140.88Q783.33 140.4 784.26 139.25Q785.18 138.1 785.18 136.11Q785.18 134.51 784.51 133.36Q783.84 132.21 782.62 131.57Q781.41 130.93 779.81 130.93Q778.4 130.93 777.25 131.6Q776.1 132.27 775.39 133.46Q774.69 134.64 774.69 136.18Q774.69 138.1 775.58 139.25Q776.48 140.4 777.7 140.88Q778.91 141.36 779.87 141.36ZM805.34 152.5Q802.46 152.5 801.25 151.63Q800.03 150.77 799.81 149.42Q799.58 148.08 799.58 146.67V125.74Q799.58 124.27 799.84 122.96Q800.1 121.65 801.31 120.82Q802.53 119.98 805.47 119.98Q808.35 119.98 809.66 121.1Q810.98 122.22 810.98 124.72L809.89 124.4Q809.89 124.4 810.37 123.73Q810.85 123.06 811.78 122.16Q812.7 121.26 814.05 120.59Q815.39 119.92 817.12 119.92Q819.1 119.92 820.77 120.43Q822.43 120.94 823.81 122Q825.18 123.06 826.21 124.59Q826.91 123.76 828.13 122.67Q829.34 121.58 831.04 120.75Q832.74 119.92 834.85 119.92Q838.62 119.92 841.28 121.84Q843.94 123.76 845.31 127.41Q846.69 131.06 846.69 136.24V146.67Q846.69 148.08 846.43 149.42Q846.18 150.77 844.96 151.63Q843.74 152.5 840.8 152.5Q837.92 152.5 836.7 151.6Q835.49 150.7 835.26 149.36Q835.04 148.02 835.04 146.61V136.18Q835.04 134.64 834.69 133.65Q834.34 132.66 833.66 132.14Q832.99 131.63 831.97 131.63Q830.88 131.63 830.21 132.08Q829.54 132.53 829.25 133.52Q828.96 134.51 828.96 136.24V146.67Q828.96 148.08 828.7 149.42Q828.45 150.77 827.23 151.63Q826.02 152.5 823.07 152.5Q820.19 152.5 818.98 151.6Q817.76 150.7 817.54 149.36Q817.31 148.02 817.31 146.61V136.18Q817.31 134.64 816.99 133.62Q816.67 132.59 816 132.11Q815.33 131.63 814.24 131.63Q812.96 131.63 812.32 132.27Q811.68 132.91 811.46 133.94Q811.23 134.96 811.23 136.18V146.74Q811.23 148.14 810.98 149.49Q810.72 150.83 809.5 151.66Q808.29 152.5 805.34 152.5Z" fill="#FF9F1C"/><path d="M254.51 199.1V182.3H265.31V185.18H257.68V189.19H264.64V192.07H257.68V196.22H265.46V199.1ZM282.02 199.44Q278.85 199.44 276.98 197.7Q275.1 195.96 275.1 192.72V188.69Q275.1 185.45 276.98 183.71Q278.85 181.97 282.02 181.97Q285.18 181.97 287.06 183.71Q288.93 185.45 288.93 188.69V192.72Q288.93 195.96 287.06 197.7Q285.18 199.44 282.02 199.44ZM282.02 196.61Q283.79 196.61 284.78 195.58Q285.76 194.54 285.76 192.82V188.59Q285.76 186.86 284.78 185.83Q283.79 184.8 282.02 184.8Q280.26 184.8 279.27 185.83Q278.27 186.86 278.27 188.59V192.82Q278.27 194.54 279.27 195.58Q280.26 196.61 282.02 196.61ZM283.12 203.42Q281.94 203.42 281.21 202.69Q280.48 201.96 280.48 200.74V199.1H283.55V200.26Q283.55 200.98 284.22 200.98H285.64V203.42ZM305.87 199.44Q303.81 199.44 302.33 198.68Q300.86 197.93 300.08 196.52Q299.3 195.12 299.3 193.2V182.3H302.46V193.3Q302.46 194.83 303.34 195.72Q304.22 196.61 305.87 196.61Q307.53 196.61 308.4 195.72Q309.28 194.83 309.28 193.3V182.3H312.45V193.2Q312.45 195.12 311.67 196.52Q310.89 197.93 309.41 198.68Q307.94 199.44 305.87 199.44ZM323.2 199.1V182.3H326.37V199.1ZM337.22 199.1V182.3H344.13Q345.71 182.3 346.92 182.94Q348.14 183.58 348.82 184.73Q349.5 185.88 349.5 187.46V187.8Q349.5 189.36 348.8 190.52Q348.09 191.69 346.88 192.32Q345.66 192.96 344.13 192.96H340.38V199.1ZM340.38 190.08H343.82Q344.94 190.08 345.64 189.46Q346.34 188.83 346.34 187.75V187.51Q346.34 186.43 345.64 185.81Q344.94 185.18 343.82 185.18H340.38ZM356.94 199.1 361.36 182.3H366.88L371.3 199.1H368.03L367.12 195.41H361.12L360.21 199.1ZM361.86 192.48H366.38L364.34 184.3H363.9Z" fill="#FF5A5F"/><path d="M395.54 194.52Q394.55 194.52 393.89 193.88Q393.23 193.25 393.23 192.24Q393.23 191.23 393.89 190.6Q394.55 189.96 395.54 189.96Q396.5 189.96 397.14 190.6Q397.79 191.23 397.79 192.24Q397.79 193.25 397.14 193.88Q396.5 194.52 395.54 194.52ZM593.01 194.52Q592.02 194.52 591.36 193.88Q590.7 193.25 590.7 192.24Q590.7 191.23 591.36 190.6Q592.02 189.96 593.01 189.96Q593.97 189.96 594.62 190.6Q595.26 191.23 595.26 192.24Q595.26 193.25 594.62 193.88Q593.97 194.52 593.01 194.52Z" fill="#8A8A98"/><path d="M419.73 199.1 424.14 182.3H429.66L434.08 199.1H430.82L429.9 195.41H423.9L422.99 199.1ZM424.65 192.48H429.16L427.12 184.3H426.69ZM443.78 199.1V182.3H450.69Q452.27 182.3 453.48 182.94Q454.7 183.58 455.38 184.73Q456.06 185.88 456.06 187.46V187.8Q456.06 189.36 455.36 190.52Q454.65 191.69 453.44 192.32Q452.22 192.96 450.69 192.96H446.94V199.1ZM446.94 190.08H450.38Q451.5 190.08 452.2 189.46Q452.9 188.83 452.9 187.75V187.51Q452.9 186.43 452.2 185.81Q451.5 185.18 450.38 185.18H446.94ZM465.95 199.1V182.3H473.25Q474.83 182.3 476.01 182.86Q477.18 183.41 477.83 184.42Q478.48 185.42 478.48 186.79V187.08Q478.48 188.59 477.76 189.53Q477.04 190.46 475.98 190.9V191.33Q476.94 191.38 477.47 191.99Q478 192.6 478 193.61V199.1H474.83V194.06Q474.83 193.49 474.53 193.13Q474.23 192.77 473.54 192.77H469.12V199.1ZM469.12 189.89H472.91Q474.04 189.89 474.68 189.28Q475.31 188.66 475.31 187.66V187.42Q475.31 186.41 474.69 185.8Q474.06 185.18 472.91 185.18H469.12ZM488.8 199.1V182.3H499.6V185.18H491.97V189.19H498.93V192.07H491.97V196.22H499.74V199.1ZM509.78 199.1V182.3H515.8L519.14 196.94H519.57V182.3H522.69V199.1H516.66L513.33 184.46H512.9V199.1ZM533.06 199.1V196.32H535.26V185.09H533.06V182.3H539.97Q543.35 182.3 545.12 184.02Q546.88 185.74 546.88 189.12V192.29Q546.88 195.67 545.12 197.39Q543.35 199.1 539.97 199.1ZM538.43 196.22H540.02Q541.94 196.22 542.82 195.22Q543.71 194.21 543.71 192.38V189.02Q543.71 187.18 542.82 186.18Q541.94 185.18 540.02 185.18H538.43ZM557.2 199.1V182.3H568V185.18H560.37V189.19H567.33V192.07H560.37V196.22H568.14V199.1Z" fill="#4DA3FF"/><path d="M621.81 199.1V185.18H616.91V182.3H629.87V185.18H624.98V199.1ZM645.57 199.44Q642.4 199.44 640.53 197.7Q638.66 195.96 638.66 192.72V188.69Q638.66 185.45 640.53 183.71Q642.4 181.97 645.57 181.97Q648.74 181.97 650.61 183.71Q652.48 185.45 652.48 188.69V192.72Q652.48 195.96 650.61 197.7Q648.74 199.44 645.57 199.44ZM645.57 196.61Q647.34 196.61 648.33 195.58Q649.31 194.54 649.31 192.82V188.59Q649.31 186.86 648.33 185.83Q647.34 184.8 645.57 184.8Q643.82 184.8 642.82 185.83Q641.82 186.86 641.82 188.59V192.82Q641.82 194.54 642.82 195.58Q643.82 196.61 645.57 196.61ZM669.33 199.44Q666.21 199.44 664.38 197.7Q662.56 195.96 662.56 192.72V188.69Q662.56 185.45 664.38 183.71Q666.21 181.97 669.33 181.97Q672.42 181.97 674.12 183.66Q675.81 185.35 675.81 188.3V188.45H672.69V188.21Q672.69 186.72 671.86 185.76Q671.03 184.8 669.33 184.8Q667.65 184.8 666.69 185.83Q665.73 186.86 665.73 188.64V192.77Q665.73 194.52 666.69 195.56Q667.65 196.61 669.33 196.61Q671.03 196.61 671.86 195.64Q672.69 194.66 672.69 193.2V192.77H675.81V193.1Q675.81 196.06 674.12 197.75Q672.42 199.44 669.33 199.44ZM684.74 199.1 689.15 182.3H694.67L699.09 199.1H695.82L694.91 195.41H688.91L688 199.1ZM689.66 192.48H694.17L692.13 184.3H691.7Z" fill="#FF9F1C"/></svg>'
        . '</a><nav class="fam-sites" aria-label="TOCATU.com">';
    foreach ($sites as [$k, $nome, $url, $cor])
        $h .= '<a' . ($k === 'tocatudo' ? ' class="fam-tt"' : ($k === 'news' ? ' class="fam-nw"' : '')) . ' href="' . $url . '" style="--c:' . $cor . '" translate="no"' . ($k === $aqui ? ' aria-current="true"' : '') . '>'
            . ($k === 'tocatudo' ? '<svg viewBox="0 0 30 32" aria-hidden="true"><rect x="0" y="10" width="7" height="16" rx="3.5" fill="#FF5A5F"/><rect x="11" y="3" width="7" height="26" rx="3.5" fill="#4DA3FF"/><rect x="22" y="8" width="7" height="20" rx="3.5" fill="#FF9F1C"/></svg><span><b>tocatudo</b><small>by TOCATU.com</small></span>' : $nome) . '</a>';
    $h .= '</nav><script>(function(){var n=document.querySelector(".fam-sites"),c=n&&n.querySelector("[aria-current]");if(c&&n.scrollWidth>n.clientWidth)n.scrollLeft=Math.max(0,c.offsetLeft+c.offsetWidth-n.offsetLeft-n.clientWidth+16)})();</script>';     // celular: a pílula do site atual fica à vista
    $ic = '<svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/></svg>';
    if ($conta !== null) {
        [$url, $nome, $ini] = $conta + ['', '', ''];
        return $h . '<a class="fam-conta" href="' . $x($url) . '"' . ($nome !== '' ? ' title="' . $x($tConta) . '" aria-label="' . $x($tConta . ': ' . $nome) . '"><b class="fam-av" aria-hidden="true">' . $x($ini) . '</b><span>' . $x($nome) : '>' . $ic . '<span>' . $x($tEntrar)) . '</span></a></div></div>';
    }
    return $h . '<a class="fam-conta" rel="nofollow" href="https://tocatu.com/sso/ir?modo=entrar&amp;lang=' . $lang . '" data-eu="https://tocatu.com/sso/eu?lang=' . $lang . '" data-titulo="' . $x($tConta) . '">' . $ic . '<span>' . $x($tEntrar) . '</span></a></div></div>'
        . '<script>(function(){var a=document.querySelector("a.fam-conta");if(!a||!window.fetch)return;a.href+="&volta="+encodeURIComponent(location.href);fetch(a.getAttribute("data-eu"),{credentials:"include"}).then(function(r){return r.json()}).then(function(j){if(!j||!j.entrou)return;a.href=j.conta;a.removeAttribute("rel");a.title=a.getAttribute("data-titulo");var s=a.querySelector("span");s.textContent=j.nome;var v=document.createElement("b");v.className="fam-av";v.setAttribute("aria-hidden","true");v.textContent=j.inicial;a.replaceChild(v,a.querySelector("svg"))}).catch(function(){})})();</script>';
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
