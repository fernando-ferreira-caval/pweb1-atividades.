<?php

namespace App\Http\Controllers;

use App\Domain\Onibus;
use App\Domain\Van;

class VeiculoController extends Controller
{
    private function listarVeiculos(): array
    {
        return [
            1 => new Onibus('ABC-1234', 'Mercedes-Benz', 40),
            2 => new Van('DEF-5678', 'Fiat Ducato', 15),
            3 => new Van('GHI-9012', 'Renault Master', 16),
            4 => new Onibus('JKL-3456', 'Volkswagen', 45),
        ];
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
}