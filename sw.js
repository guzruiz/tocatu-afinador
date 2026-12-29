/* TOCATU Afinador: deixa o afinador abrir sem internet depois da primeira visita.
   Páginas: tenta a rede primeiro e usa a cópia guardada se não houver conexão.
   Arquivos (CSS, JS, fontes, imagens): usa a cópia guardada; como o endereço muda com ?v=, nunca fica velho.
   O manifest e a API (/api/v1) seguem a regra das páginas: rede primeiro, cópia guardada sem conexão.
   Troque o número abaixo a cada publicação para limpar as cópias antigas. */
var CACHE = 'afinador-v4.6';
self.addEventListener('install', function () { self.skipWaiting(); });
self.addEventListener('activate', function (e) {
  e.waitUntil(caches.keys().then(function (ks) { return Promise.all(ks.filter(function (k) { return k !== CACHE; }).map(function (k) { return caches.delete(k); })); }).then(function () { return self.clients.claim(); }));
});
var TEXTO = /\/(privacidade|privacidad|privacy|ajuda|ayuda|help)$/;      // páginas de texto: não servem de "última página do afinador"
function guarda(req, resp) {
  if (resp && resp.ok && resp.type === 'basic' && !resp.redirected) { var c = resp.clone(); caches.open(CACHE).then(function (ca) { ca.put(req, c); }); }
  return resp;
}
/** Sem conexão e sem cópia desta página: abre a última página do afinador que ficou guardada. */
function qualquerPagina() {
  return caches.open(CACHE).then(function (ca) {
    return ca.keys().then(function (ks) {
      for (var i = ks.length - 1; i >= 0; i--) { var u = new URL(ks[i].url); if (/^\/(pt|es|en)(\/[a-z-]+)?$/.test(u.pathname) && !u.search && !TEXTO.test(u.pathname)) return ca.match(ks[i]); }
      return Response.error();
    });
  });
}
/** A página manda a lista do que usou na primeira visita (ver afinador.js): guarda o que ainda não estiver guardado. */
self.addEventListener('message', function (e) {
  var lista = e.data && e.data.guardar;
  if (!Array.isArray(lista)) return;
  e.waitUntil(caches.open(CACHE).then(function (ca) {
    return Promise.all(lista.slice(0, 40).map(function (u) {
      if (typeof u !== 'string' || u.charAt(0) !== '/' || u.charAt(1) === '/') return null;      // só endereços deste site
      return ca.match(u).then(function (r) { return r || fetch(u, { credentials: 'same-origin' }).then(function (resp) { if (resp.ok && resp.type === 'basic' && !resp.redirected) return ca.put(u, resp); }); }).catch(function () {});
    }));
  }));
});
self.addEventListener('fetch', function (e) {
  var req = e.request, url = new URL(req.url);
  if (req.method !== 'GET' || url.origin !== location.origin) return;
  if (url.pathname === '/sw.js' || url.pathname === '/sitemap.xml' || url.pathname === '/robots.txt' || url.pathname.indexOf('/.well-known/') === 0) return;
  if (/\.(css|js|woff2|svg|png|ico)$/.test(url.pathname)) {
    e.respondWith(caches.match(req).then(function (r) { return r || fetch(req).then(function (resp) { return guarda(req, resp); }); }));
    return;
  }
  e.respondWith(fetch(req).then(function (resp) { return guarda(req, resp); }).catch(function () {
    // sem conexão: a cópia exata; se for uma página, vale a mesma página sem os parâmetros (?af=, ?app=...); por último, qualquer página do afinador
    return caches.match(req).then(function (r) {
      if (r || req.mode !== 'navigate') return r || Response.error();
      return caches.match(url.pathname).then(function (r2) { return r2 || qualquerPagina(); });
    });
  }));
});
