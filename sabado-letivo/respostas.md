# Respostas: sábado letivo (28/11/2026)

Nome: _(Fernando Everson Ferreira Cavalcante)_
Tema: _(Tema 14: Transporte Escolar)_

## R02: Classes do domínio

### Saída do tinker
```
(1- = 50.0
2-  30.0
3-   InvalidArgumentException  A capacidade deve ser maior que zero.
)
```

a) Saída colada acima.
b) Tabela de classes preenchida no README.md: _(feito)_
c) _(Porque o Laravel utiliza o autoload do Composer, seguindo o padrão PSR-4, que permite localizar automaticamente os arquivos das classes a partir dos seus namespaces e nomes, sem precisar utilizar require manualmente.)_

## R03: Rotas rápidas

### Saídas
```
( 1- curl -i http://127.0.0.1:8000/status
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 17:59:10 GMT
Content-Type: application/json
Set-Cookie: XSRF-TOKEN=eyJpdiI6Ild1OHZPS3h1REo2d2IrZHhJSTkrUWc9PSIsInZhbHVlIjoiZUVJRDhzZFBmbVRVWjY2bEJhM2NzRlJCTDNVUlBqSnQ2bTlxZVNndWxHZXFxWDI4VkVNeE9MTm9xSE1GRGplWjhJSlR1V2F2M0hvbHhVUzlseXJoNWlSQ1hoWFlRTkltbzE2RFpwMTBETVpQNm04d0NpNzFSelVsNTUvZ21MWmciLCJtYWMiOiIwNTkyNzA0ZDgzMWRjZjk3MGNhZTBjYTM2ZjE2YjE5MTlkMTY0MjFkZTFiYjg4NTk3YzE5ZmM0YTVhY2Y2MzEzIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:10 GMT; Max-Age=7199; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlFqOU52d2lqZUROQkthaHpiV1RxWFE9PSIsInZhbHVlIjoiTVJPM3lWVVlpL3ZnbkFqbHRmMG1mZ2E0UW9PNCtsemh2cW5kais5aUhUUVZTZkkrRTAreEl0MExYSWt2UmJQN1FBWEkvc2VzT2xHeGRUb2R3U0pXdDJKMFFwbExvWWdhZ0JGcVYwbERFRW5mK3Z1WE51dGJyL3pXYll1WkhUMVIiLCJtYWMiOiI4OTQzZTA2ZmY0NjdmM2ViZmUxNWE3MGFkOTM1OTNlYWE3NDQ2YTE3ZmRkMmU0N2NkMGJiY2I0YWQyODdiOTVlIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:10 GMT; Max-Age=7199; path=/; httponly; samesite=lax

{"sistema":"Transporte Escolar","tema":"Tema 14","autor":"Fernando Everson Ferreira Cavalcante","versao":"1.0"}⏎                             

~/D/P/p/sabado-letivo main*
❯ curl -i http://127.0.0.1:8000/simular/10
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 17:59:15 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6InZBVWxNV1RlbVNGREZxME9YV2MwMlE9PSIsInZhbHVlIjoiejQzSnMrK0paUytpZzFGTG5jcUkyemdURFB5dzdzbmkwdW9GL2wvMWtJWHlvNjFxUndqWHdzNmpPWHJ1SlFMSU1XU1BsUmRiaW5lR0Noc1BKR2d5Q2tTa0JOenVSdmFlK2V4NThYYllYYkNlVkhBQktHV1RVMk5xL0EzUDlpemciLCJtYWMiOiI0Yjc5NDI5MzdjNGY4ZmFmYjFlZjcyMTMwZmI3ZGZmZTBhMWMxZjE0YjY5NzRhYWI3YWI3MTRlMjE3OTk1ZGNhIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:15 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImN6YTZPaTBDaVdoYzMrTStKZGhsNlE9PSIsInZhbHVlIjoiNXJyVVFrWGtzUSt3VFdpUFBQK3k1U1FZNWFXVHozOVRzZUhoVGRzaUNsRkNXWHhyMkNtc0gwS0lKT3pXOGx3VVNMZU0xUFE5blJ0N05ybHR1bzlFblpyOXUzYTBaTG5tUjIvQ0xIcDdTT1EzUnNERmJTbjcxSGZyMmNOTEYwTXkiLCJtYWMiOiI3ZTU4YzcwNjYxNmMzNTdmYTk2YjEwYThlMDY4OGNiZTQyYzM1ODI2MWRhMTU3MTI2ZTcwMjBlODFhNGFlMzA5IiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:15 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Uma viagem de 10 km custa R$ 50⏎     
   
   2- curl -i http://127.0.0.1:8000/manutencao
HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 17:59:27 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IndNTS8venVJNTR1d3Z5RFQrVndvdHc9PSIsInZhbHVlIjoiRnBMYnBrWTlYOWl6K1M4dGxOdkROK2d1VkplK0t0WVlaSHFpM25QZWFGd3Y2RHA5ZDdUR1VJMDVrQlg5ZENYZTg4ZnYrWTUrbk5acG1lZWpKUlMvczVnOTQ3R0owYmJyNVdQb3lISVFzQlNsdFlrNUVzRng1QWpDSThab0pNdFMiLCJtYWMiOiI4MTFmYjIxYTYxZWUxMjkyZWY0YzFlYTRkOTRhNTEwN2JlNzFlODUzMjQyY2EyZTkwMTY3MzQxOWVmOTUxM2ZkIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:27 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Ijcya2ZOd2R5L05ScXdpWEZyTjJudnc9PSIsInZhbHVlIjoiWnFTRE5sMWdWSDQ4QjJ0T1IraFRReTUyeEZRd1VwWXBYRHRiU21NRkdDYXBPeXVmV2JsU2xOSndWME41ZE51M1BINW1RTG1iRDVRcGpNUmpXa3lJRXRjeG9EeksrZ2lFN29BdGk4SU5QQkllbzdZV09iY244L1BDZjhUQ2lXZG8iLCJtYWMiOiI4OGJjZjkwYjQ0MGNlNmEyZGI2MzIzNTU2MTZhNDYyYTgxZDM1YWNkNDlhMDYxZmEyMDA4NTA1ZWE0NTMyYWIxIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:27 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Sistema em manutenção⏎        

3- curl -i http://127.0.0.1:8000/inicio
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 17:59:35 GMT
Location: /
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IkgxU0FkLzFwd0JsVDYxTGw3OHF4R3c9PSIsInZhbHVlIjoiRTFVTUtZcUFaUC85MGUyMXJrZ2czQWVNNVQ2QVhQenFiWHdpVXVQZnZ0djgxcE1qWUhHWDB1L3lIcWE3YXhjT0s2aUlJdWJXRnVGTmJjZ3ZSSEFVbURsT21jVmhtaGxCM1g1R2xFSjJpS2pVWk1VbFN5ME94d01QWjY2cjZXRUEiLCJtYWMiOiJiNWNiNjM3Y2ZlMzI0YzVjNWM2Nzg1MTZjYjhlMTIzNTllMzUyMzg4Y2YzNzk4ZGE0YzllZWVjMjhhZmU0MmEzIiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:35 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Ilh4cUprR1FIV2FsOE5CRGdZRDhkc0E9PSIsInZhbHVlIjoiL0piek9jT3poUDgySlZ2dGtuWGlzdHlDMDAraWxtQ1NCSUMrNS9HVlVqR2VVNWw2Z1FqVFdSUWRGVG5CelRtZEtLYlRieGlmNnp2NG5SQSs5TjZOT2VjdFdjNC9peUlZSTNKN1BhbnM5bUFvQTFybGVRdkRmamdrUlNxMVBjNVIiLCJtYWMiOiI0YWRjYTNjZmMwYjdhYjNkZDg4NjBiMDExNTllZjIyYTdhOTE5MmI4MjU5OTNiMGRhYTE2MTdjNTM0ZGFiZTM5IiwidGFnIjoiIn0%3D; expires=Sat, 28 Nov 2026 19:59:35 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />

        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>⏎             

)
```

