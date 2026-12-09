# Respostas: Revisão — Evoluindo o projeto do sábado

Nome: _(Fernando Everson Ferreira Cavalcante)_
Tema: _(Tema 14: Transporte Escolar)_

---

## Tarefa 01: O ponto de partida

a) Por que não copiar o `vendor` e o `.env`? O que fazem o `composer install` e o `key:generate`?

* **`vendor` e `composer install`:** A pasta `vendor` guarda milhares de arquivos de dependências do PHP/Laravel e não deve ser versionada nem copiada manualmente; o `composer install` lê o `composer.lock` e baixa as dependências nas versões exatas do projeto.
* **`.env` e `php artisan key:generate`:** O `.env` guarda configurações locais e sensíveis (como a chave de criptografia e o banco de dados de cada máquina). Ao copiar do `.env.example`, o `APP_KEY` vem vazio; o `php artisan key:generate` gera uma nova chave única usada pelo Laravel para criptografar sessões, cookies e tokens CSRF.

b) Pelo `rotas-antes.txt`: quantas rotas o projeto tem? Quais são atendidas por closure e quais por controller?

O projeto possui **12 rotas**:
* **Atendidas por Closure / Redirecionamento (7 rotas):** `/` (`inicio`), `/inicio` (RedirectController), `/manutencao`, `/simular/{quantidade}`, `/sobre`, `/status` e `{fallbackPlaceholder}` (`Route::fallback`).
* **Atendidas por Controller (5 rotas):** `/veiculos` (`VeiculoController@index`), `POST /veiculos` (`VeiculoController@store`), `/veiculos/json` (`VeiculoController@json`), `/veiculos/novo` (`VeiculoController@create`) e `/veiculos/{indice}` (`VeiculoController@show`).

c) Se você precisou terminar algo do sábado, diga o quê.

Não foi necessário terminar nenhuma pendência; todas as funcionalidades do sábado letivo (listagem, detalhe e cadastro de veículos) já estavam funcionando corretamente.

---

## Tarefa 02: Lendo o mapa de rotas

### Saídas
```text
(php artisan route:list --except-vendor --method=POST
php artisan route:list --except-vendor --name=veiculos
php artisan route:list --except-vendor --path=veiculos
php artisan route:list --except-vendor -v

  ANY        inicio .................................................... Illuminate\Routing › RedirectController
  POST       veiculos ................................................. veiculos.store › VeiculoController@store

                                                                                              Showing [2] routes


  GET|HEAD   veiculos ................................................. veiculos.index › VeiculoController@index
  POST       veiculos ................................................. veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json .............................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo .......................................... veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} .......................................... veiculos.show › VeiculoController@show

                                                                                              Showing [5] routes


  GET|HEAD   veiculos ................................................. veiculos.index › VeiculoController@index
  POST       veiculos ................................................. veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/json .............................................. veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/novo .......................................... veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/{indice} .......................................... veiculos.show › VeiculoController@show

                                                                                              Showing [5] routes


  GET|HEAD   / ....................................................................... inicio › routes/web.php:7
             ⇂ web
  ANY        inicio .................................................... Illuminate\Routing › RedirectController
             ⇂ web
  GET|HEAD   manutencao ...................................................................... routes/web.php:35
             ⇂ web
  GET|HEAD   simular/{quantidade} ............................................................ routes/web.php:27
             ⇂ web
  GET|HEAD   sobre ........................................................................... routes/web.php:14
             ⇂ web
  GET|HEAD   status .......................................................................... routes/web.php:18
             ⇂ web
  GET|HEAD   veiculos ................................................. veiculos.index › VeiculoController@index
             ⇂ web
  POST       veiculos ................................................. veiculos.store › VeiculoController@store
             ⇂ web
  GET|HEAD   veiculos/json .............................................. veiculos.json › VeiculoController@json
             ⇂ web
  GET|HEAD   veiculos/novo .......................................... veiculos.create › VeiculoController@create
             ⇂ web
  GET|HEAD   veiculos/{indice} .......................................... veiculos.show › VeiculoController@show
             ⇂ web
  GET|HEAD   {fallbackPlaceholder} ........................................................... routes/web.php:48
             ⇂ web

                                                                  )


Qual a diferença entre --name e --path? Dê um exemplo da sua saída em que os dois filtros dão resultados diferentes (ou explique por que deram o mesmo).

Diferença: --path filtra pelo endereço da URL (URI) acessado no navegador, enquanto --name filtra pelo nome interno atribuído à rota com ->name(...).

Como olhar na sua saída: Compare as duas listas geradas. Se alguma rota sua tem URL começando com veiculos/..., mas ainda não recebeu ->name('veiculos....') no sábado letivo (por exemplo, /veiculos/json ou /veiculos/novo sem nome definido), ela aparece no --path=veiculos, mas fica de fora do --name=veiculos. Se todas as suas rotas de /veiculos já tiverem nomes começando com veiculos., as duas listas sairão idênticas — basta apontar isso usando os nomes/URLs reais que apareceram para você.

c) No -v, qual middleware aparece nas suas rotas? Que três coisas que você já usou dependem dele? (Pista: sábado, R08.)

Middleware: Aparece o grupo de middleware web (que internamente ativa EncryptCookies, StartSession, ShareErrorsFromSession, VerifyCsrfToken, entre outros).

Três recursos que dependem dele:

Sessão (session()): usada no R08 do sábado para armazenar e ler a lista de veículos cadastrados temporariamente.

Proteção CSRF (@csrf): usada no formulário POST de cadastro para validar o token da sessão e evitar o erro 419 Page Expired.

Mensagens flash (with('sucesso', ...) / session('sucesso')) e erros de validação ($errors / old()): usadas ao redirecionar após o envio de um formulário.



## Tarefa 03: Lendo o mapa de rotas

### Saídas


a)  curl -I http://127.0.0.1:8000/frota
HTTP/1.1 301 Moved Permanently
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Date: Wed, 09 Dec 2026 12:48:26 GMT
Location: /veiculos
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6InlWMDRWVW1sajhyY083cDE0Z0RmbFE9PSIsInZhbHVlIjoiWDBlK3dUbmJzc250aS9XL09vL3NqMEEvNnl6a2tmd2h4NkdYRDRSdGdWVitiM0tYK1IwN242Qk9GZVNIRGdrdXZyV2M2d09PZ1g1R0h4QUttREFrKzVGaVFGTVhsY0hORnhSK1F4amtPNzBQM3FQNXpZNklZaUpabldNL29KYmsiLCJtYWMiOiI2NTlhN2I1M2RmYzBhNDM4NjMwZGY2ODQ0ZDhmY2QxZmRkNjZiN2E3ZTY4OWU4ZjFjZTk5Y2YwZDNjZjcwZWE1IiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 14:48:26 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IkttQjJ2UDEvalZ2ZUpXRmQ4M2MzTGc9PSIsInZhbHVlIjoic1FjVG1xWjlmZ0JDRkgwVkVVN3d2TmZzbTJrOGtNSXozcC80VGczYWZSbnNEcjRRNkNmNlZqRFg5aUFYc3c3b1ovRVZLeTh6N2x1UnBNaHZvVnB6N2R0c1ZRMFZJZFhXT0pHOTIrUWxJTjdUQjMvaUZwM0puTlo4SjgwS0RpblgiLCJtYWMiOiI4YWMyNTZjN2EzNzgzNzg0MjFmOTUzNjE5OTllODhjMTZhNzc4YjQwYzljYzcyZjZhZjg5MGViZGYzYTRkMWMwIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 14:48:26 GMT; Max-Age=7200; path=/; httponly; samesite=lax



curl -I http://127.0.0.1:8000/inicio
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 12:49:06 GMT
Location: /
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjMvTFlHSHRhajVXaTFiS0dLYURYcHc9PSIsInZhbHVlIjoiZmppRGdIOEdPWXQ5YXpaNitORWI5SmNjS0ZrQmNwMi9oUTViNEJJb0hWUWpONEFxWUR1Z1gyYjZEMUgyNFozSk1UZ2x6WVJiNzNaVU50UnRHU0RibURGMnE2aWtQYm9MV3JYVEFKL2NrQThRRVBZQzNOTnE4Szl3bWdtRDVSa2siLCJtYWMiOiJiZDc3Yjc0MjZiODM3ZDE2NGVlYTYwODI1NTQ3ZTlkYjk0MzUzYTIzODZjNTJkOGEyYzJhMmExMzc3ZmEzNDUzIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 14:49:06 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImIwdWw3b1YxdHcxV2NqL0N3c0I1TXc9PSIsInZhbHVlIjoiMDVsdmpVdjU1bC95TjVjSHBkNnVFeFc2c1haWjgyL2l1V0MzSnprOU0rdEVFQ01BNjZvaUJIMjZFK1puQXN0SGdRRlBMK1NqS05uUndCOSs5SE1oS2NabFVrcDMwWnhPREI5d0h4MTNmVzFCZjU4WXZ4Y1ptUzhXT1dTbmdEZmIiLCJtYWMiOiIyNGY2OWQ3OGNlZTAwN2U5NGVhZWUxNWQxOGU3ZWNjZThiMjQ0YjQzYTE4ZmQ2YjYwNzk3OTk3YzJmNzE5YWI2IiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 14:49:06 GMT; Max-Age=7200; path=/; httponly; samesite=lax


Diferença entre 301 e 302: O 302 Found indica um redirecionamento temporário (o endereço original continua válido e os navegadores/buscadores devem continuar consultando ele). O 301 Moved Permanently indica que o endereço mudou definitivamente para o novo destino, permitindo que navegadores e mecanismos de busca atualizem seus caches e índices.

Por que merece 301: Porque a URL antiga (/frota ou /catalogo) foi descontinuada em definitivo após a reorganização das rotas para /veiculos.

b) curl -i http://127.0.0.1:8000/manutencao
HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 12:49:40 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=eyJpdiI6IlV3MVEzK2hPVHEvT2lScjRYeGtLTVE9PSIsInZhbHVlIjoiZjFjTkpGVDEyelRDblpmV2FoSVdPWHhZSUsySHRFNm1KcE1CazlxYktMeHJBYmlPWjd1UGxxanArYnhobTNySU9CL3EzNGtscGdmRE9ZTUsrK1JhNGVMMytycFZEVUZLQWRjamZhMHBNSGxlei90QmNRbHJ1V1hHUjA4TGl2VlIiLCJtYWMiOiI3YWM0MmYyNDQzZDU4OWRjNDk0ZDQ2MjRkMDM2ZDc4NTNkMTQ5YjQxNzhhNmRhODgwMzc0M2Y2NTFlZTU0ODNjIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 14:49:40 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IjlIejlBTEFQV0hIZUR5VFVsYUQ2Znc9PSIsInZhbHVlIjoiZ2NrRDBHNXVEdW1PSFpualRSOVVPOEgrTFE0UDRoZXE0cGlkUTVoVFAzaC9sNklWblZHZThFdVZtSXY0MXFvdmZxR3ZtQ2JaR1RnZGNtSm9hYkQ0WUFNQW1Pam5qZWc1Zll5RnVLMUJWVGxLOFFiU0IzSFNkdThXL2xrTzhPVjQiLCJtYWMiOiJlOWRjMGNkMGRiNGNhMjJkMzllNWNkN2NhYmRkOTJhNjk4Y2UzZGZhYWRmMDVkYWYwNmMxNmQ5NzkwNDM5MWYxIiwidGFnIjoiIn0%3D; expires=Wed, 09 Dec 2026 14:49:40 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Sistema em Manutenção</title>
</head>
<body>
    <h1>Sistema em manutenção</h1>
    <p>Estamos realizando melhorias no sistema de Transporte Escolar. Tente novamente em instantes.</p>
</body>

Content-Type: text/html; charset=utf-8.

O que mudou em relação ao sábado: No sábado letivo, a rota usava uma closure com response('Sistema em manutenção', 503) retornando apenas texto puro; agora o Route::view entrega um documento HTML completo renderizado pelo Blade, mantendo o status 503 sem precisar escrever uma função anônima.

c) Quando usar Route::view e quando é preciso um controller?

Usa-se Route::view para páginas estáticas ou informativas simples que apenas exibem uma view (com ou sem dados fixos e código HTTP específico), sem lógica de negócio.

Usa-se um Controller quando a rota precisa processar regras de negócio, ler/gravar dados na sessão ou banco de dados, validar requisições ou tomar decisões dinâmicas antes de escolher a resposta.

## Tarefa 04: Uma rota, vários verbos

### Saídas
```text
$ curl -i -s -X DELETE [http://127.0.0.1:8000/contato](http://127.0.0.1:8000/contato) | head -n 1
HTTP/1.1 405 Method Not Allowed

$ curl -i -s -X POST [http://127.0.0.1:8000/contato](http://127.0.0.1:8000/contato) | head -n 1
HTTP/1.1 419 unknown status

$ curl -i -s "[http://127.0.0.1:8000/eco?x=1](http://127.0.0.1:8000/eco?x=1)" | grep -vi '^Set-Cookie:'
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Wed, 09 Dec 2026 13:42:14 GMT
Content-Type: application/json

{"verbo":"GET","dados":{"x":"1"}}

$ curl -i -s -X PUT [http://127.0.0.1:8000/eco](http://127.0.0.1:8000/eco) | head -n 1
HTTP/1.1 419 unknown status

a) No navegador: o envio vazio e um envio certo no /contato. Pelo terminal: curl.exe -i -X DELETE e curl.exe -i -X POST no /contato (primeira linha de cada).

No navegador: Ao enviar o formulário vazio (ou com menos de 10 caracteres), o formulário recarrega exibindo o erro de validação da regra required|min:10 abaixo do campo. Ao enviar uma mensagem válida (com 10 caracteres ou mais), o sistema redireciona de volta e exibe a mensagem de sucesso "Mensagem recebida!".

No terminal:

DELETE /contato: HTTP/1.1 405 Method Not Allowed

POST /contato: HTTP/1.1 419 unknown status

b) curl.exe -i "http://127.0.0.1:8000/eco?x=1" e curl.exe -i -X PUT http://127.0.0.1:8000/eco. Se o any aceita todos os verbos, por que o PUT não chegou à closure?

Embora o Route::any aceite qualquer verbo HTTP no roteador, todas as rotas declaradas em routes/web.php passam pelo grupo de middleware web, que inclui a proteção VerifyCsrfToken. O Laravel exige um token CSRF válido em requisições que alteram estado (POST, PUT, PATCH, DELETE). Como a requisição PUT via curl foi enviada sem token CSRF, o middleware interceptou e bloqueou a requisição com o código 419 antes mesmo de chegar à closure.

c) Por que o DELETE no /contato deu um código e o POST pelo curl deu outro?

