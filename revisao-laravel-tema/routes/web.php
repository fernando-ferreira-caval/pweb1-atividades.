<?php

use Illuminate\Support\Facades\Route;
use App\Domain\Transporte\Onibus;
use App\Http\Controllers\VeiculoController;

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Transporte Escolar',
        'tema' => 'Tema 14: Transporte Escolar'
    ]);
})->name('inicio');

Route::get('/sobre', function () {
    return 'Sistema de gerenciamento de transporte escolar.';
});

Route::get('/status', function () {
    return [
        'sistema' => 'Transporte Escolar',
        'tema' => 'Tema 14',
        'autor' => 'Fernando Everson Ferreira Cavalcante',
        'versao' => '1.0'
    ];
});

Route::get('/simular/{quantidade}', function (float $quantidade) {
    $onibus = new Onibus('ABC-1234', 'Mercedes-Benz', 20);

    $custo = $onibus->calcularCusto($quantidade);

    return "Uma viagem de $quantidade km custa R$ $custo";
})->where('quantidade', '[0-9]+(\.[0-9]+)?');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção', 503);
});

Route::redirect('/inicio', '/', 302);

Route::get('/veiculos', [VeiculoController::class, 'index'])
    ->name('veiculos.index');

Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')
    ->name('veiculos.show');

Route::get('/veiculos/json', [VeiculoController::class, 'json'])
    ->name('veiculos.json');

    Route::get('/veiculos/novo', [VeiculoController::class, 'create'])
    ->name('veiculos.create');

Route::post('/veiculos', [VeiculoController::class, 'store'])
    ->name('veiculos.store');

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});
