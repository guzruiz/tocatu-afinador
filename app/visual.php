<?php
declare(strict_types=1);
// Peças visuais: ícones, logo, palheta e o Batuta.

/** Ícones de traço em grade 24 x 24. "f:" no começo = preenchido. */
const ICONES = [
    'mic' => 'M12 3a3 3 0 0 0-3 3v6a3 3 0 0 0 6 0V6a3 3 0 0 0-3-3zM5 11a7 7 0 0 0 14 0M12 18v3M8 21h8',
    'som' => 'M4 9.5h3.5L12 5.5v13l-4.5-4H4zM15.5 9a4 4 0 0 1 0 6M18.2 6.5a7.6 7.6 0 0 1 0 11',
    'parar' => 'f:M7 6h10a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1z',
    'check' => 'M4 12.5l5.5 5.5L20 6.5',
    'globo' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM3.5 9h17M3.5 15h17M12 3c2.5 2.6 3.7 5.6 3.7 9s-1.2 6.4-3.7 9c-2.5-2.6-3.7-5.6-3.7-9S9.5 5.6 12 3z',
    'seta' => 'M5 12h14M13 6l6 6-6 6',
    'mais' => 'M12 5v14M5 12h14',
    'menos' => 'M5 12h14',
    'enviar' => 'M12 15V3M8 7l4-4 4 4M5 12v7a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-7',
    'pergunta' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 1-1 1.7M12 17h.01',
    'lampada' => 'M9 17h6M10 21h4M12 3a6 6 0 0 0-3.5 10.9c.6.5 1 1.3 1 2.1h5c0-.8.4-1.6 1-2.1A6 6 0 0 0 12 3z',
    'lista' => 'M10 6h10M10 12h10M10 18h10M4 6l1 1 2-2M4 12l1 1 2-2M4 18l1 1 2-2',
    'ajuste' => 'M5 4v6M5 14v6M12 4v2M12 10v10M19 4v9M19 17v3M3 12h4M10 8h4M17 15h4',
    'escudo' => 'M12 3l8 3v6c0 4.5-3.4 7.8-8 9-4.6-1.2-8-4.5-8-9V6z',
    'livro' => 'M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2zM4 21V5M8 7h7M8 11h5',
    'onda' => 'M3 12h.01M7 8v8M11 4v16M15 8v8M19 10.5v3',
    'fechar' => 'M6 6l12 12M18 6L6 18',
    'baixar' => 'M12 3v12M8 11l4 4 4-4M5 20h14',
    'celular' => 'M8 2.5h8a2 2 0 0 1 2 2v15a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-15a2 2 0 0 1 2-2zM11 18h2',
    // instrumentos
    'violao' => 'M13.5 10.5L20 4M18.5 2.5l3 3M10 8.5a3.6 3.6 0 0 0-3.4 2.4A3.4 3.4 0 0 0 3 14.5C3 18 6 21 9.5 21a3.4 3.4 0 0 0 3.6-3.6 3.6 3.6 0 0 0 2.4-3.4c0-3-2.5-5.5-5.5-5.5zM9.5 15.5h.01',
    'guitarra' => 'M14 10l6-6M18.5 2.5l3 3M11 6.8c.2 1.6.9 2.6 2 3.3M14.2 11.1c.7 1 1.8 1.7 3.4 1.9-1.4 2.6-3.2 3-4 5-.9 2.2-3.1 3.4-5.6 3-3-.5-5.2-3.3-4.8-6.3.3-2.3 2-3.5 3.9-4.3 1.8-.7 2.7-1.9 3.1-3.6M7.5 15.3l2 2',
    'baixo' => 'M12.5 11.5L20 4M18.5 2.5l3 3M9.5 8.5c.3 1.5 1 2.4 2 3M13 12.8c.7.9 1.7 1.5 3.2 1.7-1.3 2.2-2.9 2.6-3.7 4.3-.8 1.9-2.8 2.9-5 2.5C4.8 20.8 2.8 18.3 3.2 15.6c.3-2 1.8-3.1 3.5-3.8 1.6-.6 2.4-1.7 2.8-3.3M7 16.5h.01M9.5 18.5h.01',
    'ukulele' => 'M12 2.5v7.5M10 2.5h4M12 10c-1.9 0-3.1 1.1-3.1 2.6 0 .9.5 1.5.5 2.2 0 .8-1.4 1.4-1.4 3.2 0 2 1.8 3.5 4 3.5s4-1.5 4-3.5c0-1.8-1.4-2.4-1.4-3.2 0-.7.5-1.3.5-2.2 0-1.5-1.2-2.6-3.1-2.6zM12 17.5h.01',
    'bandolim' => 'M12 2.5v7M10 2.5h4M12 9.5c-1 2-5 4.3-5 7.8a5 5 0 0 0 10 0c0-3.5-4-5.8-5-7.8zM12 16.5h.01',
    'banjo' => 'M12 2.5v8M10 2.5h4M12 21.5a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11zM12 16h.01',
    'violino' => 'M9.5 2v5.5M8 2.5h3M9.5 7.5c-2.3 0-3.8 1-3.8 2.5 0 1 .8 1.4.8 2.2s-1.8 1.5-1.8 4c0 2.8 2.1 4.8 4.8 4.8s4.8-2 4.8-4.8c0-2.5-1.8-3.2-1.8-4s.8-1.2.8-2.2c0-1.5-1.5-2.5-3.8-2.5zM9.5 13.5v4.5M17.5 3.5l3 17',
    'violoncelo' => 'M12 1.5v5M10.5 2h3M12 6.5c-2.3 0-3.8 1-3.8 2.5 0 1 .8 1.4.8 2.2s-1.8 1.5-1.8 4c0 2.8 2.1 4.3 4.8 4.3s4.8-1.5 4.8-4.3c0-2.5-1.8-3.2-1.8-4s.8-1.2.8-2.2c0-1.5-1.5-2.5-3.8-2.5zM12 12v4.5M12 19.5v3M10 22.5h4',
    'diapasao' => 'M8.5 2.5v6.5a3.5 3.5 0 0 0 7 0V2.5M12 12.5v9',
];