O DELETE retornou 405 Method Not Allowed porque a rota /contato foi registrada com Route::match(['get', 'post'], ...), aceitando apenas GET e POST; o próprio roteador recusou o método DELETE antes dos middlewares de sessão/CSRF.

Já o POST é um verbo aceito pela rota, então ele passou pelo roteamento, mas foi bloqueado logo em seguida pelo middleware de segurança CSRF com 419 por não conter um token @csrf válido.


## Tarefa 05: Parâmetros para o controller

### a) Saídas das requisições

* **`curl -i http://127.0.0.1:8000/veiculos/0/simular | head -n 5`**
```http
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=UTF-8
curl -i http://127.0.0.1:8000/veiculos/0/simular/2.5 | head -n 5HTTPHTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=UTF-8
curl -i "http://127.0.0.1:8000/veiculos/0/simular/2.5?formato=json"HTTPHTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: application/json

{"veiculo":"Mercedes-Benz","tipo":"Ônibus","quantidade":2.5,"total":12.5}
curl -i http://127.0.0.1:8000/veiculos/99/simular/2 | head -n 5HTTPHTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=UTF-8

b) Como cada pedaço da URL chega ao método e de onde vem o RequestO roteador lê a URI /veiculos/{indice}/simular/{quantidade?} e extrai cada segmento dinâmico na ordem em que aparece: o primeiro valor (0) é validado por ->whereNumber('indice') e convertido para int $indice; o segundo valor (2.5) é validado pela expressão regular [0-9]+(\.[0-9]+)? e convertido para float $quantidade (assumindo o valor padrão 1 quando omitido na URL).Já o parâmetro Request $request não vem da URL: ele é injetado automaticamente pelo Service Container do Laravel por meio do type-hinting na assinatura do método, permitindo ler a query string (?formato=json) através de $request->query('formato').c) O que acontece ao tirar o = 1 do método e acessar /veiculos/0/simularAo remover o valor padrão = 1 da assinatura float $quantidade e acessar /veiculos/0/simular, ocorre o seguinte erro:PlaintextArgumentCountError: Too few arguments to function App\Http\Controllers\VeiculoController::simular(), 2 passed and exactly 3 expected

Explicação: O ? em {quantidade?} diz ao roteador do Laravel que o segundo parâmetro da URL é opcional, então ele passa apenas 2 argumentos para o método ($request e $indice). Sem o = 1 na assinatura PHP, o terceiro parâmetro ($quantidade) continua obrigatório na função, gerando o ArgumentCountError.   

## Tarefa 06: Agrupando as rotas

### a) Saída do `git diff --no-index rotas-t05.txt rotas-t06.txt` e explicação

```diff
diff --git a/rotas-t05.txt b/rotas-t06.txt
--- a/rotas-t05.txt
+++ b/rotas-t06.txt
@@ -1,5 +1,5 @@
 
