# Sábado letivo (28/11/2026): do PHP ao Laravel com apoio de LLM

**Aluno(a):** _(Fernando Everson Ferreira Cavalcante)_
**Tema:** _(Tema 14: Transporte Escolar)_
**Problema que o sistema resolve:** _(O sistema tem como objetivo facilitar o gerenciamento
dos veículos utilizados no transporte escolar,
permitindo a consulta e o cadastro de ônibus e vans.)_
**Versão do Laravel:** _(saída de `Laravel Framework 13.44.1`)_

## Como rodar

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Classes do domínio (R02)

Pasta: `app/Domain/_(Pasta)_`

| Classe | Mãe ou filha | O que o método polimórfico faz nela |
|---|---|---|
| _(Produto)_ | mãe (abstrata) | _(declara `calcularPreco`)_ |
| Onibus| filha |Calcula o custo multiplicando a distância por 5 |
|Van | filha |Calcula o custo multiplicando a distância por 3 |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET | / | inicio | Closure |
| GET | /sobre | — | Closure |
| GET | /status | — | Closure |
| GET | /simular/{quantidade} | — | Closure |
| GET | /manutencao | — | Closure |
| GET | /inicio | — | RedirectController |
| GET | /veiculos | veiculos.index | VeiculoController@index |
| GET | /veiculos/{indice} | veiculos.show | VeiculoController@show |
| GET | /veiculos/json | veiculos.json | VeiculoController@json |
| GET | /veiculos/novo | veiculos.create | VeiculoController@create |
| POST | /veiculos | veiculos.store | VeiculoController@store |
| GET | Endereço inexistente | — | Closure (fallback) |