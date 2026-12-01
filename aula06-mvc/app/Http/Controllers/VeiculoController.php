<?php

namespace App\Http\Controllers;

use App\Domain\Onibus;
use App\Domain\Van;
use Illuminate\Http\Request;

class VeiculoController extends Controller
{
   private function listarVeiculos(): array
{
    $veiculos = [
        1 => new Onibus('ABC-1234', 'Mercedes-Benz', 40),
        2 => new Van('DEF-5678', 'Fiat Ducato', 15),
        3 => new Van('GHI-9012', 'Renault Master', 16),
        4 => new Onibus('JKL-3456', 'Volkswagen', 45),
    ];

    foreach (session('veiculos_cadastrados', []) as $dados) {
        if ($dados['tipo'] === 'onibus') {
            $veiculos[] = new Onibus(
                $dados['placa'],
                $dados['modelo'],
                (int) $dados['capacidade']
            );
        } else {
            $veiculos[] = new Van(
                $dados['placa'],
                $dados['modelo'],
                (int) $dados['capacidade']
            );
        }
    }

    return $veiculos;
}
    public function index()
    {
        $veiculos = $this->listarVeiculos();

        return view('veiculos.index', ['veiculos' => $veiculos]);
    }

    public function show(int $id)
    {
        $veiculos = $this->listarVeiculos();

        if (!isset($veiculos[$id])) {
            abort(404);
        }

        return view('veiculos.show', [
            'veiculo' => $veiculos[$id]
        ]);
    }

    public function create()
    {
        return view('veiculos.create');
    }
public function store(Request $request)
{
    $dados = $request->validate([
        'modelo' => 'required|string|min:3',
        'placa' => 'required|string|min:7|max:8',
        'capacidade' => 'required|integer|min:1',
        'tipo' => 'required|in:onibus,van',
    ]);

   session()->push('veiculos_cadastrados', $dados);

    return redirect()->route('veiculos.index')
        ->with('sucesso', 'Veículo cadastrado com sucesso!');
}
}