-  GET|HEAD   / inicio › Closure                
-  GET|POST|HEAD contato contato › Closure                
+  GET|HEAD   / inicio › PaginaController@inicio
+  GET|POST|HEAD contato contato › PaginaController@contato
   ANY        eco ............. routes/web.php:18
Quais linhas mudaram e por quê: Mudaram apenas as linhas das rotas / (inicio) e /contato (contato), que deixaram de ser atendidas por Closure e passaram a apontar para PaginaController@inicio e PaginaController@contato. As rotas de veiculos não apareceram no diff porque o agrupamento com Route::controller, prefix('veiculos') e name('veiculos.') manteve exatamente os mesmos verbos, URLs, métodos e nomes que existiam na Tarefa 05.

b) O que deixou de se repetir no routes/web.php e contagem de linhas
O que deixou de se repetir: Deixaram de se repetir a referência às classes dos controllers (PaginaController::class e VeiculoController::class), o prefixo /veiculos nas URLs e o prefixo veiculos. nos nomes (->name(...)) de cada rota.

Quantidade de linhas do routes/web.php: Antes tinha 113 linhas e agora tem 105 linhas.


## Tarefa 07: Uma área administrativa

### a) Saída de `php artisan route:list --path=admin`

```text
  GET|HEAD   admin admin.painel › AdminController@painel
  GET|HEAD   admin/ajuda ........... admin.ajuda
  POST       admin/limpar admin.limpar › AdminController@limpar

                              Showing [3] routes
b) Fluxo de cadastro, limpeza no painel e listagem
Ao cadastrar dois veículos, eles foram armazenados na sessão (session('veiculos')) e contabilizados no painel /admin junto aos totais por tipo (Ônibus e Vans).

Ao clicar em Limpar cadastros (POST /admin/limpar), o método session()->forget('veiculos') apagou os veículos adicionados na sessão e redirecionou de volta ao /admin com a mensagem de confirmação (Cadastros apagados.).

Ao abrir /veiculos novamente, apenas os 3 veículos fixos iniciais permaneceram na listagem.

c) O que muda se tirar o ponto de name('admin.') e onde o sistema quebra
Sem o ponto final (name('admin')), o Laravel concatena o prefixo diretamente aos nomes internos, registrando adminpainel, adminajuda e adminlimpar em vez de admin.painel, admin.ajuda e admin.limpar.

O sistema quebra imediatamente na renderização do menu (partials/menu.blade.php), pois route('admin.painel') lança uma RouteNotFoundException: Route [admin.painel] not defined.

## Tarefa 08: Do grupo ao `Route::resource`

### a) Saída de `php artisan route:list --name=veiculos`

```text
  GET|HEAD   veiculos veiculos.index › VeiculoController@index
  POST       veiculos veiculos.store › VeiculoController@store
  GET|HEAD   veiculos/create veiculos.create › VeiculoController@create
  GET|HEAD   veiculos/json veiculos.json › VeiculoController@json
  GET|HEAD   veiculos/{indice} veiculos.show › VeiculoController@show
  GET|HEAD   veiculos/{indice}/simular/{quantidade?} veiculos.simular › VeiculoController@simular

                              Showing [6] routes
