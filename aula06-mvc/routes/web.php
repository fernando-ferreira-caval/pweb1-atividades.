<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\VeiculoController;
use App\Http\Controllers\RotaController;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');

Route::get('/quem-somos', [PaginaController::class, 'sobre'])->name('sobre');

Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');
Route::get('/veiculos', [VeiculoController::class, 'index'])
    ->name('veiculos.index');

Route::get('/veiculos/create', [VeiculoController::class, 'create'])
    ->name('veiculos.create');

Route::post('/veiculos', [VeiculoController::class, 'store'])
    ->name('veiculos.store');

Route::get('/veiculos/{id}', [VeiculoController::class, 'show'])
    ->whereNumber('id')
    ->name('veiculos.show');


Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});

Route::resource('rotas', RotaController::class);


Route::fallback(function () {
    return response('Essa página não existe no sistema de Transporte Escolar.', 404);
});