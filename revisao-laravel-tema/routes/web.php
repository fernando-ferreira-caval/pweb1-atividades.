<?php


use App\Http\Controllers\MotoristaController;
use App\Domain\Transporte\Onibus;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});


Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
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

Route::redirect('/inicio', '/', 302);
Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/frota', '/veiculos');


Route::controller(VeiculoController::class)
    ->prefix('veiculos')
    ->name('veiculos.')
    ->group(function () {
        Route::get('/json', 'json')->name('json');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

Route::permanentRedirect('/veiculos/novo', '/veiculos/create');

Route::resource('veiculos', VeiculoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['veiculos' => 'indice']);

Route::resource('motoristas', MotoristaController::class)
    ->parameters(['motoristas' => 'indice']);
    
Route::prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

// Fallback sempre por último
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});