b) Status HTTP e cabeçalhos dos testes com curl -I
curl -I http://127.0.0.1:8000/veiculos/novo: Retornou HTTP/1.1 301 Moved Permanently com o cabeçalho Location: /veiculos/create, redirecionando a URL legada diretamente para a rota padrão de criação do Route::resource.

curl -I http://127.0.0.1:8000/veiculos/abc: Retornou HTTP/1.1 404 Not Found, pois o Route::pattern('indice', '[0-9]+') definido no AppServiceProvider restringe {indice} apenas a números, fazendo com que /veiculos/abc caia na rota fallback.

c) Por que o grupo com json e simular deve vir ANTES do Route::resource
Porque o Route::resource registra a rota dinâmica GET /veiculos/{indice} (veiculos.show). Se o resource viesse primeiro e não houvesse restrição numérica em {indice}, uma requisição para GET /veiculos/json seria capturada pelo parâmetro curinga {indice} com o valor "json", acionando o método show('json') em vez do método json(). Registrar as rotas literais antes das rotas parametrizadas garante prioridade de correspondência.

## Tarefa 09: Um segundo recurso do domínio — Motoristas

### a) Saída de `php artisan route:list --name=motoristas`

```text
  GET|HEAD        motoristas motoristas.index › MotoristaController@index
  POST            motoristas motoristas.store › MotoristaController@store
  GET|HEAD        motoristas/create motoristas.create › MotoristaController@create
  GET|HEAD        motoristas/{indice} motoristas.show › MotoristaController@show
  PUT|PATCH       motoristas/{indice} motoristas.update › MotoristaController@update
  DELETE          motoristas/{indice} motoristas.destroy › MotoristaController@destroy
  GET|HEAD        motoristas/{indice}/edit motoristas.edit › MotoristaController@edit

                              Showing [7] routes
b) Comparação entre os verbos HTTP de veiculos e motoristas
veiculos (4 rotas do resource): Usa apenas GET e POST (index, create, store, show), pois foi declarado com ->only(['index', 'create', 'store', 'show']) e não possui edição nem exclusão.

motoristas (7 rotas do resource): Usa GET, POST, PUT|PATCH e DELETE (index, create, store, show, edit, update, destroy), pois foi declarado como um Route::resource completo sem restrições.

c) Por que os formulários de edit e destroy usam @method('PUT') e @method('DELETE')
Porque formulários HTML nativos suportam exclusivamente os métodos GET e POST no atributo method. Para enviar requisições RESTful PUT/PATCH (atualização) e DELETE (exclusão), o formulário é submetido via POST contendo o campo oculto _method gerado pelas diretivas Blade @method('PUT') e @method('DELETE'), que o Laravel intercepta e roteia para update() e destroy().


## Tarefa 10: Cache de rotas e fechamento

### a) Saída de `php artisan route:cache`, `ls -lh bootstrap/cache/` e `php artisan route:clear`

```text
   INFO  Routes cached successfully.  

