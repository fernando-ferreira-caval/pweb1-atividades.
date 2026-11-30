<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/quem-somos', function () {
    return 'Sistema de Transporte Escolar';
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/veiculos/{id}', function (int $id) {
    return "Detalhes do veículo número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::fallback(function () {
    return response('Essa página não existe no sistema de Transporte Escolar.', 404);
});