a) Content-Type do /status: _(Content-Type do /status: application/json — Location do /inicio: /)_
b) _(O status retornado é 404, pois o método where() restringe os valores aceitos pelo parâmetro da rota. Como abc não atende à expressão regular definida, a rota não é reconhecida e a closure não é executada.)_
c) _(Participaram o Model e a lógica de Controller. A classe Onibus representa o Model, pois possui a lógica de negócio responsável pelo cálculo do custo da viagem. A closure exerce a função de Controller, recebendo o parâmetro, criando o objeto e retornando o resultado. A View não foi utilizada, pois o resultado foi retornado diretamente como texto.)_

## R04: Layout, menu e página inicial

a) _(O Blade juntou os arquivos layouts/app.blade.php, partials/menu.blade.php e inicio.blade.php para montar a página inicial.)_
b) _(Porque o método route() gera o endereço a partir do nome da rota. Dessa forma, caso o endereço seja alterado no web.php, não será necessário modificar os links que utilizam o nome da rota.)_

## R05: A lista pelo controller

a) _(Isso acontece devido ao polimorfismo. As classes Onibus e Van herdam o método abstrato calcularCusto() da classe Veiculo, mas cada uma possui sua própria implementação. Dessa forma, a mesma chamada de método realiza cálculos diferentes dependendo da classe do objeto.)_
b) _(A requisição é recebida pela rota definida no web.php, que encaminha a execução para o método index() do VeiculoController. O Controller utiliza as classes do domínio para criar os objetos e os encaminha para a View veiculos.index, que utiliza os objetos para gerar o HTML retornado ao navegador.)_