function icone(string $nome, int $tam = 20, string $cls = ''): string {
    return '<svg class="ic' . ($cls ? ' ' . $cls : '') . '" width="' . $tam . '" height="' . $tam . '" aria-hidden="true" focusable="false"><use href="#i-' . $nome . '"/></svg>';
}

/** Todos os ícones num bloco só, no começo da página. O HTML e o JavaScript usam por nome: <use href="#i-nome">. */
function icones_bloco(): string {
    $h = '<svg width="0" height="0" style="position:absolute" aria-hidden="true">';
    foreach (ICONES as $k => $d) {
        $cheio = str_starts_with($d, 'f:');
        $h .= '<symbol id="i-' . $k . '" viewBox="0 0 24 24"><path d="' . ($cheio ? substr($d, 2) : $d) . '"' . ($cheio ? ' fill="currentColor" stroke="none"' : '') . '/></symbol>';
    }
    return $h . '</svg>';
}

/** A palheta do logo, com a ponta para baixo: é o ponteiro do medidor. */
function palheta_svg(): string {
    return '<svg viewBox="36 36 178 190" width="30" height="32" aria-hidden="true" focusable="false"><path transform="rotate(90 125 125)" d="M40 125 C40 172 64 214 112 214 C160 214 212 160 226 125 C212 90 160 36 112 36 C64 36 40 78 40 125 Z"/></svg>';
}

/** Batuta: o metrônomo mascote do TOCATU. No afinador, o pêndulo (bt-pend) acompanha o desvio da nota. */
function batuta_svg(int $tam = 56, string $cls = ''): string {
    return '<svg class="batuta ' . $cls . '" width="' . $tam . '" height="' . (int)round($tam * 130 / 120) . '" viewBox="0 0 120 130" aria-hidden="true" focusable="false">'
        . '<ellipse cx="34" cy="125" rx="11" ry="4" fill="#2B2B33"/><ellipse cx="86" cy="125" rx="11" ry="4" fill="#2B2B33"/>'
        . '<rect x="54" y="2" width="12" height="11" rx="4" fill="#2B2B33"/>'
        . '<path d="M45 10h30c5 0 7.5 3 8.6 7.5L104 108c1.6 7-2.4 13-9.5 13H25.5c-7 0-11-6-9.5-13l20.4-90.5C37.5 13 40 10 45 10Z" fill="#4DA3FF"/>'
        . '<path d="M45 10h8L30 121h-4.5c-7 0-11-6-9.5-13l20.4-90.5C37.5 13 40 10 45 10Z" fill="#fff" opacity=".18"/>'
        . '<circle cx="47" cy="38" r="9" fill="#fff"/><circle cx="73" cy="38" r="9" fill="#fff"/>'
        . '<circle cx="48.5" cy="39" r="4.2" fill="#14142B"/><circle cx="74.5" cy="39" r="4.2" fill="#14142B"/>'
        . '<circle cx="50" cy="36.6" r="1.4" fill="#fff"/><circle cx="76" cy="36.6" r="1.4" fill="#fff"/>'
        . '<ellipse cx="36" cy="51" rx="5.5" ry="3.4" fill="#FF5A5F" opacity=".85"/><ellipse cx="84" cy="51" rx="5.5" ry="3.4" fill="#FF5A5F" opacity=".85"/>'
        . '<path d="M52 50q8 8 16 0" fill="none" stroke="#14142B" stroke-width="4" stroke-linecap="round"/>'
        . '<path d="M48 64h24l9 43H39Z" fill="#14142B" stroke="#14142B" stroke-width="5" stroke-linejoin="round"/>'
        . '<g class="bt-pend"><path d="M60 104V70" stroke="#fff" stroke-width="3.5" stroke-linecap="round"/><rect x="52" y="76" width="16" height="10" rx="3.5" fill="#FF9F1C"/></g>'
        . '<circle cx="60" cy="104" r="3.5" fill="#FF9F1C"/>'
        . '<rect x="12" y="108" width="96" height="13" rx="6.5" fill="#2B2B33"/>'
        . '<rect x="49" y="111.5" width="5" height="6" rx="2.5" fill="#FF5A5F"/><rect x="57.5" y="111.5" width="5" height="6" rx="2.5" fill="#4DA3FF"/><rect x="66" y="111.5" width="5" height="6" rx="2.5" fill="#FF9F1C"/>'
        . '</svg>';
}
