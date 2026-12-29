# TOCATU Afinador

Afinador online para violão, guitarra, baixo e outros instrumentos: [afinador.tocatu.com](https://afinador.tocatu.com). Este repositório tem a versão 4.6.

- O som do microfone é analisado no próprio aparelho; nada é gravado nem enviado
- Português, espanhol e inglês
- Instala como app (PWA)
- API pública em `/api/v1`

## Como rodar

Precisa de PHP 8.1 ou mais recente. Não usa banco de dados.

```
php -S localhost:8000
```

## Arquivos

| Arquivo | O que é |
|---|---|
| `assets/nucleo.js` | detecção da nota (sem tela) |
| `assets/afinador.js` | tela do afinador |
| `app/instrumentos.php` | instrumentos e afinações |
| `app/textos.php`, `app/textos-paginas.php` | textos nos três idiomas |
| `app/app.php` | manifest, API e ligação com apps |
| `app/app-config.php` | dados públicos das lojas de apps |

## Licença

O código deste repositório está sob a licença MIT, ver [LICENSE](LICENSE). © TOCATU, um projeto da Torremundi Digital & IA.

As fontes Fredoka e Space Grotesk seguem a SIL Open Font License 1.1.