total 72K
-rwxr-xr-x 1 fernando fernando 830  9 dez 08:40 packages.php
-rwxr-xr-x 1 fernando fernando 42K  9 dez 19:40 routes-v7.php
-rwxr-xr-x 1 fernando fernando 23K  9 dez 08:40 services.php

   INFO  Route cache cleared successfully.  
Arquivo criado: bootstrap/cache/routes-v7.php (42 KB), contendo o mapa compilado de todas as rotas da aplicação para carregamento rápido em produção.

b) Por que o route:cache só passou depois de limpar rotas duplicadas e por que não manter ativo em desenvolvimento
Conflito de nomes e Closures: O route:cache serializa todas as rotas em um único arquivo PHP e exige que cada rota nomeada tenha um identificador único. Se houvesse duas rotas com o mesmo nome (inicio ou contato, por exemplo), o comando falharia com erro de nome duplicado (Unable to prepare route ... for serialization. Another route has already been assigned name).

Por que limpar em desenvolvimento: Com o cache ativo, o Laravel ignora completamente as alterações feitas em routes/web.php e continua servindo apenas o arquivo compilado bootstrap/cache/routes-v7.php. Por isso, em ambiente de desenvolvimento executamos php artisan route:clear para que novas rotas e ajustes tenham efeito imediato.

