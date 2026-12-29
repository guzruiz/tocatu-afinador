<?php
declare(strict_types=1);
// Páginas de texto do afinador: privacidade e ajuda, em português, espanhol e inglês.
// São as páginas que as lojas de apps pedem (política de privacidade e contato de suporte).
//
// Como ler:
// - 'resumo': os pontos do quadro de destaque no topo.
// - 'secoes': cada seção tem 't' (título) e 'b' (blocos). Um bloco é um parágrafo (texto),
//   uma lista (['ul' => [...]] ou ['ol' => [...]]), ['afinador' => true] (botão para o afinador)
//   ou ['lojas' => true] (botões das lojas, quando houver app publicado).
// - 'se' => 'app': a seção só aparece quando houver app publicado (ver app-config.php).
// - {nome}, {email}, {cnpd} e {privacidade} viram o nome do responsável, o email de contato e os links.
// O português é escrito no jeito do Brasil; as trocas para Portugal ficam em textos.php ('pt-PT').
//
// Ao mudar a política de privacidade, troque também a data em 'atualizado' nos três idiomas.

return [

// =====================================================================================================
'pt' => [
    'privacidade' => [
        'titulo' => 'Privacidade | TOCATU Afinador',
        'h1' => 'Política de privacidade',
        'desc' => 'Como o TOCATU Afinador trata os seus dados: sem conta, sem anúncios e sem rastreadores. O som do microfone é analisado só no seu aparelho.',
        'atualizado' => 'Última atualização: 12 de novembro de 2026',
        'resumo' => [
            'Sem conta, sem anúncios e sem ferramentas de rastreio ou de estatística.',
            'O som do microfone é analisado só no seu aparelho. Nada é gravado nem enviado.',
            'As suas escolhas ficam guardadas só no seu aparelho.',
        ],
        'secoes' => [
            ['t' => 'Quem é o responsável', 'b' => [
                'O responsável pelo tratamento dos seus dados é {nome}, em Portugal, que mantém o TOCATU Afinador (afinador.tocatu.com). Contato para qualquer assunto de privacidade: {email}.',
            ]],
            ['t' => 'Microfone', 'b' => [
                'O microfone só é usado depois de tocar em Ligar microfone e permitir o acesso. O som é analisado na hora, no próprio aparelho, para reconhecer a nota tocada. Nada é gravado, guardado ou enviado para a internet.',
                'O microfone desliga ao tocar em Desligar, ao trocar de aba ou de app e depois de 5 minutos sem som. A permissão pode ser retirada a qualquer momento nas configurações do navegador ou do aparelho.',
            ]],
            ['t' => 'O que fica guardado no seu aparelho', 'b' => [
                ['ul' => [
                    'Preferências: a afinação escolhida para cada instrumento, a referência do Lá e os nomes das notas.',
                    'Idioma: ao escolher um idioma no menu, essa escolha fica em dois cookies (tc_lang e tc_var) por um ano.',
                    'Cópia para usar sem internet: as páginas e os arquivos do afinador ficam guardados no navegador, para abrir mais rápido e funcionar sem conexão.',
                    'Dentro de um app: um cookie de sessão (tc_app) indica que o afinador está aberto num app, para ajustar a tela.',
                ]],
                'As preferências e a cópia para usar sem internet não saem do aparelho. Os cookies são lidos pelo site só para abrir a página no idioma e no formato certos. Para apagar tudo, basta limpar os dados do site no navegador.',
            ]],
            ['t' => 'O que o servidor recebe', 'b' => [
                'Como em qualquer site, ao abrir uma página o navegador envia ao servidor o endereço IP, a data e a hora, a página pedida e o tipo de navegador. Esses registros técnicos ficam com a Hostinger, a empresa que hospeda o site e que trabalha como subcontratante. Servem para o site funcionar e para a segurança dele, e ficam guardados pelo prazo definido pela Hostinger.',
                'A base legal é o interesse legítimo em manter o site disponível e seguro (artigo 6.º, n.º 1, alínea f) do RGPD). Não usamos esses registros para identificar ninguém nem para marketing, e não guardamos cópia deles.',
            ]],
            ['t' => 'Quem mais recebe dados', 'b' => [
                'Ninguém além da Hostinger, que hospeda o site. Não vendemos nem cedemos dados. O afinador não carrega nada de outras empresas: as fontes, os ícones e o código vêm do próprio site.',
                'Os links para as redes sociais e para o TOCATU APRENDE levam a outros sites, cada um com a sua política.',
            ]],
            ['t' => 'No app', 'se' => 'app', 'b' => [
                'O app TOCATU Afinador mostra este mesmo afinador e segue esta política. A permissão de microfone é pedida pelo próprio aparelho, e o som continua a ser analisado só nele. O download e as avaliações passam pela loja (Google Play ou App Store), que tem regras e política próprias.',
            ]],
            ['t' => 'Os seus direitos', 'b' => [
                'É possível pedir acesso, correção, cópia (portabilidade), limitação ou exclusão dos dados, e opor-se ao tratamento, escrevendo para {email}. Respondemos no prazo de 30 dias. Como o afinador não tem conta, os únicos dados que podem existir são os registros técnicos do servidor.',
                'Quem achar que os seus direitos não foram respeitados pode reclamar à CNPD ({cnpd}), a autoridade de proteção de dados de Portugal.',
            ]],
            ['t' => 'Mudanças nesta política', 'b' => [
                'Se algo mudar, esta página e a data no topo são atualizadas.',
            ]],
        ],
    ],
    'ajuda' => [
        'titulo' => 'Ajuda | TOCATU Afinador',
        'h1' => 'Ajuda do afinador',
        'desc' => 'Como usar o afinador TOCATU, resolver problemas com o microfone, afinar de ouvido e colocar o afinador na tela inicial do celular.',
        'secoes' => [
            ['t' => 'Começar em 3 passos', 'b' => [
                ['ol' => [
                    'Escolha o instrumento e a afinação.',
                    'Toque em Ligar microfone e permita o acesso.',
                    'Toque uma corda solta e siga a palheta: no lado azul a nota está baixa, no coral está alta e no centro fica verde.',
                ]],
                ['afinador' => true],
            ]],
            ['t' => 'O microfone não liga', 'b' => [
                ['ul' => [
                    'Permissão bloqueada: toque no cadeado ou no ícone ao lado do endereço, libere o microfone e recarregue a página.',
                    'iPhone e iPad: nos Ajustes, procure o Safari (ou o navegador que estiver usando) e permita o Microfone.',
                    'Android: toque no cadeado ao lado do endereço, depois em Permissões, e permita o Microfone.',
                    'Link aberto dentro do Instagram, do TikTok ou do Facebook: o microfone pode ficar bloqueado. Abra afinador.tocatu.com no Chrome ou no Safari.',
                    'Outro app usando o microfone, como uma chamada ou um gravador: feche e tente de novo.',
                ]],
            ]],
            ['t' => 'O afinador não reconhece a nota', 'b' => [
                ['ul' => [
                    'Chegue o aparelho mais perto do instrumento e toque uma corda de cada vez.',
                    'Deixe a nota soar por um ou dois segundos.',
                    'Em lugar barulhento ou com zumbido de aparelhos elétricos, afaste-se da fonte do ruído.',
                    'Microfones de fones Bluetooth costumam atrapalhar. Prefira o microfone do próprio aparelho.',
                    'Corda muito grave que o celular não capta: escolha a corda na tela e toque o harmônico da casa 12.',
                ]],
            ]],
            ['t' => 'Afinar de ouvido', 'b' => [
                'Sem microfone também dá. Escolha uma corda no afinador e toque em Ouvir a nota. Compare com o som da sua corda e ajuste até ficarem iguais. No iPhone, tire do modo silencioso para ouvir.',
            ]],
            ['t' => 'Colocar o afinador na tela inicial', 'b' => [
                'O afinador pode ficar na tela inicial, como um app, e abrir sem internet depois da primeira visita.',
                ['ul' => [
                    'Android (Chrome): abra o menu de três pontos e escolha Adicionar à tela inicial ou Instalar app.',
                    'iPhone e iPad (Safari): toque em Compartilhar e depois em Adicionar à Tela de Início.',
                    'Computador (Chrome ou Edge): clique no ícone de instalar, na barra de endereço.',
                ]],
            ]],
            ['t' => 'Baixe o app', 'se' => 'app', 'b' => [
                'O TOCATU Afinador também tem app, com o mesmo afinador.',
                ['lojas' => true],
            ]],
            ['t' => 'Fale com a gente', 'b' => [
                'Dúvida, problema ou sugestão? Escreva para {email}. Ajuda muito dizer qual é o aparelho, o navegador e o instrumento.',
                'Sobre os seus dados, veja a {privacidade}.',
            ]],
        ],
    ],
],

// =====================================================================================================
'es' => [
    'privacidade' => [
        'titulo' => 'Privacidad | TOCATU Afinador',
        'h1' => 'Política de privacidad',
        'desc' => 'Cómo trata tus datos TOCATU Afinador: sin cuenta, sin anuncios y sin rastreadores. El sonido del micrófono se analiza solo en tu dispositivo.',
        'atualizado' => 'Última actualización: 12 de noviembre de 2026',
        'resumo' => [
            'Sin cuenta, sin anuncios y sin herramientas de rastreo o de estadísticas.',
            'El sonido del micrófono se analiza solo en tu dispositivo. No se graba ni se envía nada.',
            'Tus preferencias se guardan solo en tu dispositivo.',
        ],
        'secoes' => [
            ['t' => 'Quién es el responsable', 'b' => [
                'El responsable del tratamiento de tus datos es {nome}, en Portugal, que mantiene TOCATU Afinador (afinador.tocatu.com). Contacto para cualquier asunto de privacidad: {email}.',
            ]],
            ['t' => 'Micrófono', 'b' => [
                'El micrófono solo se usa después de tocar Activar micrófono y permitir el acceso. El sonido se analiza al momento, en el propio dispositivo, para reconocer la nota. No se graba, no se guarda y no se envía nada a internet.',
                'El micrófono se apaga al tocar Apagar, al cambiar de pestaña o de app y tras 5 minutos sin sonido. Puedes retirar el permiso en cualquier momento en los ajustes del navegador o del dispositivo.',
            ]],
            ['t' => 'Qué se guarda en tu dispositivo', 'b' => [
                ['ul' => [
                    'Preferencias: la afinación elegida para cada instrumento, la referencia del La y los nombres de las notas.',
                    'Idioma: al elegir un idioma en el menú, esa elección queda en dos cookies (tc_lang y tc_var) durante un año.',
                    'Copia para usar sin conexión: las páginas y los archivos del afinador se guardan en el navegador, para abrir más rápido y funcionar sin internet.',
                    'Dentro de una app: una cookie de sesión (tc_app) indica que el afinador está abierto en una app, para ajustar la pantalla.',
                ]],
                'Las preferencias y la copia sin conexión no salen del dispositivo. El sitio lee las cookies solo para abrir la página en el idioma y el formato correctos. Para borrarlo todo, basta con borrar los datos del sitio en el navegador.',
            ]],
            ['t' => 'Qué recibe el servidor', 'b' => [
                'Como en cualquier sitio web, al abrir una página el navegador envía al servidor la dirección IP, la fecha y la hora, la página solicitada y el tipo de navegador. Estos registros técnicos quedan en manos de Hostinger, la empresa que aloja el sitio y que actúa como encargado del tratamiento. Sirven para que el sitio funcione y para su seguridad, y se conservan durante el plazo que define Hostinger.',
                'La base legal es el interés legítimo en mantener el sitio disponible y seguro (artículo 6.1.f del RGPD). No usamos estos registros para identificar a nadie ni para marketing, y no guardamos copia de ellos.',
            ]],
            ['t' => 'Quién más recibe datos', 'b' => [
                'Nadie más que Hostinger, que aloja el sitio. No vendemos ni cedemos datos. El afinador no carga nada de otras empresas: las fuentes, los iconos y el código vienen del propio sitio.',
                'Los enlaces a las redes sociales y a TOCATU APRENDE llevan a otros sitios, cada uno con su propia política.',
            ]],
            ['t' => 'En la app', 'se' => 'app', 'b' => [
                'La app TOCATU Afinador muestra este mismo afinador y sigue esta política. El permiso de micrófono lo pide el propio dispositivo, y el sonido se sigue analizando solo en él. La descarga y las valoraciones pasan por la tienda (Google Play o App Store), que tiene sus propias normas y su propia política.',
            ]],
            ['t' => 'Tus derechos', 'b' => [
                'Puedes solicitar el acceso, la rectificación, una copia (portabilidad), la limitación o la supresión de tus datos, y oponerte al tratamiento, escribiendo a {email}. Respondemos en un plazo de 30 días. Como el afinador no tiene cuenta, los únicos datos que pueden existir son los registros técnicos del servidor.',
                'Si crees que no se han respetado tus derechos, puedes reclamar ante la CNPD ({cnpd}), la autoridad de protección de datos de Portugal.',
            ]],
            ['t' => 'Cambios en esta política', 'b' => [
                'Si algo cambia, actualizamos esta página y la fecha de arriba.',
            ]],
        ],
    ],
    'ajuda' => [
        'titulo' => 'Ayuda | TOCATU Afinador',
        'h1' => 'Ayuda del afinador',
        'desc' => 'Cómo usar el afinador TOCATU, resolver problemas con el micrófono, afinar de oído y poner el afinador en la pantalla de inicio del móvil.',
        'secoes' => [
            ['t' => 'Empezar en 3 pasos', 'b' => [
                ['ol' => [
                    'Elige el instrumento y la afinación.',
                    'Toca Activar micrófono y permite el acceso.',
                    'Toca una cuerda al aire y sigue la púa: en el lado azul la nota está grave, en el coral está aguda y en el centro se pone verde.',
                ]],
                ['afinador' => true],
            ]],
            ['t' => 'El micrófono no se activa', 'b' => [
                ['ul' => [
                    'Permiso bloqueado: toca el candado o el icono junto a la dirección, permite el micrófono y recarga la página.',
                    'iPhone y iPad: en Ajustes, busca Safari (o el navegador que uses) y permite el Micrófono.',
                    'Android: toca el candado junto a la dirección, luego Permisos, y permite el Micrófono.',
                    'Enlace abierto dentro de Instagram, TikTok o Facebook: el micrófono puede quedar bloqueado. Abre afinador.tocatu.com en Chrome o Safari.',
                    'Otra app usando el micrófono, como una llamada o una grabadora: ciérrala e inténtalo de nuevo.',
                ]],
            ]],
            ['t' => 'El afinador no reconoce la nota', 'b' => [
                ['ul' => [
                    'Acerca el dispositivo al instrumento y toca una cuerda cada vez.',
                    'Deja sonar la nota uno o dos segundos.',
                    'En un lugar ruidoso o con zumbido de aparatos eléctricos, aléjate de la fuente del ruido.',
                    'Los micrófonos de auriculares Bluetooth suelen dar problemas. Mejor usa el micrófono del propio dispositivo.',
                    'Cuerda muy grave que el móvil no capta: elige la cuerda en la pantalla y toca el armónico del traste 12.',
                ]],
            ]],
            ['t' => 'Afinar de oído', 'b' => [
                'También se puede sin micrófono. Elige una cuerda en el afinador y toca Escuchar la nota. Compara con el sonido de tu cuerda y ajusta hasta que suenen igual. En iPhone, quita el modo silencio para escuchar.',
            ]],
            ['t' => 'Poner el afinador en la pantalla de inicio', 'b' => [
                'El afinador puede quedarse en la pantalla de inicio, como una app, y abrirse sin internet después de la primera visita.',
                ['ul' => [
                    'Android (Chrome): abre el menú de tres puntos y elige Añadir a pantalla de inicio o Instalar aplicación.',
                    'iPhone y iPad (Safari): toca Compartir y luego Añadir a pantalla de inicio.',
                    'Ordenador (Chrome o Edge): haz clic en el icono de instalar, en la barra de direcciones.',
                ]],
            ]],
            ['t' => 'Descarga la app', 'se' => 'app', 'b' => [
                'TOCATU Afinador también tiene app, con el mismo afinador.',
                ['lojas' => true],
            ]],
            ['t' => 'Escríbenos', 'b' => [
                '¿Una duda, un problema o una sugerencia? Escribe a {email}. Ayuda mucho saber qué dispositivo, qué navegador y qué instrumento usas.',
                'Sobre tus datos, consulta la {privacidade}.',
            ]],
        ],
    ],
],

// =====================================================================================================
'en' => [
    'privacidade' => [
        'titulo' => 'Privacy | TOCATU Tuner',
        'h1' => 'Privacy policy',
        'desc' => 'How TOCATU Tuner handles your data: no account, no ads and no trackers. Microphone sound is analysed on your device only.',
        'atualizado' => 'Last updated: 12 November 2026',
        'resumo' => [
            'No account, no ads, and no tracking or analytics tools.',
            'Microphone sound is analysed on your device only. Nothing is recorded or sent.',
            'Your choices are stored on your device only.',
        ],
        'secoes' => [
            ['t' => 'Who is responsible', 'b' => [
                'The controller of your data is {nome}, in Portugal, who runs TOCATU Tuner (afinador.tocatu.com). Contact for any privacy matter: {email}.',
            ]],
            ['t' => 'Microphone', 'b' => [
                'The microphone is only used after you tap Turn on microphone and allow access. Sound is analysed in real time, on the device itself, to recognise the note. Nothing is recorded, stored or sent to the internet.',
                'The microphone turns off when you tap Turn off, when you switch tabs or apps, and after 5 minutes without sound. You can withdraw the permission at any time in your browser or device settings.',
            ]],
            ['t' => 'What is stored on your device', 'b' => [
                ['ul' => [
                    'Preferences: the tuning chosen for each instrument, the A reference and the note names.',
                    'Language: when you pick a language in the menu, that choice is kept in two cookies (tc_lang and tc_var) for one year.',
                    'Offline copy: the tuner pages and files are saved in the browser, so it opens faster and works without a connection.',
                    'Inside an app: a session cookie (tc_app) tells the site the tuner is open in an app, so it can adjust the screen.',
                ]],
                'Preferences and the offline copy never leave the device. The site reads the cookies only to open the page in the right language and layout. To erase everything, clear the site data in your browser.',
            ]],
            ['t' => 'What the server receives', 'b' => [
                'As with any website, when you open a page your browser sends the server your IP address, the date and time, the page requested and the browser type. These technical logs are held by Hostinger, the company that hosts the site and acts as a processor. They are used to keep the site working and secure, and are kept for the period Hostinger defines.',
                'The legal basis is the legitimate interest in keeping the site available and secure (Article 6(1)(f) GDPR). We do not use these logs to identify anyone or for marketing, and we keep no copy of them.',
            ]],
            ['t' => 'Who else receives data', 'b' => [
                'Nobody other than Hostinger, which hosts the site. We do not sell or share data. The tuner loads nothing from other companies: fonts, icons and code come from the site itself.',
                'Links to social networks and to TOCATU APRENDE lead to other sites, each with its own policy.',
            ]],
            ['t' => 'In the app', 'se' => 'app', 'b' => [
                'The TOCATU Tuner app shows this same tuner and follows this policy. The device itself asks for the microphone permission, and sound is still analysed on the device only. Downloads and reviews go through the store (Google Play or the App Store), which has its own rules and policy.',
            ]],
            ['t' => 'Your rights', 'b' => [
                'You can request access, correction, a copy (portability), restriction or deletion of your data, and object to processing, by writing to {email}. We reply within 30 days. Since the tuner has no account, the only data that may exist are the technical logs on the server.',
                'If you feel your rights have not been respected, you can complain to the CNPD ({cnpd}), the Portuguese data protection authority.',
            ]],
            ['t' => 'Changes to this policy', 'b' => [
                'If anything changes, we update this page and the date at the top.',
            ]],
        ],
    ],
    'ajuda' => [
        'titulo' => 'Help | TOCATU Tuner',
        'h1' => 'Tuner help',
        'desc' => 'How to use the TOCATU tuner, fix microphone problems, tune by ear and add the tuner to your phone home screen.',
        'secoes' => [
            ['t' => 'Get started in 3 steps', 'b' => [
                ['ol' => [
                    'Pick your instrument and tuning.',
                    'Tap Turn on microphone and allow access.',
                    'Play an open string and follow the pick: on the blue side the note is low, on the coral side it is high, and in the centre it turns green.',
                ]],
                ['afinador' => true],
            ]],
            ['t' => 'The microphone will not turn on', 'b' => [
                ['ul' => [
                    'Permission blocked: tap the padlock or the icon next to the address, allow the microphone and reload the page.',
                    'iPhone and iPad: in Settings, find Safari (or the browser you use) and allow the Microphone.',
                    'Android: tap the padlock next to the address, then Permissions, and allow the Microphone.',
                    'Link opened inside Instagram, TikTok or Facebook: the microphone may be blocked. Open afinador.tocatu.com in Chrome or Safari.',
                    'Another app using the microphone, such as a call or a recorder: close it and try again.',
                ]],
            ]],
            ['t' => 'The tuner does not recognise the note', 'b' => [
                ['ul' => [
                    'Bring the device closer to the instrument and play one string at a time.',
                    'Let the note ring for a second or two.',
                    'In a noisy room, or one with a hum from electrical equipment, move away from the source of the noise.',
                    'Bluetooth headset microphones often cause trouble. Use the microphone on the device itself.',
                    'A very low string your phone cannot pick up: choose the string on the screen and play the harmonic at fret 12.',
                ]],
            ]],
            ['t' => 'Tune by ear', 'b' => [
                'You can also tune without a microphone. Pick a string in the tuner and tap Hear the note. Compare it with your string and adjust until they sound the same. On iPhone, switch off silent mode to hear it.',
            ]],
            ['t' => 'Add the tuner to your home screen', 'b' => [
                'The tuner can sit on your home screen, like an app, and open without internet after the first visit.',
                ['ul' => [
                    'Android (Chrome): open the three-dot menu and choose Add to Home screen or Install app.',
                    'iPhone and iPad (Safari): tap Share, then Add to Home Screen.',
                    'Computer (Chrome or Edge): click the install icon in the address bar.',
                ]],
            ]],
            ['t' => 'Get the app', 'se' => 'app', 'b' => [
                'TOCATU Tuner is also an app, with the same tuner.',
                ['lojas' => true],
            ]],
            ['t' => 'Contact us', 'b' => [
                'A question, a problem or a suggestion? Write to {email}. It helps a lot to say which device, browser and instrument you use.',
                'For your data, see the {privacidade}.',
            ]],
        ],
    ],
],

];
