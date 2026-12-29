<?php
declare(strict_types=1);
// Ponte entre o afinador e os aplicativos Android e iOS.
//   app_config()            lê e confere app-config.php
//   app_modo()              a página está aberta dentro de um app?
//   assetlinks() e aasa()   arquivos que deixam os links do site abrirem o app (Android App Links e iOS Universal Links)
//   manifesto()             o manifest do site (base do app instalável e do app Android)
//   api()                   dados públicos em JSON para os apps (/api/v1)
// O contrato completo para quem for fazer o app está em TOCATU-afinador-app.md, no projeto.

const API_VERSAO = 1;
const APP_AGENTE = 'TOCATUApp';      // o app pode se identificar pelo User-Agent: "TOCATUApp/1.0 (ios)"
const CONTATO = 'mtocatu@gmail.com';
// páginas de texto: chave => endereço em cada idioma
const PAGINAS = [
    'privacidade' => ['pt' => 'privacidade', 'es' => 'privacidad', 'en' => 'privacy'],
    'ajuda' => ['pt' => 'ajuda', 'es' => 'ayuda', 'en' => 'help'],
];
// instrumentos que viram atalho no ícone do app (toque longo no Android)
const ATALHOS = ['violao', 'guitarra', 'baixo', 'cromatico'];

// ---------------------------------------------------------------- configuração
function app_config(): array {
    static $c = null;
    if ($c !== null) return $c;
    $arq = __DIR__ . '/app-config.php';
    $teste = getenv('AFINADOR_APP_CONFIG');
    if (PHP_SAPI === 'cli-server' && is_string($teste) && $teste !== '' && is_file($teste)) $arq = $teste;   // só no servidor de teste
    $b = is_file($arq) ? (require $arq) : [];
    if (!is_array($b)) $b = [];
    $a = is_array($b['android'] ?? null) ? $b['android'] : [];
    $i = is_array($b['ios'] ?? null) ? $b['ios'] : [];
    $txt = fn($v): string => is_scalar($v) ? trim((string)$v) : '';
    $ver = fn($v): ?string => preg_match('/^\d+(\.\d+){0,3}$/', $txt($v)) ? $txt($v) : null;

    $pacote = $txt($a['pacote'] ?? '');
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*(\.[A-Za-z][A-Za-z0-9_]*)+$/', $pacote)) $pacote = '';
    $sha = [];
    foreach ((array)($a['sha256'] ?? []) as $f) {
        $h = strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $txt($f)));
        if (strlen($h) === 64) $sha[] = implode(':', str_split($h, 2));
    }
    $team = strtoupper($txt($i['team_id'] ?? ''));
    if (!preg_match('/^[A-Z0-9]{10}$/', $team)) $team = '';
    $bundle = $txt($i['bundle_id'] ?? '');
    if (!preg_match('/^[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)+$/', $bundle)) $bundle = '';
    $loja = $txt($i['app_store_id'] ?? '');
    if (!preg_match('/^\d{6,12}$/', $loja)) $loja = '';

    return $c = [
        'android' => [
            'pacote' => $pacote, 'sha256' => array_values(array_unique($sha)),
            'publicado' => $pacote !== '' && !empty($a['publicado']),
            'loja' => $pacote !== '' ? 'https://play.google.com/store/apps/details?id=' . $pacote : '',
            'versao_minima' => $ver($a['versao_minima'] ?? ''),
        ],
        'ios' => [
            'team_id' => $team, 'bundle_id' => $bundle, 'app_store_id' => $loja,
            'publicado' => $loja !== '' && !empty($i['publicado']),
            'loja' => $loja !== '' ? 'https://apps.apple.com/app/id' . $loja : '',
            'versao_minima' => $ver($i['versao_minima'] ?? ''),
        ],
        'mostrar_no_site' => ($b['mostrar_no_site'] ?? true) !== false,
        'preferir_app' => !empty($b['preferir_app']),
        'aulas_no_app' => ($b['aulas_no_app'] ?? true) !== false,
    ];
}

