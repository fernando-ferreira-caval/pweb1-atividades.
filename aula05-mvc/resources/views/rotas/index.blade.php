@extends('layouts.app')

@section('titulo', 'Rotas escolares')

@section('conteudo')

<h1>Rotas escolares cadastradas</h1>

<a class="botao" href="{{ route('rotas.create') }}">
    Cadastrar rota
</a>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Veículo</th>
            <th>Placa</th>
            <th>Capacidade</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($rotas as $id => $rota)
            <tr>
                <td>{{ $rota->getNome() }}</td>
                <td>{{ $rota->getVeiculo()->getModelo() }}</td>
                <td>{{ $rota->getVeiculo()->getPlaca() }}</td>
                <td>{{ $rota->getVeiculo()->getCapacidade() }}</td>
                <td class="acoes">
                    <a class="botao" href="{{ route('rotas.show', $id) }}">
                        Detalhes
                    </a>

                    <form method="POST" action="{{ route('rotas.destroy', $id) }}">
                        @csrf
                        @method('DELETE')

                        <button class="botao excluir" type="submit">
                            Excluir
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Nenhuma rota cadastrada.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection