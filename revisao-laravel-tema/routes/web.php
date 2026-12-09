<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;
use App\Domain\Transporte\Onibus;
use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;

Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate(['mensagem' => 'required|min:10']);
        return back()->with('sucesso', 'Mensagem recebida!');
    }

    return view('contato');
})->name('contato');

Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});


Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Transporte Escolar',
        'tema' => 'Tema 14: Transporte Escolar'
    ]);
})->name('inicio');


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


Route::redirect('/inicio', '/', 302);

Route::get('/veiculos', [VeiculoController::class, 'index'])
    ->name('veiculos.index');

Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')
    ->name('veiculos.show');


    Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

Route::controller(VeiculoController::class)
    ->prefix('veiculos')
    ->name('veiculos.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/json', 'json')->name('json');
        Route::get('/novo', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{indice}', 'show')->whereNumber('indice')->name('show');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });




Route::get('/veiculos/json', [VeiculoController::class, 'json'])
    ->name('veiculos.json');

    Route::get('/veiculos/novo', [VeiculoController::class, 'create'])
    ->name('veiculos.create');

Route::post('/veiculos', [VeiculoController::class, 'store'])
    ->name('veiculos.store');


Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/frota', '/veiculos');

Route::get('/veiculos/{indice}/simular/{quantidade?}', [VeiculoController::class, 'simular'])
    ->whereNumber('indice')
    ->where('quantidade', '[0-9]+(\.[0-9]+)?')
    ->name('veiculos.simular');

Route::prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});