/** Lojas que aparecem no site: ['play' => [...], 'ios' => [...]] (vazio enquanto nada foi publicado). */
function lojas_no_site(): array {
    $c = app_config();
    if (!$c['mostrar_no_site']) return [];
    $l = [];
    if ($c['android']['publicado']) $l['play'] = ['nome' => 'Google Play', 'url' => $c['android']['loja'], 'id' => $c['android']['pacote']];
    if ($c['ios']['publicado']) $l['ios'] = ['nome' => 'App Store', 'url' => $c['ios']['loja'], 'id' => $c['ios']['app_store_id']];
    return $l;
}

// ---------------------------------------------------------------- modo app
/**
 * A página está aberta dentro de um app? Devolve 'android', 'ios', 'app' ou ''.
 * O app avisa de um destes jeitos: ?app=android, ?app=ios ou ?app=1 no endereço (fica valendo até fechar),
 * "TOCATUApp/1.0 (ios)" no User-Agent, ou o pacote do app Android em X-Requested-With. ?app=0 volta ao site normal.
 */
function app_modo(): string {
    $ok = ['android' => 'android', 'ios' => 'ios', '1' => 'app', 'app' => 'app'];
    $ops = ['path' => '/', 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'];
    if (isset($_GET['app']) && is_string($_GET['app'])) {
        $v = strtolower($_GET['app']);
        if (isset($ok[$v])) { setcookie('tc_app', $ok[$v], $ops); return $ok[$v]; }
        setcookie('tc_app', '', $ops + ['expires' => 1]);
        return '';
    }
    if (preg_match('~' . APP_AGENTE . '/[\d.]+(?: \((android|ios)\))?~i', $_SERVER['HTTP_USER_AGENT'] ?? '', $m)) return strtolower($m[1] ?? '') ?: 'app';
    $pacote = app_config()['android']['pacote'];      // o WebView do Android manda o pacote do app em X-Requested-With
    if ($pacote !== '' && ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === $pacote) return 'android';
    $c = $_COOKIE['tc_app'] ?? '';
    return in_array($c, ['android', 'ios', 'app'], true) ? $c : '';
}

/** Os convites para as aulas aparecem? (dentro dos apps, depende de 'aulas_no_app') */
function mostra_aulas(): bool {
    global $APP;
    return $APP === '' || app_config()['aulas_no_app'];
}

/** Parâmetros do endereço que acompanham os redirecionamentos (/ -> /pt, por exemplo). */
function consulta_que_fica(): string {
    $q = [];
    foreach (['app', 'af', 'a4', 'nomes'] as $k) if (isset($_GET[$k]) && is_string($_GET[$k]) && preg_match('/^[A-Za-z0-9-]{1,24}$/', $_GET[$k])) $q[$k] = $_GET[$k];
    return $q ? '?' . http_build_query($q) : '';
}

/** ?lang=pt|pt-BR|pt-PT|es|en (sem lang: pt-BR). Acerta $LANG e $LOC; devolve false se o valor não existe. */
function lingua_do_pedido(): bool {
    global $LANG, $LOC, $FORMAS;
    $mapa = ['pt' => ['pt', 'pt-BR'], 'pt-br' => ['pt', 'pt-BR'], 'pt-pt' => ['pt', 'pt-PT'], 'es' => ['es', 'es'], 'en' => ['en', 'en']];
    $l = $_GET['lang'] ?? 'pt';
    if (!is_string($l) || !isset($mapa[strtolower($l)])) return false;
    [$LANG, $LOC] = $mapa[strtolower($l)];
    $FORMAS = [];
    return true;
}

// ---------------------------------------------------------------- links que abrem o app
/**
 * Regras de endereço, no formato que a Apple e o Google usam (a primeira que casar vale).
 * Ficam no navegador: API, arquivos, páginas de texto e qualquer link com ?web=1. O resto abre o app.
 */
function regras_de_link(): array {
    $fora = ['/api/*', '/assets/*', '/sitemap.xml', '/robots.txt', '/sw.js', '/site.webmanifest'];
    foreach (PAGINAS as $slugs) foreach ($slugs as $l => $s) $fora[] = '/' . $l . '/' . $s;
    $r = [];
    foreach ($fora as $p) $r[] = ['/' => $p, 'exclude' => true];
    $r[] = ['/' => '/*', '?' => ['web' => '1'], 'exclude' => true];
    $r[] = ['/' => '/'];
    foreach (LINGUAS as $l) { $r[] = ['/' => '/' . $l]; $r[] = ['/' => '/' . $l . '/*']; }
    return $r;
}

function envia_associacao(?array $dados): void {
    header('X-Robots-Tag: noindex');
    header('Content-Type: application/json');
    if ($dados === null) {          // app ainda não configurado: o arquivo não existe
        http_response_code(404);
        header('Cache-Control: no-store');
        echo '{"erro":"nao_configurado"}';
        return;
    }
    header('Cache-Control: public, max-age=3600');
    echo json_encode($dados, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

/** /.well-known/assetlinks.json (Android App Links e app em Trusted Web Activity) */
function assetlinks(): void {
    $a = app_config()['android'];
    if ($a['pacote'] === '' || !$a['sha256']) { envia_associacao(null); return; }
    $rel = 'delegate_permission/common.handle_all_urls';
    envia_associacao([[
        'relation' => [$rel],
        'target' => ['namespace' => 'android_app', 'package_name' => $a['pacote'], 'sha256_cert_fingerprints' => $a['sha256']],
        'relation_extensions' => [$rel => ['dynamic_app_link_components' => regras_de_link()]],     // Android 15 em diante
    ]]);
}

/** /.well-known/apple-app-site-association (iOS Universal Links) */
function aasa(): void {
    $i = app_config()['ios'];
    if ($i['team_id'] === '' || $i['bundle_id'] === '') { envia_associacao(null); return; }
    envia_associacao(['applinks' => ['details' => [['appIDs' => [$i['team_id'] . '.' . $i['bundle_id']], 'components' => regras_de_link()]]]]);
}

// ---------------------------------------------------------------- manifest
/** /site.webmanifest?lang=... : nome, ícones, atalhos e telas do app instalável. */
function manifesto(): void {
    global $INST, $LANG, $LOC, $FORMAS;
    if (!lingua_do_pedido()) { $_GET['lang'] = 'pt'; lingua_do_pedido(); }
    $v = '?v=' . VERSAO;
    $icone = fn(string $arq, int $tam, string $uso): array => ['src' => $arq . $v, 'sizes' => $tam . 'x' . $tam, 'type' => 'image/png', 'purpose' => $uso];
    $atalhos = [];
    foreach (ATALHOS as $k) {
        $FORMAS = formas($INST[$k]);
        $atalhos[] = ['name' => $k === 'cromatico' ? t('h1_crom') : t('h1_inst'), 'short_name' => mai($FORMAS['inst']), 'url' => url_inst($k),
            'icons' => [['src' => '/assets/atalhos/' . $k . '.png' . $v, 'sizes' => '192x192', 'type' => 'image/png']]];
    }
    $FORMAS = [];
    $tela = fn(string $nome, string $tam, string $forma, string $rotulo): array => ['src' => '/assets/telas/' . $LANG . '-' . $nome . '.png' . $v, 'sizes' => $tam, 'type' => 'image/png', 'form_factor' => $forma, 'label' => $rotulo];
    $m = [
        'id' => '/',
        'name' => t('app_nome'),
        'short_name' => t('app_curto'),
        'description' => t('desc_home'),
        'lang' => $LOC,
        'dir' => 'ltr',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'background_color' => '#14142B',
        'theme_color' => '#2B2B33',
        'categories' => ['music', 'utilities'],
        'icons' => [
            $icone('/icon-192.png', 192, 'any'), $icone('/icon-512.png', 512, 'any'),
            $icone('/icon-mask-192.png', 192, 'maskable'), $icone('/icon-mask-512.png', 512, 'maskable'),
            $icone('/icon-mono-512.png', 512, 'monochrome'),
        ],
        'shortcuts' => $atalhos,
        'screenshots' => [
            $tela('1', '1080x1920', 'narrow', t('tela_1')), $tela('2', '1080x1920', 'narrow', t('tela_2')),
            $tela('largo', '1600x900', 'wide', t('tela_1')),      // no máximo 1600 px de largura: a rede da Hostinger reduz o que passar disso
        ],
    ];
    $c = app_config();
    $rel = [];
    if ($c['android']['pacote'] !== '') $rel[] = ['platform' => 'play', 'url' => $c['android']['loja'], 'id' => $c['android']['pacote']];
    if ($c['ios']['publicado']) $rel[] = ['platform' => 'itunes', 'url' => $c['ios']['loja']];
    if ($rel) {
        $m['related_applications'] = $rel;
        $m['prefer_related_applications'] = $c['preferir_app'] && $c['android']['publicado'];
    }
    header('Content-Type: application/manifest+json; charset=utf-8');
    header('Cache-Control: no-cache');
    header('X-Robots-Tag: noindex');
    echo json_encode($m, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

// ---------------------------------------------------------------- API pública
function api(array $partes): void {
    global $INST;
    header('Access-Control-Allow-Origin: *');
    header('X-Robots-Tag: noindex');
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($metodo === 'OPTIONS') {
        header('Access-Control-Allow-Methods: GET, HEAD, OPTIONS');
        header('Access-Control-Allow-Headers: Accept, Accept-Language, If-None-Match');
        header('Access-Control-Max-Age: 86400');
        http_response_code(204);
        return;
    }
    if ($metodo !== 'GET' && $metodo !== 'HEAD') { header('Allow: GET, HEAD, OPTIONS'); api_erro(405, 'metodo_nao_aceito', 'Use GET.'); return; }
    $raiz = '/api/v' . API_VERSAO;
    if (($partes[1] ?? '') !== 'v' . API_VERSAO || count($partes) > 4) { api_erro(404, 'nao_encontrado', 'Endereço não encontrado. Comece por ' . $raiz . '.'); return; }
    if (!lingua_do_pedido()) { api_erro(400, 'lang_invalido', 'Valores aceitos em lang: pt, pt-BR, pt-PT, es, en.'); return; }
    $rec = $partes[2] ?? '';
    $item = $partes[3] ?? null;
    if ($rec === '' && $item === null) { api_envia(api_indice()); return; }
    if ($rec === 'instrumentos' && $item === null) {
        api_envia(['lang' => $GLOBALS['LOC'], 'referencia' => ['padrao' => 440, 'minimo' => 415, 'maximo' => 466], 'instrumentos' => array_map(fn($k) => api_instrumento($k, false), ORDEM)]);
        return;
    }
    if ($rec === 'instrumentos' && isset($INST[$item])) { api_envia(['lang' => $GLOBALS['LOC']] + api_instrumento($item, true)); return; }
    if ($rec === 'textos' && $item === null) { api_envia(api_textos()); return; }
    if ($rec === 'app' && $item === null) { api_envia(api_app()); return; }
    api_erro(404, 'nao_encontrado', 'Endereço não encontrado. Comece por ' . $raiz . '.');
}

function api_envia(array $dados): void {
    $j = json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $etag = '"' . substr(sha1($j), 0, 20) . '"';
    header('Cache-Control: public, max-age=900');
    header('ETag: ' . $etag);
    $veio = str_replace('-gzip"', '"', preg_replace('~^W/~', '', trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')));
    if ($veio === $etag) { http_response_code(304); return; }
    header('Content-Type: application/json; charset=utf-8');
    echo $j;
}

function api_erro(int $estado, string $codigo, string $mensagem): void {
    http_response_code($estado);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode(['erro' => ['codigo' => $codigo, 'mensagem' => $mensagem]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function api_indice(): array {
    $b = base() . '/api/v' . API_VERSAO;
    return [
        'api' => 'tocatu-afinador', 'versao_api' => API_VERSAO, 'versao_site' => VERSAO,
        'linguas' => ['pt-BR', 'pt-PT', 'es', 'en'],
        'parametros' => ['lang' => 'pt (igual a pt-BR), pt-BR, pt-PT, es ou en'],
        'recursos' => ['instrumentos' => $b . '/instrumentos', 'instrumento' => $b . '/instrumentos/{chave}', 'textos' => $b . '/textos', 'app' => $b . '/app'],
    ];
}

function api_nota(array $n): array {
    return ['nota' => $n['l'] . $n['a'] . $n['o'], 'letra' => $n['l'], 'acidente' => $n['a'], 'oitava' => $n['o'], 'solfejo' => solfejo($n), 'midi' => $n['m'], 'hz' => round(440 * 2 ** (($n['m'] - 69) / 12), 2)];
}

/** Um instrumento com as afinações; com $completo, também os textos de ajuda da página. */
function api_instrumento(string $k, bool $completo): array {
    global $INST, $TXT, $LANG, $FORMAS, $CHAVE;
    $i = $INST[$k];
    $FORMAS = formas($i);
    $CHAVE = $k;
    $crom = $i['cordas'] === 'nenhuma';
    $afs = [];
    foreach ($i['afinacoes'] as $n => $a) {
        $cs = cordas($a['notas']);
        $lista = [];
        foreach ($cs as $j => $c) $lista[] = ['numero' => count($cs) - $j] + api_nota($c) + ['par' => $c['p'] ? api_nota($c['p']) : null];
        $afs[] = ['id' => $a['id'], 'nome' => $a['nome'][$LANG], 'padrao' => $n === 0, 'cordas' => $lista];
    }
    $r = [
        'chave' => $k, 'nome' => mai($FORMAS['inst']), 'titulo' => $crom ? t('h1_crom') : t('h1_inst'),
        'tipo' => $i['cordas'], 'icone' => $i['icone'], 'url' => base() . url_inst($k), 'afinacoes' => $afs,
    ];
    if ($completo) {
        $r['resumo'] = intro($k);
        $r['como_afinar'] = array_map(fn($p) => ['titulo' => fmt($p[0]), 'texto' => fmt($p[1])], $TXT[$LANG][$crom ? 'passos_crom' : 'passos']);
        $r['dicas'] = dicas($k);
        $r['perguntas'] = array_map(fn($p) => ['pergunta' => $p[0], 'resposta' => $p[1]], perguntas());
    }
    $FORMAS = [];
    return $r;
}

/** Textos da tela do afinador (os que não dependem do instrumento). */
function api_textos(): array {
    global $TXT, $LANG, $LOC;
    $fora = ['titulo_home', 'desc_home', 'titulo_inst', 'titulo_crom', 'titulo_404', 'h1_404', 'p_404', 'pular', 'pular_texto', 'sem_js'];
    $t = [];
    foreach ($TXT[$LANG] as $k => $s) {
        if (!is_string($s) || in_array($k, $fora, true) || preg_match('/\{(inst|Inst|o_inst|do_inst|no_inst|um_inst|seu_inst)\}/', $s)) continue;
        $t[$k] = fmt($s);
    }
    return ['lang' => $LOC, 'solfejo' => SOLFEJO[$LANG], 'decimal' => $LANG === 'en' ? '.' : ',', 'textos' => $t];
}

/** O que o app precisa saber sobre o site e as lojas. */
function api_app(): array {
    $c = app_config();
    $b = base();
    $links = [];
    foreach (LINGUAS as $l) {
        $links[$l] = ['afinador' => $b . '/' . $l, 'ajuda' => $b . '/' . $l . '/' . PAGINAS['ajuda'][$l], 'privacidade' => $b . '/' . $l . '/' . PAGINAS['privacidade'][$l], 'aulas' => APRENDE . '/' . $l];
    }
    return [
        'versao_api' => API_VERSAO, 'versao_site' => VERSAO, 'site' => $b,
        'android' => [
            'pacote' => $c['android']['pacote'] ?: null, 'links_configurados' => $c['android']['pacote'] !== '' && (bool)$c['android']['sha256'],
            'publicado' => $c['android']['publicado'], 'loja' => $c['android']['publicado'] ? $c['android']['loja'] : null, 'versao_minima' => $c['android']['versao_minima'],
        ],
        'ios' => [
            'bundle_id' => $c['ios']['bundle_id'] ?: null, 'links_configurados' => $c['ios']['team_id'] !== '' && $c['ios']['bundle_id'] !== '',
            'publicado' => $c['ios']['publicado'], 'loja' => $c['ios']['publicado'] ? $c['ios']['loja'] : null, 'versao_minima' => $c['ios']['versao_minima'],
        ],
        'aulas_no_app' => $c['aulas_no_app'],
        'modo_app' => ['parametro' => 'app', 'valores' => ['android', 'ios', '1'], 'sair' => '0', 'agente' => APP_AGENTE . '/<versão> (android|ios)'],
        'enderecos' => [
            'afinador' => '/{lang}/{slug}',
            'parametros' => ['af' => 'id da afinação', 'a4' => 'referência do Lá, de 415 a 466', 'nomes' => 'abc ou do', 'web' => '1 mantém o link no navegador'],
        ],
        'links' => $links,
    ];
}
