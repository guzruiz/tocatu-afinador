<?php
declare(strict_types=1);
// Ligação do afinador com os aplicativos Android e iOS.
//
// Enquanto os campos estiverem vazios, o site não mostra nada de app:
// sem botões de loja, sem faixa do Safari e sem os arquivos de associação.
//
// Quando os apps existirem, preencha aqui e publique o arquivo.
// Nada aqui é segredo: são dados públicos das lojas.
// Para conferir depois de publicar: https://afinador.tocatu.com/api/v1/app

return [
    'android' => [
        // ID do app na Play Store. Exemplo: 'com.tocatu.afinador'
        'pacote' => '',
        // Impressões digitais SHA-256 dos certificados que assinam o app. Pode ter mais de uma.
        // A principal fica no Play Console, em Integridade do app > Assinatura de apps (chave de assinatura do app).
        // Exemplo: ['14:6D:E9:83:C5:73:06:50:D8:EE:B9:95:2F:34:FC:64:16:A0:83:42:E6:1D:BE:A8:8A:04:96:B2:3F:CF:44:E5']
        'sha256' => [],
        // true quando o app já estiver aberto ao público na Play Store (libera o botão no site).
        'publicado' => false,
        // Opcional. Versão mínima que o app deve aceitar, como '1.2.0'. O app lê isso em /api/v1/app.
        'versao_minima' => '',
    ],
    'ios' => [
        // Team ID da conta Apple Developer (10 letras e números). Exemplo: 'ABCDE12345'
        'team_id' => '',
        // Bundle ID do app. Exemplo: 'com.tocatu.afinador'
        'bundle_id' => '',
        // Apple ID do app (só números), em App Store Connect > Informações do app.
        'app_store_id' => '',
        // true quando o app já estiver na App Store (libera o botão e a faixa do Safari).
        'publicado' => false,
        'versao_minima' => '',
    ],

    // Com um app publicado: mostra o bloco "Baixe o app" e a faixa do Safari no iPhone.
    'mostrar_no_site' => true,
    // true: o Chrome do Android oferece o app da Play Store no lugar de "instalar o site".
    'preferir_app' => false,
    // false: dentro dos apps, esconde os convites para o TOCATU APRENDE.
    // Vale conferir as regras de cada loja sobre links para compras fora do app antes de enviar.
    'aulas_no_app' => true,
];
