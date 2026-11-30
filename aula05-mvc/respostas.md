
## Atividade 01

Foram criadas duas rotas utilizando o método GET.
A rota /sobre retorna um texto diretamente, enquanto
a rota /contato retorna uma view.

### Teste da rota /sobre

```

❯ curl -i http://127.0.0.1:8000/sobre
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 12:57:33 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjNiWm42RlZFT0MwRVVaZGwwTHJNVGc9PSIsInZhbHVlIjoiS0NueHVJd0NGT2J5QnlqVjdHQU5jTGJ0WjV0U2x5YlkwTkJjR0JqZFRvZ1VwSVU3a0NTdmJBVzRFNkozRmYvWXVmVGM4eGRTRWxFeERqMzZvQ2xhVXZCTG1vWU15dForVUU3RkxZWnBzVnZXZFVXeTQ0T2JEZWFjR1RmOXU2V0YiLCJtYWMiOiI5ZjFjZDIzZGFmZjBhM2ZjNmU4OWZhNTc2YzkwMjRmZDk5MmE1Nzc4ZmFlOWRlM2VhMmNkNDUwNDYyZWM1MTE3IiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 14:57:33 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IlNTYUlKdDBFTFRYMU4yQTVMZTFvYWc9PSIsInZhbHVlIjoiUzFkcHZpbldMYWdsZ3R5anVlTkNhbjYxcERhek5WZFBkZTdkZnRRZXBqZUpYcEg3TGF0R21EelFRQlh5Tzdnck5xMFkxREtHeTR3MTNEVTZNYm5uNlF4S3hFSkNic25pVzRGL2x6dFdjV0pPYnBDNDVldllrdlVOdDlUMk1yWEYiLCJtYWMiOiJlODhjMzE3ZTJiYWRjMThhYTY5YmVlOTYzNWEyNDVkNjhiYWIxMzU1N2EyMmM5YjlhYjM2OTdkM2QyMzJhYjMzIiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 14:57:33 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Sistema de Transporte Escolar⏎   
```

### Teste da rota /contato

```
 curl -i http://127.0.0.1:8000/contato
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 12:58:03 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImxmcEd0K2ZwcUc3WkxZSkJ5NDVUamc9PSIsInZhbHVlIjoiRXZyZXNkSU84b0RCdHBueVpkbksvTVN0UXpYYkErUG8zcXpPZlJkbEg1UGtjbmJiTzVCaHR6ZGdBczFEd2dxdHFSN3craTl0a0R4b3ZWTmlIM2pQNCtkRXB0QnBuUlRoZ3dqNUZVNmUwcmQvSm9CZVloNmZkNDFNZWQ1a3hvR2QiLCJtYWMiOiI1Yzk0NjhhZWFjMDFkZGRlN2Q4NjA4Y2ZiZTEwZjhkYTEwZGNlMjYyMmU2ODU5NjM4MzRlZmU1N2NiMjRlY2IwIiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 14:58:03 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6ImQweHVvcDR3SHl3WWUyVkU4ZXBlQVE9PSIsInZhbHVlIjoiSFhnd3lndmxIcDN4WjBZRm0xRG42cG1yS0pHTnJleXdwTXRqQ1hkUjl1ZG16MW0zVEVZb2JyQk16bVlyNVBWRlFodEc5S25mMFRsQU8rdm9uK2VOdVJTWVNOZzlPZnlINXRiTEV5Tjl6OWwrLzZqbE8zODRLdkZIYWUvb2YxalIiLCJtYWMiOiJkOTExNDUzYTVlZDMyNWYzODFkMjFkOTIwZTY0YWQ0ZGE5MzUyN2UwODgxZTg1OTI2YWFkMzZkYmNhOGM3MmRiIiwidGFnIjoiIn0%3D; expires=Mon, 30 Nov 2026 14:58:03 GMT; Max-Age=7200; path=/; httponly; samesite=lax

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato</title>
</head>
<body>
    <h1>Contato</h1>
    <p>Entre em contato com a administração do sistema de transporte escolar.</p>
</body>
</html>⏎         
```

### Saída do route:list

```

❯ php artisan route:list

  GET|HEAD  / ........ routes/web.php:5
  GET|HEAD  contato . routes/web.php:13
  GET|HEAD  sobre .... routes/web.php:9
  GET|HEAD  storage/{path} storage.loc…
  PUT       storage/{path} storage.loc…
  GET|HEAD  up Illuminate\Foundation  …

                     Showing [6] routes


```

### Perguntas

1. Qual é o Content-Type das duas rotas e por que são iguais?

As duas retornam text/html; charset=UTF-8, pois o Laravel
transforma tanto o texto quanto a view em uma resposta HTTP
do tipo HTML.

2. O que significa cada coluna do route:list?

Method: métodos HTTP aceitos pela rota.
URI: caminho utilizado para acessar a rota.
Name: nome atribuído à rota.
Action: função ou método executado pela rota.
Middleware: camadas de processamento da requisição.



## Atividade 02

Foram criadas duas rotas que recebem parâmetros pela URL.
A primeira recebe um identificador numérico obrigatório e
a segunda recebe um nome opcional.

### Teste de /veiculos/7

```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 22:47:08 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IjU5WmpMYjUyVkFhZEsrQXdoL0hiTXc9PSIsInZhbHVlIjoiTVdkNlNtVXk0S1FaSVZjVUQyRnREWEpvWWJ6NEdLSlBYVG5wU1RMdEwwOUVyOFhLcUJYTSttUEJlQU5panNRWHUrc1d4L2NNTzhCamJ0N0puQjNNKzY1aDcybW9YWDZ0SlRLR2E1bGczRElyOW5pTmR5dVppbzBSOVgza1RyYU4iLCJtYWMiOiIwY2U0NTVlMjJhNGQ4MzE1OWM2YmU0NTgxMzNiY2RkYTI5NTEzYjc5ZjQyNmJmN2IzNjkzNzRlNDI2YmQwMzM2IiwidGFnIjoiIn0%3D; expires=Tue, 01 Dec 2026 00:47:08 GMT; Max-Age=7199; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6Im5nNFFEWkZrL25PbFNSN0ppODBlM0E9PSIsInZhbHVlIjoiS2p2KzRNclhONHVudVBUbzhYTUFrbGg0bXRoOVdtL3VCM0ltbERpZ3RxL0Y4Y0ZYdjQ2dncwZUxXbzYvbXFrRGFwWjB1RUNqRDRySkJYTGdCdW5XZEVLeklraGFlTyt0MW9kMjBKOC9jL2tra1hnNytXendNRjFuMTdINFUydnEiLCJtYWMiOiI3YWRlYWQ3NzRhM2VhYjE5MjNiOWZmMzY3ZjA3Y2VlMzVhYjlhNGZhNDEwN2M5OWI3MGY4ZjkyMTdkZDY1YjE5IiwidGFnIjoiIn0%3D; expires=Tue, 01 Dec 2026 00:47:08 GMT; Max-Age=7199; path=/; httponly; samesite=lax

Detalhes do veículo número 7⏎      
```

### Teste de /veiculos/abc

```
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
date: Mon, 30 Nov 2026 22:47:18 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Not Found</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;line-height:1.5}*,:after,:before{box-sizing:border-box;border:0 solid #e2e8f0}a{color:inherit;text-decoration:inherit}code{font-family:Menlo,Monaco,Consolas,Liberation Mono,Courier New,monospace}svg,video{display:block;vertical-align:middle}video{max-width:100%;height:auto}.bg-white{--bg-opacity:1;background-color:#fff;background-color:rgba(255,255,255,var(--bg-opacity))}.bg-gray-100{--bg-opacity:1;background-color:#f7fafc;background-color:rgba(247,250,252,var(--bg-opacity))}.border-gray-200{--border-opacity:1;border-color:#edf2f7;border-color:rgba(237,242,247,var(--border-opacity))}.border-gray-400{--border-opacity:1;border-color:#cbd5e0;border-color:rgba(203,213,224,var(--border-opacity))}.border-t{border-top-width:1px}.border-r{border-right-width:1px}.flex{display:flex}.grid{display:grid}.hidden{display:none}.items-center{align-items:center}.justify-center{justify-content:center}.font-semibold{font-weight:600}.h-5{height:1.25rem}.h-8{height:2rem}.h-16{height:4rem}.text-sm{font-size:.875rem}.text-lg{font-size:1.125rem}.leading-7{line-height:1.75rem}.mx-auto{margin-left:auto;margin-right:auto}.ml-1{margin-left:.25rem}.mt-2{margin-top:.5rem}.mr-2{margin-right:.5rem}.ml-2{margin-left:.5rem}.mt-4{margin-top:1rem}.ml-4{margin-left:1rem}.mt-8{margin-top:2rem}.ml-12{margin-left:3rem}.-mt-px{margin-top:-1px}.max-w-xl{max-width:36rem}.max-w-6xl{max-width:72rem}.min-h-screen{min-height:100vh}.overflow-hidden{overflow:hidden}.p-6{padding:1.5rem}.py-4{padding-top:1rem;padding-bottom:1rem}.px-4{padding-left:1rem;padding-right:1rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.pt-8{padding-top:2rem}.fixed{position:fixed}.relative{position:relative}.top-0{top:0}.right-0{right:0}.shadow{box-shadow:0 1px 3px 0 rgba(0,0,0,.1),0 1px 2px 0 rgba(0,0,0,.06)}.text-center{text-align:center}.text-gray-200{--text-opacity:1;color:#edf2f7;color:rgba(237,242,247,var(--text-opacity))}.text-gray-300{--text-opacity:1;color:#e2e8f0;color:rgba(226,232,240,var(--text-opacity))}.text-gray-400{--text-opacity:1;color:#cbd5e0;color:rgba(203,213,224,var(--text-opacity))}.text-gray-500{--text-opacity:1;color:#a0aec0;color:rgba(160,174,192,var(--text-opacity))}.text-gray-600{--text-opacity:1;color:#718096;color:rgba(113,128,150,var(--text-opacity))}.text-gray-700{--text-opacity:1;color:#4a5568;color:rgba(74,85,104,var(--text-opacity))}.text-gray-900{--text-opacity:1;color:#1a202c;color:rgba(26,32,44,var(--text-opacity))}.uppercase{text-transform:uppercase}.underline{text-decoration:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.tracking-wider{letter-spacing:.05em}.w-5{width:1.25rem}.w-8{width:2rem}.w-auto{width:auto}.grid-cols-1{grid-template-columns:repeat(1,minmax(0,1fr))}@-webkit-keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@-webkit-keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@-webkit-keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@-webkit-keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@keyframes bounce{0%,to{transform:translateY(-25%);-webkit-animation-timing-function:cubic-bezier(.8,0,1,1);animation-timing-function:cubic-bezier(.8,0,1,1)}50%{transform:translateY(0);-webkit-animation-timing-function:cubic-bezier(0,0,.2,1);animation-timing-function:cubic-bezier(0,0,.2,1)}}@media (min-width:640px){.sm\:rounded-lg{border-radius:.5rem}.sm\:block{display:block}.sm\:items-center{align-items:center}.sm\:justify-start{justify-content:flex-start}.sm\:justify-between{justify-content:space-between}.sm\:h-20{height:5rem}.sm\:ml-0{margin-left:0}.sm\:px-6{padding-left:1.5rem;padding-right:1.5rem}.sm\:pt-0{padding-top:0}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width:768px){.md\:border-t-0{border-top-width:0}.md\:border-l{border-left-width:1px}.md\:grid-cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (min-width:1024px){.lg\:px-8{padding-left:2rem;padding-right:2rem}}@media (prefers-color-scheme:dark){.dark\:bg-gray-800{--bg-opacity:1;background-color:#2d3748;background-color:rgba(45,55,72,var(--bg-opacity))}.dark\:bg-gray-900{--bg-opacity:1;background-color:#1a202c;background-color:rgba(26,32,44,var(--bg-opacity))}.dark\:border-gray-700{--border-opacity:1;border-color:#4a5568;border-color:rgba(74,85,104,var(--border-opacity))}.dark\:text-white{--text-opacity:1;color:#fff;color:rgba(255,255,255,var(--text-opacity))}.dark\:text-gray-300 { --text-opacity: 1; color: #e2e8f0; color: rgba(226,232,240,var(--text-opacity)) }}
        </style>

        <style>
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }
        </style>
    </head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        404                    </h1>

                    <div class="ml-4 text-lg text-black">
                        Not Found                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

```

### Teste de /saudacao

```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 22:47:27 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6ImRPTll5SG5zMzZQanllOTNCR2lwZVE9PSIsInZhbHVlIjoiM2kvUDQzcW9hQzM0b1hwWEc3YmpiU2QwWDQ3SHJIWUJ2alZCNTR2ZVZLTUZSd1drUzk1Nko2U0RRTTgyZWxSa1NjMUVEVXBiY2E0RTU4eFFLNDFVUk0ycnN1VzFJQzZsV2FDTzVseEdTYmtCWjBucHc1S2x3UU83bU83aXdFMkwiLCJtYWMiOiIwYmViYzg2MDAzNjZkZDFjYTMzMzc2NjBkYTRhMGI3N2ViOTY4NzNkNWNjZGE1ZDg0YjAyMzgyZjY2MzE4NTFlIiwidGFnIjoiIn0%3D; expires=Tue, 01 Dec 2026 00:47:27 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6IjJDVWJITmgyNFJKdjlkZzREK2hJTXc9PSIsInZhbHVlIjoiVkxUZUNLRHVhc3UxVkZubWJjemZGVUViQTd6eXlRT2tLTVVLRWN3ZURQTUJ0cWJzWkVSR0N2K1RiSUkwZTJZZHJJWXVQcEVvajcyL01CckpQMWVvdmZVN0hhWXVrUFBXNTlWNTJtRHQyNlNIKy9PMDlCYldyQ3hlUVJkdDFwZzYiLCJtYWMiOiJjMzNmNWY2NGRkNzg2MThmYjgyNjI4NWY2MmIzNGMyYzU0YWIzZjY3NjljNTgwYzg1ZjM5NGM1ZjRjZDc0ZTcyIiwidGFnIjoiIn0%3D; expires=Tue, 01 Dec 2026 00:47:27 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Olá, visitante!⏎  
```

### Teste de /saudacao/Ana

```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 22:47:31 GMT
Set-Cookie: XSRF-TOKEN=eyJpdiI6IlpoVkFrWGhHNnBKbDhneVJpZ09BTnc9PSIsInZhbHVlIjoiZHl6cTRmazN2ZEtDTTJaYS9SYjhaeCs5V21tOTZCYjZ1MWJId0V3dmdnNVRjVWVFWVFrZDJGaHl6bzVzL2tMbDFHZXB4Sm4yT3BSeHBwMEdmYXdyQkJwczcraE55MVVXT01RaEM0SnlZYUF0L3dzRGpVZnpCQWpoNEx6QktTaGciLCJtYWMiOiI5NmJhOTIwY2QxOGE1Yjk2YTVhYTAxODM1NGY4M2E0OTc4Yjc0MDI4MTEzZTY3M2FhNDNlMjNlOTY5NTRkOWE3IiwidGFnIjoiIn0%3D; expires=Tue, 01 Dec 2026 00:47:31 GMT; Max-Age=7200; path=/; samesite=lax
Set-Cookie: laravel-session=eyJpdiI6InJvNFpkTW82Zzh0T2RFQUVuTjZvZFE9PSIsInZhbHVlIjoiR2R5TWliYlJUNmp5bStaMjJoWjE0dWtDSTdsZWY3S0NWYUJsZXVYQ3I1YWtadjR4bUdGOE1xVmhBb2ZjWXo2Z3VQWUJBMjRmUmoybUY0UG9TVWNjYjl2Q1ZtOWcyc2ZWeExGNU9GbGc5T1Jlc1lYQlU1UkFmSFJvcDhNeXlKbTAiLCJtYWMiOiJiOGYwOTQxYWViOTg1NzVhNWYxMTYzMDhmMDJkODdhNzg0YWUwZTcxZWNiYTdmM2I1NzIwMzZkNmM1Y2VkOThlIiwidGFnIjoiIn0%3D; expires=Tue, 01 Dec 2026 00:47:31 GMT; Max-Age=7200; path=/; httponly; samesite=lax

Olá, Ana!⏎                                     

```

### Perguntas

1. Por que /veiculos/abc devolve 404? Qual trecho do código causa isso?

Porque o whereNumber('id') restringe o parâmetro a dígitos
numéricos. Como abc não atende à restrição, a rota não
é encontrada.

2. O que o ? em {nome?} muda?

Torna o parâmetro opcional, permitindo acessar a rota
sem informar um nome.

3. O que acontece se retirar o = 'visitante'?

Ocorre um erro, pois a função exige um argumento,
mas nenhum valor foi informado.



## Atividade 03

Foi atribuído um nome à rota sobre, criado um
redirecionamento e uma resposta personalizada para
páginas inexistentes.

### Teste de /inicio

```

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
```

### Teste de /qualquer-coisa

```
Essa página não existe no sistema de Transporte Escolar.⏎    
```

### Alteração da URL

A URL da rota sobre foi alterada para /quem-somos,
mantendo seu nome. O link da página de contato
continuou funcionando sem precisar ser alterado.

### Perguntas

1. Na saída de /inicio, qual é o status e qual
cabeçalho diz para onde ir? Onde vimos isso na Aula 01?

