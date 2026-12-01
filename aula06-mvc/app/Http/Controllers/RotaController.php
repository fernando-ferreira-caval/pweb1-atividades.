<?php

namespace App\Http\Controllers;

use App\Domain\Rota;
use App\Domain\Onibus;
use App\Domain\Van;
use Illuminate\Http\Request;

class RotaController extends Controller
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

    private function listarRotas(): array
    {
        $rotas = [];
        $veiculos = $this->listarVeiculos();

        foreach (session('rotas_cadastradas', []) as $id => $dados) {
            $rotas[$id] = new Rota(
                $dados['nome'],
                $veiculos[$dados['veiculo_id']]
            );
        }

        return $rotas;
    }

    public function index()
    {
        return view('rotas.index', [
            'rotas' => $this->listarRotas()
        ]);
    }

    public function create()
    {
        return view('rotas.create', [
            'veiculos' => $this->listarVeiculos()
        ]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|min:3',
            'veiculo_id' => 'required|integer',
        ]);

        $veiculos = $this->listarVeiculos();

        if (!isset($veiculos[$dados['veiculo_id']])) {
            return back()
                ->withErrors(['veiculo_id' => 'Veículo inválido.'])
                ->withInput();
        }

        session()->push('rotas_cadastradas', $dados);

        return redirect()->route('rotas.index')
            ->with('sucesso', 'Rota cadastrada com sucesso!');
    }

    public function show(string $id)
    {
        $rotas = $this->listarRotas();

        if (!isset($rotas[$id])) {
            abort(404);
        }

        return view('rotas.show', [
            'rota' => $rotas[$id]
        ]);
    }

    public function edit(string $id)
    {
        abort(501);
    }

    public function update(Request $request, string $id)
    {
        abort(501);
    }

    public function destroy(string $id)
    {
        $rotas = session('rotas_cadastradas', []);

        if (!isset($rotas[$id])) {
            abort(404);
        }

        unset($rotas[$id]);

        session()->put('rotas_cadastradas', $rotas);

        return redirect()->route('rotas.index')
            ->with('sucesso', 'Rota excluída com sucesso!');
    }
}