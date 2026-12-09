<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MotoristaController extends Controller
{
    private function iniciais(): array
    {
        return [
            ['nome' => 'Carlos Almeida', 'cnh' => '04829103455', 'categoria' => 'D', 'telefone' => '(88) 99911-2233'],
            ['nome' => 'Mariana Costa',  'cnh' => '07291845310', 'categoria' => 'E', 'telefone' => '(88) 99844-5566'],
            ['nome' => 'Roberto Mendes', 'cnh' => '01938475622', 'categoria' => 'D', 'telefone' => '(88) 99777-8899'],
        ];
    }

    private function todos(): array
    {
        return array_merge($this->iniciais(), session('motoristas', []));
    }

    public function index()
    {
        $motoristas = $this->todos();

        return view('motoristas.index', compact('motoristas'));
    }

    public function create()
    {
        return view('motoristas.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome'      => 'required|string|min:3',
            'cnh'       => 'required|string|min:5',
            'categoria' => 'required|in:D,E',
            'telefone'  => 'required|string|min:8',
        ]);

        $cadastrados = session('motoristas', []);
        $cadastrados[] = $dados;
        session(['motoristas' => $cadastrados]);

        return redirect()
            ->route('motoristas.index')
            ->with('sucesso', "Motorista {$dados['nome']} cadastrado!");
    }

    public function show(int $indice)
    {
        $motorista = $this->todos()[$indice] ?? abort(404);

        return view('motoristas.show', compact('motorista', 'indice'));
    }

    public function edit(int $indice)
    {
        $motorista = $this->todos()[$indice] ?? abort(404);

        return view('motoristas.edit', compact('motorista', 'indice'));
    }

    public function update(Request $request, int $indice)
    {
        $todos = $this->todos();
        if (!isset($todos[$indice])) {
            abort(404);
        }

        $dados = $request->validate([
            'nome'      => 'required|string|min:3',
            'cnh'       => 'required|string|min:5',
            'categoria' => 'required|in:D,E',
            'telefone'  => 'required|string|min:8',
        ]);

        $qtdIniciais = count($this->iniciais());
        if ($indice >= $qtdIniciais) {
            $cadastrados = session('motoristas', []);
            $cadastrados[$indice - $qtdIniciais] = $dados;
            session(['motoristas' => $cadastrados]);
        }

        return redirect()
            ->route('motoristas.show', $indice)
            ->with('sucesso', "Motorista {$dados['nome']} atualizado!");
    }

    public function destroy(int $indice)
    {
        $todos = $this->todos();
        if (!isset($todos[$indice])) {
            abort(404);
        }

        $qtdIniciais = count($this->iniciais());
        if ($indice >= $qtdIniciais) {
            $cadastrados = session('motoristas', []);
            array_splice($cadastrados, $indice - $qtdIniciais, 1);
            session(['motoristas' => $cadastrados]);
        }

        return redirect()
            ->route('motoristas.index')
            ->with('sucesso', 'Motorista removido com sucesso!');
    }
}