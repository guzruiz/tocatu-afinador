<?php
declare(strict_types=1);
// Instrumentos e afinações do afinador.
//
// Como ler:
// - 'slug': o endereço da página em cada idioma (afinador.tocatu.com/pt/violao).
// - 'nome': nome em cada idioma, com o gênero (m ou f) para montar as frases ("o violão", "a guitarra").
// - 'icone': desenho usado no botão (ver ICONES em visual.php).
// - 'curso': instrumento do TOCATU APRENDE para o convite no fim da página (ou null).
// - 'cordas': 'corda' (uma corda por nota) ou 'par' (cordas duplas, como bandolim e viola caipira).
// - 'afinacoes': a primeira é a padrão. As notas vão da corda de número mais alto até a 1ª.
//   Nota = letra + oitava (Lá do diapasão = A4, Dó central = C4). "B2+B3" é um par em oitavas.
//
// Para acrescentar uma afinação, copie uma linha e troque o id, os nomes e as notas.

return [
    'violao' => [
        'slug' => ['pt' => 'violao', 'es' => 'guitarra', 'en' => 'guitar'],
        'nome' => ['pt-BR' => ['violão', 'm'], 'pt-PT' => ['guitarra clássica', 'f'], 'es' => ['guitarra', 'f'], 'en' => ['guitar', '']],
        'icone' => 'violao', 'curso' => 'violao', 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão', 'es' => 'Estándar', 'en' => 'Standard'], 'notas' => 'E2 A2 D3 G3 B3 E4'],
            ['id' => 'drop-d', 'nome' => ['pt' => 'Drop D', 'es' => 'Drop D', 'en' => 'Drop D'], 'notas' => 'D2 A2 D3 G3 B3 E4'],
            ['id' => 'meio-tom', 'nome' => ['pt' => 'Meio tom abaixo', 'es' => 'Medio tono abajo', 'en' => 'Half step down'], 'notas' => 'Eb2 Ab2 Db3 Gb3 Bb3 Eb4'],
            ['id' => 'um-tom', 'nome' => ['pt' => 'Um tom abaixo', 'es' => 'Un tono abajo', 'en' => 'Whole step down'], 'notas' => 'D2 G2 C3 F3 A3 D4'],
            ['id' => 'open-g', 'nome' => ['pt' => 'Sol aberto (Open G)', 'es' => 'Sol abierto (Open G)', 'en' => 'Open G'], 'notas' => 'D2 G2 D3 G3 B3 D4'],
            ['id' => 'open-d', 'nome' => ['pt' => 'Ré aberto (Open D)', 'es' => 'Re abierto (Open D)', 'en' => 'Open D'], 'notas' => 'D2 A2 D3 F#3 A3 D4'],
            ['id' => 'open-e', 'nome' => ['pt' => 'Mi aberto (Open E)', 'es' => 'Mi abierto (Open E)', 'en' => 'Open E'], 'notas' => 'E2 B2 E3 G#3 B3 E4'],
            ['id' => 'dadgad', 'nome' => ['pt' => 'DADGAD', 'es' => 'DADGAD', 'en' => 'DADGAD'], 'notas' => 'D2 A2 D3 G3 A3 D4'],
            ['id' => '7-do', 'nome' => ['pt' => '7 cordas (Dó grave)', 'es' => '7 cuerdas (Do grave)', 'en' => '7-string (low C)'], 'notas' => 'C2 E2 A2 D3 G3 B3 E4'],
            ['id' => '7-si', 'nome' => ['pt' => '7 cordas (Si grave)', 'es' => '7 cuerdas (Si grave)', 'en' => '7-string (low B)'], 'notas' => 'B1 E2 A2 D3 G3 B3 E4'],
            ['id' => '12-cordas', 'nome' => ['pt' => '12 cordas', 'es' => '12 cuerdas', 'en' => '12-string'], 'notas' => 'E2+E3 A2+A3 D3+D4 G3+G4 B3 E4'],
        ],
    ],
    'guitarra' => [
        'slug' => ['pt' => 'guitarra', 'es' => 'guitarra-electrica', 'en' => 'electric-guitar'],
        'nome' => ['pt-BR' => ['guitarra', 'f'], 'pt-PT' => ['guitarra elétrica', 'f'], 'es' => ['guitarra eléctrica', 'f'], 'en' => ['electric guitar', '']],
        'icone' => 'guitarra', 'curso' => 'guitarra', 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão', 'es' => 'Estándar', 'en' => 'Standard'], 'notas' => 'E2 A2 D3 G3 B3 E4'],
            ['id' => 'drop-d', 'nome' => ['pt' => 'Drop D', 'es' => 'Drop D', 'en' => 'Drop D'], 'notas' => 'D2 A2 D3 G3 B3 E4'],
            ['id' => 'meio-tom', 'nome' => ['pt' => 'Meio tom abaixo', 'es' => 'Medio tono abajo', 'en' => 'Half step down'], 'notas' => 'Eb2 Ab2 Db3 Gb3 Bb3 Eb4'],
            ['id' => 'um-tom', 'nome' => ['pt' => 'Um tom abaixo', 'es' => 'Un tono abajo', 'en' => 'Whole step down'], 'notas' => 'D2 G2 C3 F3 A3 D4'],
            ['id' => 'drop-c', 'nome' => ['pt' => 'Drop C', 'es' => 'Drop C', 'en' => 'Drop C'], 'notas' => 'C2 G2 C3 F3 A3 D4'],
            ['id' => 'open-g', 'nome' => ['pt' => 'Sol aberto (Open G)', 'es' => 'Sol abierto (Open G)', 'en' => 'Open G'], 'notas' => 'D2 G2 D3 G3 B3 D4'],
            ['id' => 'open-d', 'nome' => ['pt' => 'Ré aberto (Open D)', 'es' => 'Re abierto (Open D)', 'en' => 'Open D'], 'notas' => 'D2 A2 D3 F#3 A3 D4'],
            ['id' => 'open-e', 'nome' => ['pt' => 'Mi aberto (Open E)', 'es' => 'Mi abierto (Open E)', 'en' => 'Open E'], 'notas' => 'E2 B2 E3 G#3 B3 E4'],
            ['id' => 'dadgad', 'nome' => ['pt' => 'DADGAD', 'es' => 'DADGAD', 'en' => 'DADGAD'], 'notas' => 'D2 A2 D3 G3 A3 D4'],
            ['id' => '7-si', 'nome' => ['pt' => '7 cordas (Si grave)', 'es' => '7 cuerdas (Si grave)', 'en' => '7-string (low B)'], 'notas' => 'B1 E2 A2 D3 G3 B3 E4'],
            ['id' => '12-cordas', 'nome' => ['pt' => '12 cordas', 'es' => '12 cuerdas', 'en' => '12-string'], 'notas' => 'E2+E3 A2+A3 D3+D4 G3+G4 B3 E4'],
        ],
    ],
    'baixo' => [
        'slug' => ['pt' => 'baixo', 'es' => 'bajo', 'en' => 'bass'],
        'nome' => ['pt-BR' => ['baixo', 'm'], 'pt-PT' => ['baixo', 'm'], 'es' => ['bajo', 'm'], 'en' => ['bass', '']],
        'icone' => 'baixo', 'curso' => 'baixo', 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => '4', 'nome' => ['pt' => '4 cordas', 'es' => '4 cuerdas', 'en' => '4-string'], 'notas' => 'E1 A1 D2 G2'],
            ['id' => '4-drop-d', 'nome' => ['pt' => '4 cordas, Drop D', 'es' => '4 cuerdas, Drop D', 'en' => '4-string, Drop D'], 'notas' => 'D1 A1 D2 G2'],
            ['id' => '4-meio-tom', 'nome' => ['pt' => '4 cordas, meio tom abaixo', 'es' => '4 cuerdas, medio tono abajo', 'en' => '4-string, half step down'], 'notas' => 'Eb1 Ab1 Db2 Gb2'],
            ['id' => '5', 'nome' => ['pt' => '5 cordas (Si grave)', 'es' => '5 cuerdas (Si grave)', 'en' => '5-string (low B)'], 'notas' => 'B0 E1 A1 D2 G2'],
            ['id' => '5-do', 'nome' => ['pt' => '5 cordas (Dó agudo)', 'es' => '5 cuerdas (Do agudo)', 'en' => '5-string (high C)'], 'notas' => 'E1 A1 D2 G2 C3'],
            ['id' => '6', 'nome' => ['pt' => '6 cordas', 'es' => '6 cuerdas', 'en' => '6-string'], 'notas' => 'B0 E1 A1 D2 G2 C3'],
        ],
    ],
    'ukulele' => [
        'slug' => ['pt' => 'ukulele', 'es' => 'ukelele', 'en' => 'ukulele'],
        'nome' => ['pt-BR' => ['ukulele', 'm'], 'pt-PT' => ['ukulele', 'm'], 'es' => ['ukelele', 'm'], 'en' => ['ukulele', '']],
        'icone' => 'ukulele', 'curso' => null, 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão (soprano, concerto, tenor)', 'es' => 'Estándar (soprano, concierto, tenor)', 'en' => 'Standard (soprano, concert, tenor)'], 'notas' => 'G4 C4 E4 A4'],
            ['id' => 'sol-grave', 'nome' => ['pt' => 'Sol grave (Low G)', 'es' => 'Sol grave (Low G)', 'en' => 'Low G'], 'notas' => 'G3 C4 E4 A4'],
            ['id' => 'baritono', 'nome' => ['pt' => 'Barítono', 'es' => 'Barítono', 'en' => 'Baritone'], 'notas' => 'D3 G3 B3 E4'],
            ['id' => 're', 'nome' => ['pt' => 'Em Ré', 'es' => 'En Re', 'en' => 'D tuning'], 'notas' => 'A4 D4 F#4 B4'],
        ],
    ],
    'cavaquinho' => [
        'slug' => ['pt' => 'cavaquinho', 'es' => 'cavaquinho', 'en' => 'cavaquinho'],
        'nome' => ['pt-BR' => ['cavaquinho', 'm'], 'pt-PT' => ['cavaquinho', 'm'], 'es' => ['cavaquinho', 'm'], 'en' => ['cavaquinho', '']],
        'icone' => 'ukulele', 'curso' => null, 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'tradicional', 'nome' => ['pt' => 'Tradicional', 'es' => 'Tradicional', 'en' => 'Traditional'], 'notas' => 'D4 G4 B4 D5'],
            ['id' => 'natural', 'nome' => ['pt' => 'Natural', 'es' => 'Natural', 'en' => 'Natural'], 'notas' => 'D4 G4 B4 E5'],
            ['id' => 'bandolim', 'nome' => ['pt' => 'De bandolim', 'es' => 'De mandolina', 'en' => 'Mandolin tuning'], 'notas' => 'G3 D4 A4 E5'],
        ],
    ],
    'viola-caipira' => [
        'slug' => ['pt' => 'viola-caipira', 'es' => 'viola-caipira', 'en' => 'viola-caipira'],
        'nome' => ['pt-BR' => ['viola caipira', 'f'], 'pt-PT' => ['viola caipira', 'f'], 'es' => ['viola caipira', 'f'], 'en' => ['viola caipira', '']],
        'icone' => 'violao', 'curso' => null, 'cordas' => 'par',
        'afinacoes' => [
            ['id' => 'cebolao-mi', 'nome' => ['pt' => 'Cebolão em Mi', 'es' => 'Cebolão en Mi', 'en' => 'Cebolão in E'], 'notas' => 'B2+B3 E3+E4 G#3+G#4 B3 E4'],
            ['id' => 'cebolao-re', 'nome' => ['pt' => 'Cebolão em Ré', 'es' => 'Cebolão en Re', 'en' => 'Cebolão in D'], 'notas' => 'A2+A3 D3+D4 F#3+F#4 A3 D4'],
            ['id' => 'rio-abaixo', 'nome' => ['pt' => 'Rio Abaixo', 'es' => 'Rio Abaixo', 'en' => 'Rio Abaixo'], 'notas' => 'G2+G3 D3+D4 G3+G4 B3 D4'],
            ['id' => 'boiadeira', 'nome' => ['pt' => 'Boiadeira', 'es' => 'Boiadeira', 'en' => 'Boiadeira'], 'notas' => 'G2+G3 D3+D4 F#3+F#4 A3 D4'],
            ['id' => 'natural', 'nome' => ['pt' => 'Natural', 'es' => 'Natural', 'en' => 'Natural'], 'notas' => 'A2+A3 D3+D4 G3+G4 B3 E4'],
        ],
    ],
    'bandolim' => [
        'slug' => ['pt' => 'bandolim', 'es' => 'mandolina', 'en' => 'mandolin'],
        'nome' => ['pt-BR' => ['bandolim', 'm'], 'pt-PT' => ['bandolim', 'm'], 'es' => ['mandolina', 'f'], 'en' => ['mandolin', '']],
        'icone' => 'bandolim', 'curso' => null, 'cordas' => 'par',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão', 'es' => 'Estándar', 'en' => 'Standard'], 'notas' => 'G3 D4 A4 E5'],
        ],
    ],
    'violino' => [
        'slug' => ['pt' => 'violino', 'es' => 'violin', 'en' => 'violin'],
        'nome' => ['pt-BR' => ['violino', 'm'], 'pt-PT' => ['violino', 'm'], 'es' => ['violín', 'm'], 'en' => ['violin', '']],
        'icone' => 'violino', 'curso' => null, 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão', 'es' => 'Estándar', 'en' => 'Standard'], 'notas' => 'G3 D4 A4 E5'],
        ],
    ],
    'viola-de-arco' => [
        'slug' => ['pt' => 'viola-de-arco', 'es' => 'viola', 'en' => 'viola'],
        'nome' => ['pt-BR' => ['viola de arco', 'f'], 'pt-PT' => ['viola de arco', 'f'], 'es' => ['viola', 'f'], 'en' => ['viola', '']],
        'icone' => 'violino', 'curso' => null, 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão', 'es' => 'Estándar', 'en' => 'Standard'], 'notas' => 'C3 G3 D4 A4'],
        ],
    ],
    'violoncelo' => [
        'slug' => ['pt' => 'violoncelo', 'es' => 'violonchelo', 'en' => 'cello'],
        'nome' => ['pt-BR' => ['violoncelo', 'm'], 'pt-PT' => ['violoncelo', 'm'], 'es' => ['violonchelo', 'm'], 'en' => ['cello', '']],
        'icone' => 'violoncelo', 'curso' => null, 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão', 'es' => 'Estándar', 'en' => 'Standard'], 'notas' => 'C2 G2 D3 A3'],
        ],
    ],
    'contrabaixo' => [
        'slug' => ['pt' => 'contrabaixo', 'es' => 'contrabajo', 'en' => 'double-bass'],
        'nome' => ['pt-BR' => ['contrabaixo acústico', 'm'], 'pt-PT' => ['contrabaixo', 'm'], 'es' => ['contrabajo', 'm'], 'en' => ['double bass', '']],
        'icone' => 'violoncelo', 'curso' => null, 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'padrao', 'nome' => ['pt' => 'Padrão', 'es' => 'Estándar', 'en' => 'Standard'], 'notas' => 'E1 A1 D2 G2'],
            ['id' => 'solo', 'nome' => ['pt' => 'Afinação solo', 'es' => 'Afinación solista', 'en' => 'Solo tuning'], 'notas' => 'F#1 B1 E2 A2'],
            ['id' => '5', 'nome' => ['pt' => '5 cordas (Si grave)', 'es' => '5 cuerdas (Si grave)', 'en' => '5-string (low B)'], 'notas' => 'B0 E1 A1 D2 G2'],
        ],
    ],
    'banjo' => [
        'slug' => ['pt' => 'banjo', 'es' => 'banjo', 'en' => 'banjo'],
        'nome' => ['pt-BR' => ['banjo', 'm'], 'pt-PT' => ['banjo', 'm'], 'es' => ['banjo', 'm'], 'en' => ['banjo', '']],
        'icone' => 'banjo', 'curso' => null, 'cordas' => 'corda',
        'afinacoes' => [
            ['id' => 'sol-aberto', 'nome' => ['pt' => '5 cordas, Sol aberto', 'es' => '5 cuerdas, Sol abierto', 'en' => '5-string, Open G'], 'notas' => 'G4 D3 G3 B3 D4'],
            ['id' => 'do-duplo', 'nome' => ['pt' => '5 cordas, Dó duplo', 'es' => '5 cuerdas, Do doble', 'en' => '5-string, Double C'], 'notas' => 'G4 C3 G3 C4 D4'],
            ['id' => 'tenor', 'nome' => ['pt' => 'Tenor', 'es' => 'Tenor', 'en' => 'Tenor'], 'notas' => 'C3 G3 D4 A4'],
            ['id' => 'tenor-irlandes', 'nome' => ['pt' => 'Tenor irlandês', 'es' => 'Tenor irlandés', 'en' => 'Irish tenor'], 'notas' => 'G2 D3 A3 E4'],
        ],
    ],
    'guitarra-portuguesa' => [
        'slug' => ['pt' => 'guitarra-portuguesa', 'es' => 'guitarra-portuguesa', 'en' => 'portuguese-guitar'],
        'nome' => ['pt-BR' => ['guitarra portuguesa', 'f'], 'pt-PT' => ['guitarra portuguesa', 'f'], 'es' => ['guitarra portuguesa', 'f'], 'en' => ['Portuguese guitar', '']],
        'icone' => 'bandolim', 'curso' => null, 'cordas' => 'par',
        'afinacoes' => [
            ['id' => 'lisboa', 'nome' => ['pt' => 'Lisboa', 'es' => 'Lisboa', 'en' => 'Lisbon'], 'notas' => 'D3+D2 A3+A2 B3+B2 E4 A4 B4'],
            ['id' => 'coimbra', 'nome' => ['pt' => 'Coimbra', 'es' => 'Coímbra', 'en' => 'Coimbra'], 'notas' => 'C3+C2 G3+G2 A3+A2 D4 G4 A4'],
        ],
    ],
    'cromatico' => [
        'slug' => ['pt' => 'cromatico', 'es' => 'cromatico', 'en' => 'chromatic'],
        'nome' => ['pt-BR' => ['cromático', 'm'], 'pt-PT' => ['cromático', 'm'], 'es' => ['cromático', 'm'], 'en' => ['chromatic', '']],
        'icone' => 'diapasao', 'curso' => null, 'cordas' => 'nenhuma',
        'afinacoes' => [],
    ],
];
