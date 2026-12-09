<?php

namespace App\Http\Controllers;

use App\Domain\Transporte\Veiculo;
use App\Domain\Transporte\Onibus;
use App\Domain\Transporte\Van;
use Illuminate\Http\Request;
use InvalidArgumentException;

class VeiculoController extends Controller
{
    private function criar(array $dados): Veiculo
    {
        return match ($dados['tipo']) {
            'onibus' => new Onibus(
                $dados['placa'],
                $dados['modelo'],
                (int) $dados['capacidade']
            ),
            'van' => new Van(
                $dados['placa'],
                $dados['modelo'],
                (int) $dados['capacidade']
            ),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new Onibus('ABC-1234', 'Mercedes-Benz', 20),
            new Van('DEF-5678', 'Renault Master', 15),
            new Onibus('GHI-9012', 'Volkswagen', 40),
        ];

        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('veiculos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

    public function index()
    {
        return view('veiculos.index', [
            'veiculos' => $this->itens()
        ]);
    }

public function show(int $indice)
{
    $veiculos = $this->itens();

    if (!isset($veiculos[$indice])) {
        abort(404);
    }

    return view('veiculos.show', [
        'veiculo' => $veiculos[$indice]
    ]);
}

public function json()
{
    $dados = array_map(
        fn ($veiculo) => $veiculo->paraArray(),
        $this->itens()
    );

    return response()->json($dados);
}
public function create()
{
    return view('veiculos.create');
}

public function store(Request $request)
{
    $dados = $request->validate([
        'tipo' => 'required|in:onibus,van',
        'placa' => 'required|string|min:3',
        'modelo' => 'required|string|min:3',
        'capacidade' => 'required|integer'
    ]);

    try {
        $veiculo = $this->criar($dados);
    } catch (InvalidArgumentException $e) {
        return back()
            ->withErrors(['capacidade' => $e->getMessage()])
            ->withInput();
    }

    session()->push('veiculos', $dados);

    return redirect()->route('veiculos.index')
        ->with('sucesso', "{$veiculo->getModelo()} cadastrado!");
}
}

public function simular(Request $request, int $indice, float $quantidade = 1)
{
    $veiculo = $this->itens()[$indice] ?? abort(404);
    $total = $veiculo->calcularCusto($quantidade);

    if ($request->query('formato') === 'json') {
        return response()->json([
            'veiculo' => $veiculo->getModelo(),
            'tipo' => $veiculo->tipo(),
            'quantidade' => $quantidade,
            'total' => $total,
        ]);
    }

    return view('veiculos.simular', compact('veiculo', 'indice', 'quantidade', 'total'));
}