O status é 302 Found e o cabeçalho Location indica
o endereço para onde o usuário será redirecionado.
Isso foi visto no estudo das respostas HTTP e
dos redirecionamentos.

2. Por que o link continuou funcionando depois
que a URL mudou?

Porque o link utiliza o nome da rota, e o Laravel
gera automaticamente a URL associada a esse nome.


## Atividade 04

Foi criada uma rota /mensagem que aceita apenas requisições POST. Foram realizados testes utilizando diferentes métodos HTTP.

### Rotas registradas

```
php artisan route:list --path=mensagem

POST       mensagem ..... routes/web.php:27

Showing [1] routes
```

### GET em /sobre

```
curl -i -H "Accept: application/json" http://127.0.0.1:8000/sobre

HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 23:20:45 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=[omitido]
Set-Cookie: laravel-session=[omitido]

Essa página não existe no sistema de Transporte Escolar.
```

### GET em /inicio

```
curl -i http://127.0.0.1:8000/inicio

HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 23:20:50 GMT
Location: /
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=[omitido]
Set-Cookie: laravel-session=[omitido]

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
</html>
```

### GET em /veiculos/abc

```
curl -i -H "Accept: application/json" http://127.0.0.1:8000/veiculos/abc

HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 23:20:54 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=[omitido]
Set-Cookie: laravel-session=[omitido]

Essa página não existe no sistema de Transporte Escolar.
```

### GET em /mensagem

```
curl -i -H "Accept: application/json" http://127.0.0.1:8000/mensagem

HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 23:20:59 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: XSRF-TOKEN=[omitido]
Set-Cookie: laravel-session=[omitido]

Essa página não existe no sistema de Transporte Escolar.
```

O resultado esperado era 405, pois a rota aceita apenas POST. Porém, foi retornado 404 por conta do fallback criado na atividade anterior.

### POST em /mensagem

```
curl -i -X POST -H "Accept: application/json" http://127.0.0.1:8000/mensagem

HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.5.13
Cache-Control: no-cache, private
Date: Mon, 30 Nov 2026 23:21:04 GMT
Content-Type: application/json
Set-Cookie: laravel-session=[omitido]

{
    "message": "CSRF token mismatch.",
    "exception": "Symfony\\Component\\HttpKernel\\Exception\\HttpException",
    ...
}
```

O rastreamento da exceção foi omitido devido ao tamanho da saída.

### Tabela

| Situação | Status | O que significa |
|---|---|---|
| GET em /sobre | 404 | A URL foi alterada para /quem-somos. |
| GET em /inicio | 302 | Redirecionamento para outra página. |
| GET em /veiculos/abc | 404 | O parâmetro não atende à restrição numérica. |
| GET em /mensagem | 404 | O fallback interceptou a requisição GET. |
| POST em /mensagem pelo curl | 419 | A requisição não possui um token CSRF válido. |

### Perguntas

1. O POST pelo curl devolveu 419. Que proteção é essa? Qual cookie da atividade 02 da aula anterior tem relação com ela?

É a proteção CSRF, que serve para impedir requisições falsificadas feitas por outros sites. O cookie relacionado a essa proteção é o XSRF-TOKEN.

2. Como um formulário da sua própria página consegue passar por essa proteção?

Utilizando a diretiva @csrf, que gera um campo oculto contendo um token. Esse token é enviado junto com os dados do formulário e validado pelo Laravel.



## Atividade 06

Foi criada uma rota que envia uma lista de veículos para uma view, utilizando @forelse para exibir os veículos e @if para destacar aqueles com capacidade superior a 30 passageiros.

### Testes

![Listagem de veículos](prints/atividade06-listagem.png)

![Lista vazia](prints/atividade06-listagem2.png)

![Teste com proteção XSS](prints/atividade06-listagem3.png)

![Teste sem proteção XSS](prints/atividade06-listagem4.png)

### Perguntas

1. Qual a diferença entre {{ }} e {!! !!}? Qual função da Aula 02 o {{ }} usa por baixo?

O {{ }} exibe o conteúdo como texto, evitando que códigos HTML e JavaScript inseridos nos dados sejam interpretados pelo navegador.

O {!! !!} exibe o conteúdo sem aplicar essa proteção, permitindo a execução do código JavaScript utilizado no teste.

A função utilizada internamente é a htmlspecialchars(), através da função e() do Laravel.

2. Por que usar @forelse em vez de @foreach com um @if separado?

Porque o @forelse permite percorrer uma lista e verificar se ela está vazia na mesma estrutura, sem precisar criar uma condição separada.