c) Saída final de php artisan route:list --except-vendor (27 rotas)
Plaintext
  GET|HEAD        / inicio › PaginaController@inicio
  GET|HEAD        admin admin.painel › AdminController@painel
  GET|HEAD        admin/ajuda ...... admin.ajuda
  POST            admin/limpar admin.limpar › AdminController@limpar
  GET|POST|HEAD   contato contato › PaginaController@contato
  ANY             eco ........ routes/web.php:19
  ANY             frota Illuminate\Routing\RedirectController
  ANY             inicio Illuminate\Routing\RedirectController
  GET|HEAD        manutencao ................... 
  GET|HEAD        motoristas motoristas.index › MotoristaController@index
  POST            motoristas motoristas.store › MotoristaController@store
  GET|HEAD        motoristas/create motoristas.create › MotoristaController@create
  GET|HEAD        motoristas/{indice} motoristas.show › MotoristaController@show
  PUT|PATCH       motoristas/{indice} motoristas.update › MotoristaController@update
  DELETE          motoristas/{indice} motoristas.destroy › MotoristaController@destroy
  GET|HEAD        motoristas/{indice}/edit motoristas.edit › MotoristaController@edit
  GET|HEAD        simular/{quantidade} routes/web.php:32
  GET|HEAD        sobre .................. sobre
  GET|HEAD        status ..... routes/web.php:23
  GET|HEAD        veiculos veiculos.index › VeiculoController@index
  POST            veiculos veiculos.store › VeiculoController@store
  GET|HEAD        veiculos/create veiculos.create › VeiculoController@create
  GET|HEAD        veiculos/json veiculos.json › VeiculoController@json
  ANY             veiculos/novo Illuminate\Routing\RedirectController
  GET|HEAD        veiculos/{indice} veiculos.show › VeiculoController@show
  GET|HEAD        veiculos/{indice}/simular/{quantidade?} veiculos.simular › VeiculoController@simular
  GET|HEAD        {fallbackPlaceholder} routes/web.php:76

                             Showing [27] routes
d) Histórico de commits (git log --oneline)
Plaintext
d4aff00 (HEAD -> main, origin/main, origin/HEAD) feat(revisao-t09): implementa recurso completo de motoristas
b077197 feat(revisao-t07): cria area administrativa com grupo
c159845 feat(revisao-t05): move a simulacao para o controller com dois parametros
e6fc0c6 feat(revisao-t04): cria contato com match e eco com any
a220572 refactor(revisao-t03): usa Route::view e cria redirecionamento 301
e389580 docs(revisao-t02): registra o route:list com filtros
80502f8 chore(revisao-t01): parte do projeto do sa: