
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
