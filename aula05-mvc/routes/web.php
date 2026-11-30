<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/quem-somos', function () {
    return view('sobre');
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

Route::get('/veiculos/{id}', function (int $id) {
    return "Detalhes do veículo número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});

Route::fallback(function () {
    return response('Essa página não existe no sistema de Transporte Escolar.', 404);

    
});

Route::get('/veiculos', function () {
    $veiculos = [
        ['modelo' => 'Mercedes-Benz', 'placa' => 'ABC-1234', 'capacidade' => 40],
        ['modelo' => 'Fiat Ducato', 'placa' => 'DEF-5678', 'capacidade' => 15],
        ['modelo' => 'Renault Master', 'placa' => 'GHI-9012', 'capacidade' => 16],
    ];

    return view('veiculos.index', ['veiculos' => $veiculos]);
})->name('veiculos.index');