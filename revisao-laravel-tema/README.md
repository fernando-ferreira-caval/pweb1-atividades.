# Revisão Laravel: Transporte Escolar

Programação Web I | Tecnologia em ADS | IFCE Campus Boa Viagem

Nome: Fernando Everson Ferreira Cavalcante  
Tema: Tema 14 — Transporte Escolar

## Apresentação

Este projeto é a continuação do `sabado-letivo`. O sistema utiliza as classes de veículos e as funcionalidades que já existiam no sábado para estudar novas formas de organizar rotas, controllers e resources no Laravel.

## Classes do domínio

| Classe | Função | Cálculo de custo |
|---|---|---|
| `Veiculo` | Classe abstrata com placa, modelo, capacidade e as regras comuns | Define o método abstrato `calcularCusto()` |
| `Onibus` | Representa um veículo do tipo ônibus | Distância × R$ 5,00 |
| `Van` | Representa um veículo do tipo van | Distância × R$ 3,00 |

## Funcionalidades do ponto de partida

- Página inicial com layout e menu compartilhados.
- Listagem de ônibus e vans com custos calculados por polimorfismo.
- Detalhes de um veículo e resposta 404 para índice inexistente.
- Listagem dos veículos em JSON.
- Cadastro com validação, CSRF e armazenamento dos dados na sessão.

## Como executar

Dentro da pasta `revisao-laravel-tema`:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Se o Laravel perguntar se deve criar o banco SQLite, responda `yes`.

Acesse `http://127.0.0.1:8000`.

Para consultar o mapa de rotas sem as rotas internas dos pacotes:

```bash
php artisan route:list --except-vendor
```

Para executar os testes:

```bash
php artisan test
```
