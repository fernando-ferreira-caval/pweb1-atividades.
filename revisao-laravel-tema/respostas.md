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