## R06: Detalhe, abort(404) e fallback

### Saídas
```
(1-  curl -i -s http://127.0.0.1:8000/veiculos/99 |
 grep -Ei '^(HTTP/|Content-Type:)'
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
   
   2-
curl -i -s http://127.0.0.1:8000/qualquer-coisa | grep -Ei '^(HTTP/|Content-Type:)'
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8)
```

a) _(Na requisição /veiculos/99, a rota foi encontrada e o método show() do VeiculoController foi executado. Como não existe um veículo na posição 99, o método abort(404) foi chamado.

Na requisição /qualquer-coisa, nenhuma rota correspondente foi encontrada, fazendo com que o Route::fallback() fosse executado e retornasse a página personalizada com status 404.)_


b) 1-  curl -i -s http://127.0.0.1:8000/veiculos/99 |
 grep -Ei '^(HTTP/|Content-Type:)'
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
   
   2-
curl -i -s http://127.0.0.1:8000/qualquer-coisa | grep -Ei '^(HTTP/|Content-Type:)'
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8

## R07: JSON pelo controller

### Saídas
```
(curl -i http://127.0.0.1:8000/veiculos/json | grep -vi '^Set-Cookie:'
  % Total    % Received % Xferd  Average SpeedTime    Time    Time   Current
                                 Dload  UploadTotal   Spent   Left   Speed
  0      0   0      0   0      0      0      0100    240   0    240   0      0   1065      0100    240   0    240   0      0   1063      0100    240   0    240   0      0   1062      0                            0
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 19:03:36 GMT
Content-Type: application/json

[{"placa":"ABC-1234","modelo":"Mercedes-Benz","capacidade":20,"tipo":"\u00d4nibus"},{"placa":"DEF-5678","modelo":"Renault Master","capacidade":15,"tipo":"Van"},{"placa":"GHI-9012","modelo":"Volkswagen","capacidade":40,"tipo":"\u00d4nibus"}]
)
```

a) curl -i http://127.0.0.1:8000/veiculos/json | grep -vi '^Set-Cookie:'
  % Total    % Received % Xferd  Average SpeedTime    Time    Time   Current
                                 Dload  UploadTotal   Spent   Left   Speed
  0      0   0      0   0      0      0      0100    240   0    240   0      0   1065      0100    240   0    240   0      0   1063      0100    240   0    240   0      0   1062      0                            0
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Sat, 28 Nov 2026 19:03:36 GMT
Content-Type: application/json

[{"placa":"ABC-1234","modelo":"Mercedes-Benz","capacidade":20,"tipo":"\u00d4nibus"},{"placa":"DEF-5678","modelo":"Renault Master","capacidade":15,"tipo":"Van"},{"placa":"GHI-9012","modelo":"Volkswagen","capacidade":40,"tipo":"\u00d4nibus"}]

b) _(Aparece um array contendo três objetos vazios ([{},{},{}]). Isso acontece porque os atributos das classes são privados e não são incluídos na conversão padrão para JSON. O método paraArray() resolve esse problema acessando os atributos privados dentro da classe e retornando seus valores em um array.)_

## R08: Formulário de cadastro

a) Testes:
1. Enviar vazio: _(The tipo field is required. The placa field is required. The modelo field is required. The capacidade field is required.

)_
2. Preço `abc`: _(The capacidade field must be an integer)_
3. Preço `0`: _(A capacidade deve ser maior que zero. _
4. Cadastro certo: _(o que apareceu)_

b) _(A classe Veiculo recusou o cadastro, pois seu construtor verifica se a capacidade é maior que zero. A exceção lançada foi capturada pelo catch do Controller, que utilizou o withErrors() para encaminhar a mensagem ao formulário. A diretiva @error foi responsável por exibir a mensagem na tela.)_

c)
```
(curl -i -X POST http://127.0.0.1:8000/veiculos
 2>/dev/null | head -n 1
HTTP/1.1 419 unknown status


)
```
_(O status 419 ocorre porque a requisição POST foi enviada sem um token CSRF válido. O Laravel utiliza essa proteção para evitar requisições fraudulentas.)_

d) _(A sessão guarda os dados em um array para permitir que sejam armazenados e recuperados sem depender da serialização dos objetos. Como os atributos das classes são privados, uma serialização em JSON não incluiria esses atributos automaticamente. Por isso, o método criar() utiliza os dados da sessão para reconstruir os objetos a cada requisição.

Acrescente a versão do Laravel e o resultado da verificação da configuração de serialização.)_

e) _(O formulário envia uma requisição POST para /veiculos. A rota encaminha os dados para o método store() do VeiculoController, que realiza a validação e cria o objeto. Após a criação, os dados são armazenados na sessão e o Controller retorna um redirecionamento para a listagem. O navegador realiza uma segunda requisição, GET /veiculos, que executa o método index() e retorna a lista atualizada com a mensagem de sucesso. Ao todo, acontecem duas requisições após o clique em Cadastrar.)_

## R10: Testes finais e explicações

### route:list
```
(cole aqui a saída de php artisan route:list --except-vendor)
```

### Caminho de três requisições
1. Closure: _(ex.: GET /simular/2 -> rota (web.php) -> closure -> objeto ProdutoPorPeso -> texto 200)_
2. Controller e view: _(responda aqui)_
3. JSON: _(responda aqui)_

### Perguntas de revisão
1. Qual a diferença entre uma requisição GET e uma POST? Dê um exemplo de cada no seu sistema.
   _(responda aqui)_
2. O que o `declare(strict_types=1);` muda? O que aconteceria ao passar `'12'` (texto) para um parâmetro `float` com ele ligado?
   _(responda aqui)_
3. Por que os atributos das suas classes são `private`? Como a view consegue mostrar o nome do item?
   _(responda aqui)_
4. Qual a diferença entre `{{ $x }}` e `{!! $x !!}` no Blade? Qual é mais seguro e por quê?
   _(responda aqui)_
5. No seu projeto, onde está o Model, a View e o Controller? (Lembre: ainda não usamos banco de dados.)
   _(responda aqui)_
6. O que acontece se uma rota nova for escrita abaixo do `Route::fallback`?
   _(responda aqui)_
7. O que significam os códigos 200, 302, 404, 419 e 503? Em que parte do seu sistema cada um aparece?
   _(responda aqui)_
