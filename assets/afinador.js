/* TOCATU Afinador: a tela. O som é analisado aqui mesmo, no aparelho de quem usa (nucleo.js); nada sai para a internet.
   Este arquivo também roda nas páginas de ajuda e privacidade, onde só cuida do idioma, dos links e do botão de compartilhar. */
(function () {
  'use strict';
  var AF = window.AF, N = window.TocatuNucleo;
  if (!AF) return;
  function $(id) { return document.getElementById(id); }
  var T = AF.t || {};

  // ---------- ponte com o app ----------
  // Cada acontecimento do afinador vira um evento na página ("tocatu:afinador") e, dentro de um app, um recado para o lado nativo.
  // Quem escuta:  window.addEventListener('tocatu:afinador', function (e) { e.detail.tipo ... })
  // Quem manda:   window.TocatuAfinador.fazer('mic', true)   (lista completa no fim do arquivo)
  var leituras = false;      // recados de leitura (nota e cents a cada instante) só vão ao app se ele pedir: fazer('leituras', true)
  function paraNativo(msg) {
    var s;
    try { if (window.webkit && window.webkit.messageHandlers && window.webkit.messageHandlers.tocatu) { window.webkit.messageHandlers.tocatu.postMessage(msg); return true; } } catch (e) {}      // iOS (WKWebView)
    try {
      s = JSON.stringify(msg);
      if (window.TocatuNativo && window.TocatuNativo.postMessage) { window.TocatuNativo.postMessage(s); return true; }                // Android (WebView)
      if (window.ReactNativeWebView && window.ReactNativeWebView.postMessage) { window.ReactNativeWebView.postMessage(s); return true; }
    } catch (e) {}
    return false;
  }
  /** Avisa a página e o app. Devolve true se um app recebeu o recado. */
  function emite(tipo, dados) {
    var d = { tipo: tipo }, k;
    if (dados) for (k in dados) if (k !== 'tipo') d[k] = dados[k];
    try { window.dispatchEvent(new CustomEvent('tocatu:afinador', { detail: d })); } catch (e) {}
    return (tipo !== 'leitura' || leituras) ? paraNativo(d) : false;
  }

  // ---------- o site em volta do afinador: idioma, links, compartilhar, lojas ----------
  var urlParaCompartilhar = function () { return location.origin + location.pathname; };
  var appInstalado = false;
  function guardaCookie(nome, valor) { document.cookie = nome + '=' + valor + ';path=/;max-age=31536000;SameSite=Lax'; }
  /** Dentro do app, os endereços do próprio site levam junto o aviso ?app= (vale mesmo se o app não guardar cookies). */
  var avisoApp = AF.app ? 'app=' + (AF.app === 'app' ? '1' : AF.app) : '';
  function comApp(a) {
    if (avisoApp && a.host === location.host && !/[?&]app=/.test(a.search)) a.search = (a.search ? a.search + '&' : '?') + avisoApp;
  }
  document.addEventListener('click', function (e) {
    var t = e.target, a, d;
    if (!t.closest) return;
    a = t.closest('#idioma a');
    if (a) {      // guarda a escolha de idioma (e de português do Brasil ou de Portugal) para as próximas visitas
      guardaCookie('tc_lang', a.getAttribute('data-lang'));
      if (a.getAttribute('data-var')) guardaCookie('tc_var', a.getAttribute('data-var'));
      comApp(a);
      return;
    }
    d = $('idioma'); if (d && d.open && !t.closest('#idioma')) d.open = false;
    a = t.closest('a[href]');
    if (!a) return;
    if (appInstalado && a.getAttribute('data-loja') === 'play') {      // Android com o app instalado: o botão abre o app em vez da loja
      e.preventDefault();
      location.href = 'intent://' + urlParaCompartilhar().replace(/^https?:\/\//, '') + '#Intent;scheme=https;package=' + a.getAttribute('data-id') + ';S.browser_fallback_url=' + encodeURIComponent(a.href) + ';end';
      return;
    }
    if (!AF.app) return;
    if (/^(mailto|tel):$/.test(a.protocol) || (/^https?:$/.test(a.protocol) && a.host !== location.host)) {      // dentro do app, quem abre link de fora é o aplicativo
      if (emite('link', { url: a.href })) e.preventDefault();
    } else comApp(a);
  });
  var comp = $('compartilhar');
  if (comp) comp.addEventListener('click', function () {
    var dados = { title: document.title, url: urlParaCompartilhar() };
    if (navigator.share) { navigator.share(dados).catch(function () {}); return; }
    if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(dados.url).then(function () {
      var a = document.createElement('div'); a.className = 'aviso-topo'; a.setAttribute('role', 'status'); a.textContent = T.copiado; document.body.appendChild(a); setTimeout(function () { a.remove(); }, 1800);
    }).catch(function () {});
  });
  /** Botões das lojas (só existem com app publicado): no celular fica a loja do aparelho; com o app instalado, o botão abre o app. */
  function lojas() {
    var bloco = $('app-lojas'); if (!bloco) return;
    var ua = navigator.userAgent || '', android = /Android/i.test(ua), ios = /iPhone|iPad|iPod/i.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    var play = bloco.querySelector('[data-loja="play"]'), apple = bloco.querySelector('[data-loja="ios"]'), caixa = bloco.closest('.cartao');
    if (play) play.hidden = ios;
    if (apple) apple.hidden = android;
    if (caixa) caixa.hidden = (ios && !apple) || (android && !play);
    if (appInstalado && play) play.querySelector('span').textContent = T.app_abrir;
  }
  lojas();
  if ($('app-lojas') && navigator.getInstalledRelatedApps) navigator.getInstalledRelatedApps().then(function (apps) {
    appInstalado = (apps || []).some(function (a) { return a.platform === 'play'; });
    if (appInstalado) lojas();
  }).catch(function () {});
  // quem instala o afinador na tela inicial continua no idioma em que estava
  window.addEventListener('appinstalled', function () { guardaCookie('tc_lang', AF.lang); if (AF.lang === 'pt') guardaCookie('tc_var', AF.loc === 'pt-PT' ? 'PT' : 'BR'); });
  // Sem internet: o sw.js guarda as páginas e os arquivos. Na primeira visita (e quando chega uma versão nova do sw.js) ele ainda
  // não estava no comando quando a página carregou, então a página manda a lista do que acabou de usar, para ficar tudo guardado desde já.
  if ('serviceWorker' in navigator && window.isSecureContext) window.addEventListener('load', function () {
    var sw = navigator.serviceWorker;
    function manda(alvo) {
      var lista = [location.pathname], o = location.origin;
      try { performance.getEntriesByType('resource').forEach(function (r) { if (r.name.indexOf(o + '/') === 0 && /\.(css|js|woff2|svg|png|ico)(\?|$)/.test(r.name)) lista.push(r.name.slice(o.length)); }); } catch (e) {}
      if (alvo) alvo.postMessage({ guardar: lista });
    }
    sw.register('/sw.js').catch(function () {});
    sw.ready.then(function (reg) { manda(reg.active); }).catch(function () {});
    sw.addEventListener('controllerchange', function () { manda(sw.controller); });
  });

  // ---------- daqui para baixo, só nas páginas com o afinador ----------
  var af = $('afinador');
  if (!AF.insts || !N || !af) return;
  var el = {
    nota: $('af-nota'), sub: $('af-sub'), palheta: $('af-palheta'), barras: $('af-barras'), cents: $('af-cents'), fala: $('af-fala'),
    cordas: $('af-cordas'), mic: $('af-mic'), ouvir: $('af-ouvir'), aviso: $('af-aviso'), sel: $('af-afinacao'), auto: $('af-auto'), hz: $('af-ref-hz'),
    festa: $('af-festa'), confete: $('af-confete')
  };
  var barras = Array.prototype.slice.call(el.barras.children);
  var CROMA = [['C', ''], ['C', '♯'], ['D', ''], ['D', '♯'], ['E', ''], ['F', ''], ['F', '♯'], ['G', ''], ['G', '♯'], ['A', ''], ['A', '♯'], ['B', '']];
  var LETRAS = 'CDEFGAB';
  var reduz = !!(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches);
  function limita(v, a, b) { return v < a ? a : v > b ? b : v; }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }

  // ---------- preferências guardadas no aparelho ----------
  var prefs = {};
  try { prefs = JSON.parse(localStorage.getItem('tocatu_afinador') || '{}') || {}; } catch (e) { prefs = {}; }
  if (!prefs.af || typeof prefs.af !== 'object') prefs.af = {};
  function guarda() { try { localStorage.setItem('tocatu_afinador', JSON.stringify(prefs)); } catch (e) {} }

  // ---------- estado ----------
  // O endereço pode trazer a afinação, a referência e os nomes das notas (?af=drop-d&a4=442&nomes=do): é assim que um link
  // compartilhado, ou o app, abre o afinador já no ponto certo. O que vem pelo endereço vale para a visita e não troca o que estava guardado.
  var Q = null; try { Q = new URLSearchParams(location.search); } catch (e) {}
  function q(k) { return Q ? Q.get(k) : null; }
  var S = {
    inst: AF.inst, home: AF.home, af: 0, auto: true, sel: -1, foco: 0, croma: 69,
    a4: +q('a4') >= 415 && +q('a4') <= 466 ? Math.round(+q('a4')) : prefs.a4 >= 415 && prefs.a4 <= 466 ? Math.round(prefs.a4) : 440,
    nomes: q('nomes') === 'do' || q('nomes') === 'abc' ? q('nomes') : prefs.nomes === 'do' ? 'do' : 'abc', mic: 'off'
  };
  var tracker = null, festaVista = false;
  function inst() { return AF.insts[S.inst]; }
  function crom() { return inst().tipo === 'nenhuma'; }
  function cordas() { return crom() ? [] : inst().af[S.af].cordas; }
  function afPorId(k, id) { var lista = AF.insts[k].af, i; for (i = 0; i < lista.length; i++) if (lista[i].id === id) return i; return -1; }
  function afSalva(k) { return Math.max(0, afPorId(k, prefs.af[k])); }
  /** Endereço da página com a afinação e a referência em uso (para compartilhar e para abrir no app). */
  function urlAtual() {
    var p = [];
    if (!crom() && S.af > 0) p.push('af=' + encodeURIComponent(inst().af[S.af].id));
    if (S.a4 !== 440) p.push('a4=' + S.a4);
    return location.origin + (S.home ? AF.homeUrl : inst().url) + (p.length ? '?' + p.join('&') : '');
  }
  urlParaCompartilhar = urlAtual;
  function sus(a) { return a === '♯' ? '#' : a === '♭' ? 'b' : ''; }
  /** Retrato do afinador neste instante: vai no recado "pronto" e é o que TocatuAfinador.ler() e fazer() devolvem. */
  function retrato() {
    var cs = cordas();
    return {
      versao: AF.versao, api: AF.api, lang: AF.lang, loc: AF.loc, app: AF.app || '', inst: S.inst, afinacao: crom() ? null : inst().af[S.af].id,
      a4: S.a4, nomes: S.nomes, auto: S.auto, corda: S.auto || crom() ? null : cs.length - S.sel, mic: S.mic, tocando: !!tom.laco, url: urlAtual(),
      cordas: cs.map(function (c, i) { return { numero: cs.length - i, nota: c.l + sus(c.a) + c.o, midi: c.m, hz: +N.midiToFreq(c.m, S.a4).toFixed(2), afinada: !!(tracker && tracker.afinadas[i]) }; })
    };
  }

  // ---------- nomes ----------
  function sol(l) { return AF.sol[LETRAS.indexOf(l)]; }
  function nome(l, a) { return (S.nomes === 'do' ? sol(l) : l) + (a || ''); }
  function outro(l, a) { return (S.nomes === 'do' ? l : sol(l)) + (a || ''); }
  function rotulo(i) { var n = cordas().length - i; return (inst().tipo === 'par' ? T.par_n : T.corda_n).replace('{n}', n); }
  function fmtHz(f) { return f.toFixed(f < 100 ? 2 : 1).replace('.', AF.decimal); }
  function notaDoMidi(m) { var pc = ((m % 12) + 12) % 12; return { l: CROMA[pc][0], a: CROMA[pc][1], o: Math.floor(m / 12) - 1, m: m }; }

  // ---------- montagem ----------
  function montaTracker() {
    tracker = new N.Tracker({ a4: S.a4, cordas: cordas().map(function (c) { return { m: c.m, o: c.p }; }) });
    tracker.sel = S.auto ? -1 : S.sel;
    festaVista = false;
    configura();
  }

  function desenhaSelect() {
    var h = '', lista = inst().af, i;
    for (i = 0; i < lista.length; i++) h += '<option value="' + i + '">' + esc(lista[i].nome + ' · ' + lista[i].cordas.map(function (c) { return c.l + c.a; }).join(' ')) + '</option>';
    el.sel.innerHTML = h;
    el.sel.value = String(S.af);
  }

  function desenhaCordas() {
    var h = '', cs = cordas(), i, c, n, g;
    if (crom()) {
      for (i = 60; i < 72; i++) {
        c = notaDoMidi(i);
        h += '<button type="button" class="corda' + (S.nomes === 'do' ? ' do' : '') + '" data-m="' + i + '" aria-pressed="false" aria-label="' + esc(c.l + c.a + ' (' + sol(c.l) + c.a + ')') + '">' +
          '<span class="corda-bola"><b>' + esc(nome(c.l, '')) + '</b>' + (c.a ? '<sup>' + c.a + '</sup>' : '') + '</span></button>';
      }
    } else {
      for (i = 0; i < cs.length; i++) {
        c = cs[i]; n = cs.length - i; g = limita((78 - c.m) / 7, 0.4, 6.5).toFixed(1);
        h += '<button type="button" class="corda' + (S.nomes === 'do' ? ' do' : '') + '" data-i="' + i + '" aria-pressed="false" aria-label="' + esc(rotulo(i) + ': ' + c.l + c.a + c.o + ' (' + sol(c.l) + c.a + ')') + '">' +
          '<span class="corda-fio" style="--g:' + g + '"></span><span class="corda-bola"><b>' + esc(nome(c.l, '')) + '</b>' + (c.a ? '<sup>' + c.a + '</sup>' : '') + '</span><span class="corda-num">' + n + '</span></button>';
      }
    }
    el.cordas.innerHTML = h;
    botoes = Array.prototype.slice.call(el.cordas.children);
    cacheCordas = '';
  }
  var botoes = [], cacheCordas = '';

  /** Tabela de notas e frequências (fica no conteúdo da página). */
  function desenhaFreq() {
    var tb = document.querySelector('#freq tbody'), p = $('freq-p'), h = '', cs = cordas(), i, c;
    if (!tb) return;
    if (crom()) {
      for (i = 60; i < 72; i++) { c = notaDoMidi(i); h += '<tr><th scope="row"><b class="notas">' + c.l + c.a + c.o + '</b> ' + sol(c.l) + c.a + '</th><td>' + N.midiToFreq(i, S.a4).toFixed(2).replace('.', AF.decimal) + ' Hz</td></tr>'; }
    } else {
      for (i = 0; i < cs.length; i++) {
        c = cs[i];
        h += '<tr><th scope="row">' + esc(rotulo(i)) + '</th><td><b class="notas">' + c.l + c.a + c.o + (c.p != null ? ' + ' + c.l + c.a + c.po : '') + '</b> ' + sol(c.l) + c.a + '</td><td>' +
          N.midiToFreq(c.m, S.a4).toFixed(2).replace('.', AF.decimal) + (c.p != null ? ' + ' + N.midiToFreq(c.p, S.a4).toFixed(2).replace('.', AF.decimal) : '') + ' Hz</td></tr>';
      }
      if (p) p.textContent = T.freq_p.replace('{af}', inst().af[S.af].nome).replace('{a4}', S.a4);
    }
    tb.innerHTML = h;
    Array.prototype.forEach.call(document.querySelectorAll('[data-usar]'), function (b) { b.closest('tr').classList.toggle('atual', +b.getAttribute('data-usar') === S.af); });
  }

  // ---------- visor ----------
  var cache = { nota: null, sub: null, fala: null, cents: null, tom: null }, cacheLeitura = '', ultimoRecado = 0;
  function poe(k, alvo, v, html) { if (cache[k] === v) return false; cache[k] = v; if (html) alvo.innerHTML = v; else alvo.textContent = v; return true; }
  function notaHtml(n) { return '<span class="nn">' + esc(nome(n.l, '')) + '<span class="lado">' + (n.a ? '<span class="ac">' + n.a + '</span>' : '') + '<span class="oi">' + n.o + '</span></span></span>'; }

  function pinta() {
    var v = tracker.vista, cs = cordas(), eCrom = crom(), tocando = !!tom.laco, ativo = v.ativo && S.mic === 'on' && !tocando;
    var n = null, sub = '', fala = '', cents = '', estado = '', fraca = false, leitor = '', c, abs, det, ativa = -1, hz, rec;
    if (ativo) {
      alvoPos = limita(v.cents, -50, 50); luzAlvo = 1;
      abs = Math.abs(v.cents);
      hz = fmtHz(v.freq) + ' Hz';
      if (eCrom) { n = notaDoMidi(v.idx); sub = outro(n.l, n.a) + n.o + ' · ' + hz; ativa = ((v.idx % 12) + 12) % 12; }
      else {
        c = cs[v.idx]; ativa = v.idx; S.foco = v.idx;
        n = (v.par && c.p != null) ? { l: c.l, a: c.a, o: c.po } : c;
        det = notaDoMidi(v.midi);
        if (v.oitava) sub = T.oitava + ' · ' + hz;
        else if (abs > 50) sub = T.tocou + ' ' + det.l + det.a + det.o + ' · ' + hz;
        else sub = rotulo(v.idx) + ' · ' + outro(n.l, n.a) + n.o + ' · ' + hz;
      }
      if (v.noTom) { estado = 'ok'; fala = eCrom ? T.crom_ok : T.afinada; }
      else if (v.cents < 0) { estado = 'baixo'; fala = eCrom ? T.crom_baixa : (abs > 50 ? T.mbaixa : T.baixa); }
      else { estado = 'alto'; fala = eCrom ? T.crom_alta : (abs > 50 ? T.malta : T.alta); }
      cents = (v.cents > 0.5 ? '+' : v.cents < -0.5 ? '−' : '') + Math.round(abs) + ' cents';
      leitor = n.l + n.a + n.o + (eCrom ? '' : ', ' + rotulo(v.idx)) + '. ';
    } else {
      alvoPos = 0; luzAlvo = 0;
      if (eCrom) {
        if (tocando) { n = notaDoMidi(S.croma); sub = outro(n.l, n.a) + n.o + ' · ' + fmtHz(N.midiToFreq(S.croma, S.a4)) + ' Hz'; fala = T.tom_ref_crom || T.tom_ref; fraca = true; }
      } else if (!S.auto && S.sel >= 0 && cs[S.sel]) {
        c = cs[S.sel]; n = c; fraca = true;
        sub = rotulo(S.sel) + ' · ' + outro(c.l, c.a) + c.o + ' · ' + fmtHz(N.midiToFreq(c.m, S.a4)) + ' Hz';
        fala = tocando ? T.tom_ref : (S.mic === 'on' ? T.sel_mic : T.sel_ouvido);
      } else if (tocando && cs[S.foco]) {
        c = cs[S.foco]; n = c; fraca = true;
        sub = rotulo(S.foco) + ' · ' + outro(c.l, c.a) + c.o + ' · ' + fmtHz(N.midiToFreq(c.m, S.a4)) + ' Hz';
        fala = T.tom_ref;
      }
      if (!fala && S.mic === 'on' && !tocando && performance.now() < avisoZumbido) fala = T.ruido_fundo;     // zumbido constante atrapalhando
    }
    af.setAttribute('data-ativo', ativo ? '1' : '0');
    if (cache.tom !== estado) { cache.tom = estado; af.setAttribute('data-tom', estado); }
    if (ativo) {
      rec = n.l + sus(n.a) + n.o + '|' + Math.round(v.cents) + '|' + estado;
      if (rec !== cacheLeitura && performance.now() - ultimoRecado >= 100) {
        cacheLeitura = rec; ultimoRecado = performance.now();
        emite('leitura', { ativo: true, nota: n.l + sus(n.a) + n.o, midi: v.midi, cents: Math.round(v.cents * 10) / 10, hz: +v.freq.toFixed(2), corda: eCrom ? null : cs.length - v.idx, afinada: estado === 'ok' });
      }
    } else if (cacheLeitura) { cacheLeitura = ''; emite('leitura', { ativo: false }); }
    if (n) {
      if (poe('nota', el.nota, notaHtml(n), true)) {
        el.nota.className = 'af-nota' + (S.nomes === 'do' ? ' longa' : '') + (fraca ? ' fraca' : '');
        if (!reduz && !fraca) { el.nota.classList.remove('pulo'); void el.nota.offsetWidth; el.nota.classList.add('pulo'); }
      } else el.nota.classList.toggle('fraca', fraca);
    } else if (poe('nota', el.nota, esc(S.mic === 'pedindo' ? T.pedindo : S.mic === 'on' ? (eCrom ? T.ouvindo_crom : T.ouvindo) : (eCrom ? T.pronto_crom : T.pronto)), true)) {
      el.nota.className = 'af-nota frase';
    }
    poe('sub', el.sub, sub);
    poe('cents', el.cents, cents);
    if (cache.fala !== leitor + fala) { cache.fala = leitor + fala; el.fala.innerHTML = (leitor ? '<span class="so-leitor">' + esc(leitor) + '</span>' : '') + esc(fala); }

    // botões das cordas
    var chave = [ativa, S.auto ? -1 : S.sel, S.croma, tocando ? 1 : 0, tracker.afinadas.join('')].join('|');
    if (chave !== cacheCordas) {
      cacheCordas = chave;
      botoes.forEach(function (b, i) {
        if (eCrom) {
          var m = +b.getAttribute('data-m');
          b.classList.toggle('ativa', (m % 12) === ativa);
          b.setAttribute('aria-pressed', tocando && m === S.croma ? 'true' : 'false');
        } else {
          b.classList.toggle('ativa', i === ativa);
          b.classList.toggle('ok', !!tracker.afinadas[i]);
          b.setAttribute('aria-pressed', !S.auto && i === S.sel ? 'true' : 'false');
        }
      });
    }
    pede();
  }

  // ---------- movimento da palheta e das barras ----------
  var pos = 0, vel = 0, alvoPos = 0, luz = 0, luzAlvo = 0, meia = 120, rodando = false, antes = 0, ultimaLeitura = 0;
  var cacheL = barras.map(function () { return -1; }), cacheX = null;
  function mede() { var w = el.barras.clientWidth; if (w) meia = w / 2 - w / 62; }
  function pede() { if (!rodando) { rodando = true; antes = 0; requestAnimationFrame(quadro); } }
  function quadro(ts) {
    var dt = antes ? Math.min(0.05, (ts - antes) / 1000) : 0.016, i, d, l, x;
    antes = ts;
    if (S.mic === 'on' && ts - ultimaLeitura >= 38) { ultimaLeitura = ts; analisa(ts); }
    if (reduz) { pos = alvoPos; vel = 0; luz = luzAlvo; }
    else {
      vel += (-32 * vel - 256 * (pos - alvoPos)) * dt;       // mola com amortecimento crítico
      pos += vel * dt;
      luz += (luzAlvo - luz) * Math.min(1, dt * 9);
    }
    x = (pos / 50 * meia).toFixed(1);
    if (x !== cacheX) { cacheX = x; el.palheta.style.setProperty('--x', x + 'px'); }
    for (i = 0; i < barras.length; i++) {
      d = (i - 15) * (100 / 30) - pos;
      l = luz * Math.exp(-(d * d) / 60);
      if (Math.abs(l - cacheL[i]) > 0.015) { cacheL[i] = l; barras[i].style.setProperty('--l', l.toFixed(2)); }
    }
    if (S.mic === 'on' || Math.abs(pos - alvoPos) > 0.05 || Math.abs(vel) > 0.05 || Math.abs(luz - luzAlvo) > 0.01) requestAnimationFrame(quadro);
    else rodando = false;
  }

  // ---------- microfone ----------
  var ctx = null, fluxo = null, fonte = null, analisador = null, mudoNo = null, buf = null, bufB = null, det = null, fmin = 40, fmax = 700, porta = new N.Porta(), avisoZumbido = 0, ultimoSom = 0, trava = null, voltar = false, nivel = 0, cacheNivel = '';
  function contexto() {
    if (!ctx) { var C = window.AudioContext || window.webkitAudioContext; if (!C) return null; try { ctx = new C({ latencyHint: 'interactive' }); } catch (e) { ctx = new C(); } }
    if (ctx.state === 'suspended' && ctx.resume) ctx.resume();
    return ctx;
  }
  /** Faixa de busca e tamanho da janela, conforme o instrumento. */
  function configura() {
    var cs = cordas(), lo = 127, hi = 0, grave;
    if (crom()) { fmin = 27; fmax = 4300; grave = true; }
    else {
      cs.forEach(function (c) { lo = Math.min(lo, c.m, c.p == null ? 127 : c.p); hi = Math.max(hi, c.m, c.p == null ? 0 : c.p); });
      fmin = Math.max(22, N.midiToFreq(lo, S.a4) * 0.5); fmax = Math.max(500, N.midiToFreq(hi, S.a4) * 2.3);
      grave = N.midiToFreq(lo, 440) < 60;
    }
    if (ctx) { var w = N.janela(ctx.sampleRate, grave); if (!det || det.W !== w || det.fs !== ctx.sampleRate) det = new N.Detector(ctx.sampleRate, w); }
  }
  function emOutroApp() { return /(FBAN|FBAV|FB_IAB|Instagram|Line\/|musical_ly|TikTok|Bytedance|Snapchat|Pinterest)/i.test(navigator.userAgent || ''); }
  function avisa(msg, info) { el.aviso.textContent = msg || ''; el.aviso.hidden = !msg; el.aviso.classList.toggle('info', !!info); }
  function estadoMic(e) {
    S.mic = e; af.setAttribute('data-mic', e);
    el.mic.querySelector('span').textContent = e === 'on' ? T.mic_desligar_curto : T.mic_ligar;
    el.mic.setAttribute('aria-label', e === 'on' ? T.mic_desligar : T.mic_ligar);
    el.mic.setAttribute('aria-pressed', e === 'on' ? 'true' : 'false');
    cache.nota = null; pinta();
    emite('mic', { estado: e });
  }
  function ligaMic() {
    if (S.mic !== 'off') return;
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || !contexto()) { avisa(emOutroApp() ? T.err_inapp : T.err_suporte); emite('erro', { codigo: emOutroApp() ? 'navegador_embutido' : 'sem_suporte' }); return; }
    avisa(''); paraSom(); estadoMic('pedindo');
    navigator.mediaDevices.getUserMedia({ audio: { echoCancellation: false, noiseSuppression: false, autoGainControl: false, channelCount: 1 }, video: false }).then(function (s) {
      if (S.mic !== 'pedindo') { s.getTracks().forEach(function (t) { t.stop(); }); return; }
      fluxo = s;
      var c = contexto();
      fonte = c.createMediaStreamSource(s);
      analisador = c.createAnalyser();
      analisador.fftSize = Math.min(32768, 2 * N.janela(c.sampleRate, true));
      analisador.smoothingTimeConstant = 0;
      mudoNo = c.createGain(); mudoNo.gain.value = 0;     // liga na saída sem som, só para o navegador manter o áudio correndo
      fonte.connect(analisador); analisador.connect(mudoNo); mudoNo.connect(c.destination);
      buf = new Float32Array(analisador.fftSize);
      bufB = analisador.getFloatTimeDomainData ? null : new Uint8Array(analisador.fftSize);
      porta = new N.Porta(); avisoZumbido = 0; ultimoSom = performance.now(); ultimaLeitura = 0;
      configura();
      tracker.zera(); tracker.sel = S.auto ? -1 : S.sel;
      s.getAudioTracks()[0].addEventListener('ended', function () { desligaMic(); });
      if (navigator.wakeLock && navigator.wakeLock.request) navigator.wakeLock.request('screen').then(function (l) { trava = l; }).catch(function () {});
      estadoMic('on');
    }).catch(function (e) {
      var nm = (e && e.name) || '', negado = nm === 'NotAllowedError' || nm === 'SecurityError' || nm === 'PermissionDeniedError', semMic = nm === 'NotFoundError' || nm === 'DevicesNotFoundError' || nm === 'OverconstrainedError';
      estadoMic('off');
      avisa(emOutroApp() ? T.err_inapp : negado ? T.err_negado : semMic ? T.err_sem_mic : T.err_geral);
      emite('erro', { codigo: emOutroApp() ? 'navegador_embutido' : negado ? 'mic_negado' : semMic ? 'sem_microfone' : 'mic_falhou' });
    });
  }
  function desligaMic() {
    if (fluxo) fluxo.getTracks().forEach(function (t) { t.stop(); });
    try { if (fonte) fonte.disconnect(); if (analisador) analisador.disconnect(); if (mudoNo) mudoNo.disconnect(); } catch (e) {}
    fluxo = fonte = analisador = mudoNo = null;
    if (trava) { try { trava.release(); } catch (e) {} trava = null; }
    if (tracker) { tracker.vista.ativo = false; }
    nivel = 0; cacheNivel = ''; el.mic.style.removeProperty('--nivel');
    if (S.mic !== 'off') estadoMic('off');
  }
  function analisa(agora) {
    var f = 0, r, i, v;
    if (!analisador) return;
    if (bufB) { analisador.getByteTimeDomainData(bufB); for (i = 0; i < buf.length; i++) buf[i] = (bufB[i] - 128) / 128; }
    else analisador.getFloatTimeDomainData(buf);
    if (agora >= tom.mudo) {
      r = det.medir(buf, fmin, fmax);
      if (porta.vale(r)) f = r.freq;                                       // compara com o som ambiente (nucleo.js)
      else if (porta.barrada && agora - ultimoSom > 2000) avisoZumbido = agora + 4000;
      // barrinha de volume no botão do microfone: mostra que o som está chegando
      nivel += (limita((20 * Math.log(r.rms + 1e-7) / Math.LN10 + 62) / 44, 0, 1) - nivel) * 0.5;
      i = nivel.toFixed(2);
      if (i !== cacheNivel) { cacheNivel = i; el.mic.style.setProperty('--nivel', i); }
    }
    v = tracker.ler(f, agora);
    if (f) ultimoSom = agora;
    if (v.marcou >= 0) marcou(v.marcou);
    if (v.tudo && !festaVista) festa();
    pinta();
    if (agora - ultimoSom > 300000) { desligaMic(); avisa(T.pausado, true); }
  }

  // ---------- nota de referência (afinar de ouvido) ----------
  var tom = { no: null, ganho: null, laco: 0, mudo: 0, alt: false };
  function onda(c, f) {
    var n = limita(Math.floor(6000 / f), 2, 24), re = new Float32Array(n + 1), im = new Float32Array(n + 1), k;
    for (k = 1; k <= n; k++) im[k] = (f < 130 && k === 1 ? 0.6 : 1) / Math.pow(k, f < 130 ? 0.9 : 1.25);    // nota grave: mais parciais, para caixinha de celular
    return c.createPeriodicWave(re, im);
  }
  function soa(midi) {
    var c = contexto(); if (!c) return;
    var f = N.midiToFreq(midi, S.a4), t0 = c.currentTime + 0.03, dur = 2.5, o = c.createOscillator(), g = c.createGain();
    o.setPeriodicWave(onda(c, f)); o.frequency.value = f;
    g.gain.setValueAtTime(0.0001, t0); g.gain.exponentialRampToValueAtTime(0.4, t0 + 0.012); g.gain.exponentialRampToValueAtTime(0.15, t0 + 0.45); g.gain.exponentialRampToValueAtTime(0.0001, t0 + dur);
    o.connect(g); g.connect(c.destination); o.start(t0); o.stop(t0 + dur + 0.05);
    tom.no = o; tom.ganho = g; tom.mudo = performance.now() + dur * 1000 + 300;
  }
  function notaParaOuvir() {
    if (crom()) return S.croma;
    var cs = cordas(), c = cs[!S.auto && S.sel >= 0 ? S.sel : S.foco] || cs[0];
    return (tom.alt && c.p != null) ? c.p : c.m;
  }
  function tocaSom() {
    paraSom(true, true);
    (function volta() { soa(notaParaOuvir()); tom.laco = setTimeout(function () { tom.alt = !tom.alt; volta(); }, 2650); })();
    emite('som', { tocando: true, midi: notaParaOuvir() });
    el.ouvir.setAttribute('aria-pressed', 'true'); el.ouvir.querySelector('span').textContent = T.parar;
    el.ouvir.querySelector('use').setAttribute('href', '#i-parar');
    if (tracker) tracker.vista.ativo = false;
    pinta();
  }
  function paraSom(quieto, vaiTocar) {
    var era = !!tom.laco;
    if (era && !vaiTocar) emite('som', { tocando: false });
    clearTimeout(tom.laco); tom.laco = 0; tom.alt = false;
    if (tom.no && ctx) { try { tom.ganho.gain.cancelScheduledValues(ctx.currentTime); tom.ganho.gain.setTargetAtTime(0.0001, ctx.currentTime, 0.03); tom.no.stop(ctx.currentTime + 0.25); } catch (e) {} }
    tom.no = null;
    if (era) tom.mudo = performance.now() + 350;
    el.ouvir.setAttribute('aria-pressed', 'false'); el.ouvir.querySelector('span').textContent = T.ouvir;
    el.ouvir.querySelector('use').setAttribute('href', '#i-som');
    if (!quieto && tracker) pinta();
  }

  // ---------- conquistas ----------
  function vibra(p) { try { if (navigator.vibrate) navigator.vibrate(p); } catch (e) {} }
  function marcou(i) {
    var c = cordas()[i];
    if (c) emite('corda_afinada', { corda: cordas().length - i, nota: c.l + sus(c.a) + c.o });
    vibra(35);
    var b = botoes[i]; if (!b || reduz) return;
    b.classList.remove('acabou'); void b.offsetWidth; b.classList.add('acabou');
    el.barras.classList.remove('salto'); void el.barras.offsetWidth; el.barras.classList.add('salto');
    setTimeout(function () { el.barras.classList.remove('salto'); }, 900);
  }
  function festa() {
    festaVista = true; vibra([40, 70, 40, 70, 90]);
    emite('tudo_afinado', { inst: S.inst, afinacao: crom() ? null : inst().af[S.af].id });
    setTimeout(function () {
      if (!tracker.tudo) return;
      el.festa.hidden = false;
      if (reduz) return;
      var cores = ['#FF5A5F', '#4DA3FF', '#FF9F1C', '#00C2A8', '#FFD84D'], h = '', i;
      for (i = 0; i < 46; i++) h += '<i style="left:' + (Math.random() * 100).toFixed(1) + '%;background:' + cores[i % 5] + ';--d:' + (1.6 + Math.random() * 1.6).toFixed(2) + 's;--dx:' + (Math.random() * 120 - 60).toFixed(0) + 'px;--r:' + (Math.random() * 900 - 450).toFixed(0) + 'deg;animation-delay:' + (Math.random() * 0.5).toFixed(2) + 's"></i>';
      el.confete.innerHTML = h;
    }, 650);
  }
  function fechaFesta() { el.festa.hidden = true; el.confete.innerHTML = ''; }

  // ---------- escolhas ----------
  function travaCorda(i) {
    if (!S.auto && S.sel === i) { S.auto = true; S.sel = -1; paraSom(true); }
    else { S.auto = false; S.sel = i; S.foco = i; if (S.mic !== 'on') tocaSom(); else if (tom.laco) tocaSom(); }
    tracker.sel = S.auto ? -1 : S.sel; tracker.idx = -1; tracker.hist.length = 0; tracker.vista.ativo = false;
    el.auto.setAttribute('aria-checked', S.auto ? 'true' : 'false');
    pinta();
  }
  /** Trava numa corda (índice na lista) sem tocar som; qualquer outro valor volta ao automático. Usado pelo app. */
  function fixaCorda(i) {
    if (i >= 0 && i < cordas().length) { S.auto = false; S.sel = i; S.foco = i; } else { S.auto = true; S.sel = -1; }
    tracker.sel = S.auto ? -1 : S.sel; tracker.idx = -1; tracker.hist.length = 0; tracker.vista.ativo = false;
    el.auto.setAttribute('aria-checked', S.auto ? 'true' : 'false');
    if (tom.laco) tocaSom(); else pinta();
  }
  function mudaAuto() {
    S.auto = !S.auto;
    if (S.auto) { S.sel = -1; paraSom(true); } else S.sel = limita(S.foco, 0, Math.max(0, cordas().length - 1));
    tracker.sel = S.auto ? -1 : S.sel; tracker.idx = -1; tracker.hist.length = 0; tracker.vista.ativo = false;
    el.auto.setAttribute('aria-checked', S.auto ? 'true' : 'false');
    pinta();
  }
  function mudaAfinacao(i) {
    S.af = limita(i, 0, inst().af.length - 1); S.auto = true; S.sel = -1; S.foco = 0;
    prefs.af[S.inst] = inst().af[S.af].id; guarda();
    el.sel.value = String(S.af); el.auto.setAttribute('aria-checked', 'true');
    paraSom(true); fechaFesta(); montaTracker(); desenhaCordas(); desenhaFreq(); pinta();
    emite('afinacao', { inst: S.inst, afinacao: inst().af[S.af].id });
  }
  function mudaRef(v) {
    S.a4 = limita(Math.round(v), 415, 466); prefs.a4 = S.a4; guarda();
    el.hz.textContent = S.a4;
    var tocando = !!tom.laco;
    tracker.a4 = S.a4; tracker.zera(); tracker.sel = S.auto ? -1 : S.sel; festaVista = false;
    configura(); desenhaFreq(); cache.sub = null;
    if (tocando) tocaSom(); else pinta();
    emite('referencia', { a4: S.a4 });
  }
  function mudaNomes(n) {
    S.nomes = n === 'do' ? 'do' : 'abc'; prefs.nomes = S.nomes; guarda();
    Array.prototype.forEach.call(document.querySelectorAll('[data-nomes]'), function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-nomes') === S.nomes ? 'true' : 'false'); });
    desenhaCordas(); cache.nota = null; pinta();
    emite('nomes', { nomes: S.nomes });
  }

  // ---------- troca de instrumento sem recarregar (o microfone continua ligado) ----------
  function porEndereco(caminho) {
    var p = caminho.replace(/\/+$/, ''), k;
    if (p === AF.homeUrl) return { k: 'violao', home: true };
    for (k in AF.insts) if (AF.insts[k].url === p) return { k: k, home: false };
    return null;
  }
  function trocaInst(k, home, empurra) {
    if (!AF.insts[k]) return;
    paraSom(true); fechaFesta();
    S.inst = k; S.home = !!home; S.af = afSalva(k); S.auto = true; S.sel = -1; S.foco = 0;
    af.setAttribute('data-modo', crom() ? 'crom' : 'corda');
    el.auto.setAttribute('aria-checked', 'true');
    Array.prototype.forEach.call(document.querySelectorAll('#insts a'), function (a) {
      var eu = a.getAttribute('data-inst') === k;
      if (eu) a.setAttribute('aria-current', 'page'); else a.removeAttribute('aria-current');
    });
    centraChip(true);
    $('h1').textContent = home ? AF.homeH1 : inst().h1;
    $('lead').textContent = home ? AF.homeLead : inst().lead;
    af.setAttribute('aria-label', inst().h1);
    Array.prototype.forEach.call(document.querySelectorAll('#idioma a'), function (a) { var l = a.getAttribute('data-lang'); a.setAttribute('href', home ? '/' + l : inst().alt[l]); });
    desenhaSelect(); montaTracker(); desenhaCordas(); cache.nota = null; pinta();
    var url = home ? AF.homeUrl : inst().url;
    if (empurra) { try { history.pushState({ k: k, home: !!home }, '', url + (avisoApp ? '?' + avisoApp : '')); } catch (e) {} }
    emite('instrumento', { inst: k, afinacao: crom() ? null : inst().af[S.af].id, url: urlAtual() });
    if (!window.fetch) return;
    fetch(url + '?parcial=1' + (avisoApp ? '&' + avisoApp : ''), { credentials: 'same-origin' }).then(function (r) { return r.ok ? r.json() : null; }).then(function (d) {
      if (!d || S.inst !== k) return;
      document.title = d.titulo;
      var m = document.querySelector('meta[name="description"]'), c = document.querySelector('link[rel="canonical"]'), f = document.querySelector('meta[name="apple-itunes-app"]');
      if (m) m.setAttribute('content', d.desc);
      if (c) c.setAttribute('href', d.canonico);
      if (f) f.setAttribute('content', f.getAttribute('content').replace(/app-argument=.*/, 'app-argument=' + d.canonico));
      $('conteudo').innerHTML = d.conteudo;
      desenhaFreq(); lojas();
    }).catch(function () {});
  }

  /** Na fileira de instrumentos (que rola de lado no celular), deixa o escolhido à vista. */
  function centraChip(suave) {
    var nav = $('insts'), a = nav && nav.querySelector('[aria-current]');
    if (!a || nav.scrollWidth <= nav.clientWidth) return;
    var x = a.offsetLeft - nav.offsetLeft - (nav.clientWidth - a.offsetWidth) / 2;
    if (suave && !reduz && nav.scrollTo) nav.scrollTo({ left: x, behavior: 'smooth' }); else nav.scrollLeft = x;
  }

  // ---------- eventos ----------
  el.mic.addEventListener('click', function () { if (S.mic === 'off') ligaMic(); else { voltar = false; desligaMic(); } });
  el.ouvir.addEventListener('click', function () { if (tom.laco) paraSom(); else tocaSom(); });
  el.auto.addEventListener('click', mudaAuto);
  el.sel.addEventListener('change', function () { mudaAfinacao(+el.sel.value); });
  el.cordas.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('.corda') : null; if (!b) return;
    if (crom()) {
      var m = +b.getAttribute('data-m');
      if (tom.laco && m === S.croma) paraSom(); else { S.croma = m; tocaSom(); }
    } else travaCorda(+b.getAttribute('data-i'));
  });
  $('af-ref-menos').addEventListener('click', function () { mudaRef(S.a4 - 1); });
  $('af-ref-mais').addEventListener('click', function () { mudaRef(S.a4 + 1); });
  $('af-ref-valor').addEventListener('click', function () { mudaRef(440); });
  $('af-de-novo').addEventListener('click', function () { fechaFesta(); tracker.zera(); tracker.sel = S.auto ? -1 : S.sel; festaVista = false; pinta(); });
  $('af-festa-fechar').addEventListener('click', fechaFesta);
  document.addEventListener('click', function (e) {
    var t = e.target, a, b;
    if (!t.closest) return;
    b = t.closest('[data-nomes]'); if (b) { mudaNomes(b.getAttribute('data-nomes')); return; }
    b = t.closest('[data-usar]'); if (b) { mudaAfinacao(+b.getAttribute('data-usar')); af.scrollIntoView({ behavior: reduz ? 'auto' : 'smooth', block: 'start' }); return; }
    a = t.closest('a[data-inst]');
    if (a && !e.metaKey && !e.ctrlKey && !e.shiftKey && e.button === 0 && window.history && history.pushState) {
      e.preventDefault(); trocaInst(a.getAttribute('data-inst'), false, true);
      if (a.hasAttribute('data-subir')) window.scrollTo({ top: 0, behavior: reduz ? 'auto' : 'smooth' });
      return;
    }
  });
  window.addEventListener('popstate', function () { var r = porEndereco(location.pathname); if (r) trocaInst(r.k, r.home, false); });
  window.addEventListener('resize', function () { mede(); cacheX = null; pede(); });
  document.addEventListener('visibilitychange', function () {
    if (document.hidden) { if (S.mic !== 'off') { voltar = true; desligaMic(); } paraSom(true); }
    else if (voltar) { voltar = false; ligaMic(); }
  });

  // ---------- comandos para o app ----------
  // TocatuAfinador.fazer(comando, valor) devolve o retrato do afinador depois do comando (ou null se o comando não existe):
  //   'mic' true|false · 'instrumento' 'baixo' · 'afinacao' 'drop-d' · 'referencia' 442 · 'nomes' 'abc'|'do'
  //   'corda' número da corda (0 = automático) · 'ouvir' true|false · 'leituras' true|false
  function fazer(cmd, v) {
    var i, nao = v === false || v === 0 || v === '0' || v === 'off';
    switch (cmd) {
      case 'mic': if (nao) { voltar = false; desligaMic(); } else ligaMic(); break;
      case 'instrumento': if (AF.insts[v] && v !== S.inst) trocaInst(v, false, true); break;
      case 'afinacao': if (!crom()) { i = afPorId(S.inst, String(v)); if (i >= 0 && i !== S.af) mudaAfinacao(i); } break;
      case 'referencia': if (+v >= 415 && +v <= 466 && Math.round(+v) !== S.a4) mudaRef(+v); break;
      case 'nomes': if ((v === 'do' || v === 'abc') && v !== S.nomes) mudaNomes(v); break;
      case 'corda': if (!crom()) fixaCorda(+v >= 1 ? cordas().length - Math.round(+v) : -1); break;
      case 'ouvir': if (nao) paraSom(); else tocaSom(); break;
      case 'leituras': leituras = !nao; break;
      default: return null;
    }
    return retrato();
  }

  // ---------- começo ----------
  S.af = afPorId(S.inst, q('af')) >= 0 ? afPorId(S.inst, q('af')) : afSalva(S.inst);
  el.hz.textContent = S.a4;
  Array.prototype.forEach.call(document.querySelectorAll('[data-nomes]'), function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-nomes') === S.nomes ? 'true' : 'false'); });
  if (!crom()) el.sel.value = String(S.af);
  montaTracker(); desenhaCordas(); desenhaFreq(); mede(); centraChip(false); cache.nota = null; pinta();
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(mede);
  // porta de entrada para o app (ler e fazer) e para os testes (estado e tracker)
  window.TocatuAfinador = { versao: AF.versao, api: AF.api, ler: retrato, fazer: fazer, estado: S, tracker: function () { return tracker; } };
  emite('pronto', retrato());
})();
