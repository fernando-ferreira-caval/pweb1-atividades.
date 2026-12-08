# Respostas: atividade final da revisão Laravel

Nome: Fernando Everson Ferreira Cavalcante  
Tema: Tema 14 — Transporte Escolar

## Tarefa 01: o ponto de partida

O projeto foi copiado de `sabado-letivo` para `revisao-laravel-tema`, sem `vendor`, `node_modules` e `.env`. As dependências foram instaladas, uma nova chave foi gerada e as migrations foram executadas no SQLite.

### Verificação das funcionalidades do sábado

| Teste | Resultado |
|---|---|
| `GET /veiculos` | `200 OK`, com os três veículos fixos |
| `GET /veiculos/0` | `200 OK`, com os detalhes do Mercedes-Benz |
| `GET /veiculos/novo` | `200 OK`, com o formulário de cadastro |
| `GET /veiculos/json` | `200 OK`, com `Content-Type: application/json` |
| Envio vazio do formulário | Mensagens de validação nos quatro campos |
| `POST /veiculos` com dados válidos e CSRF | `302 Found` para `/veiculos` e veículo incluído na listagem da sessão |

### Mapa de rotas

O comando executado foi:

```bash
php artisan route:list --except-vendor > rotas-antes.txt
```

A saída completa está no arquivo `rotas-antes.txt`.

### Perguntas

**a) Por que não copiar o vendor e o .env? O que fazem o composer install e o key:generate?**

O `vendor` contém as dependências instaladas e pode ser recriado a partir do `composer.json` e do `composer.lock`. Não copiar essa pasta evita levar arquivos desnecessários e uma instalação que pode não ser compatível com outro ambiente. O `.env` possui configurações locais, como a chave da aplicação e os dados de conexão, que não devem ser compartilhados no repositório.

O `composer install` instala as versões das dependências registradas no `composer.lock` e recria o `vendor`. O `php artisan key:generate` cria uma chave única no `.env`, usada pelo Laravel em serviços de criptografia, como a proteção dos cookies.

**b) Quantas rotas o projeto tem? Quais são atendidas por closure e quais por controller?**

O mapa inicial tem **12 rotas**.

Seis são atendidas por closures: `/`, `/sobre`, `/status`, `/simular/{quantidade}`, `/manutencao` e o fallback.

Cinco são atendidas pelo `VeiculoController`: `index`, `show`, `json`, `create` e `store`. A rota `/inicio` é atendida pelo `RedirectController`, usado internamente pelo Laravel para o redirecionamento.

**c) Foi necessário terminar algo do sábado?**

Não foi necessário concluir nenhuma funcionalidade do sábado. A lista, o detalhe e o cadastro foram testados e funcionaram. Apenas movi a declaração do `Route::fallback` para o final do `web.php`, seguindo a organização exigida nesta atividade.
