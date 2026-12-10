# Vitrinum

Este repositório passa a versionar o tema-filho WordPress usado pelo site Vitrinum. A pasta `newstwenty/` contém o código ativo baixado da VPS.

## Stack de produção observada

- WordPress em container Docker, atrás do Nginx.
- Tema-pai Newsup e tema-filho Newstwenty.
- Requisitos declarados pelo tema-filho: WordPress 6.7 ou superior e PHP 7.4 ou superior; testado até WordPress 6.9.
- O tema-filho carrega estilos do Newsup, Bootstrap e Google Fonts (Bricolage Grotesque e DM Sans).
- O conteúdo editorial, as configurações do WordPress e os uploads ficam na instalação WordPress; não são versionados aqui.

A versão exata do tema-pai Newsup e a versão efetiva do WordPress em produção ainda precisam ser registradas. O container usa a tag móvel `wordpress:latest`.

## Estrutura

- `newstwenty/`: tema-filho usado pelo site. `front-page.php` implementa a home editorial; os outros tipos de página usam as templates do tema-pai Newsup, salvo overrides futuros.
- `legacy/ghost/`: cópia arquivada do tema Ghost e da logo antiga.
- `index.html`, `LogoVitrinumQuadrado.jpg` e `vitrinum-538.zip` na raiz: caminhos antigos preservados para compatibilidade. O ZIP é um artefato Ghost legado e não publica o site WordPress atual. A configuração de GitHub Pages está habilitada, por isso o `index.html` e os arquivos da raiz não foram movidos.

Os dois arquivos `front-page.php.bak-*` encontrados no diretório ativo da VPS são cópias históricas, não templates carregados pelo WordPress, e foram excluídos do código versionado. Eles permanecem na VPS e no snapshot local de leitura.

## Desenvolvimento local

Não há etapa de build, npm ou Composer para o tema-filho. Para visualizar alterações:

1. Use uma instalação WordPress isolada de produção.
2. Instale o tema-pai Newsup, que é dependência do tema-filho.
3. Copie `newstwenty/` para `wp-content/themes/newstwenty/` e ative o tema-filho nessa instalação.
4. Valide a home e páginas de artigo, já que os artigos herdam o layout do tema-pai.

Não versione `wp-config.php`, arquivos `.env`, dumps do banco, uploads ou backups. Não altere diretamente a VPS como fluxo de desenvolvimento.

## Empacotamento

Depois de commitar os arquivos desejados, gere um ZIP instalável somente com o tema-filho:

```sh
git archive --format=zip --prefix=newstwenty/ --output=../newstwenty.zip HEAD newstwenty
```

O ZIP não inclui o tema-pai Newsup. A instalação de destino precisa tê-lo disponível.

## Publicação

Este repositório não contém automação de deploy. A produção roda em Docker/Nginx e o tema está instalado dentro do ambiente WordPress. Valide futuras mudanças em staging e confirme o método de atualização do volume/container antes de publicar.
