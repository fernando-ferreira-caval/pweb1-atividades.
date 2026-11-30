<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'Sistema de Transporte Escolar';
});

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/veiculos/{id}', function (int $id) {
    return "Detalhes do veículo número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});