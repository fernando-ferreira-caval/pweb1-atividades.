@extends('layouts.app')

@section('titulo', 'Veículos')

@section('conteudo')

<h1>Veículos cadastrados</h1>
<a class="botao" href="{{ route('veiculos.create') }}">
    Cadastrar veículo
</a>

<table>
    <thead>
        <tr>
            <th>Modelo</th>
            <th>Placa</th>
            <th>Capacidade</th>
            <th>Tipo</th>
            <th>Classificação</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($veiculos as $id => $veiculo)
            <tr>
                <td>{{ $veiculo->getModelo() }}</td>
                <td>{{ $veiculo->getPlaca() }}</td>
                <td>{{ $veiculo->getCapacidade() }}</td>
                <td>{{ $veiculo->getTipo() }}</td>
                <td>
                    @if ($veiculo->getCapacidade() > 30)
                        Alta capacidade
                    @endif
                </td>
                <td>
                    <a class="botao" href="{{ route('veiculos.show', $id) }}">
                        Detalhes
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Nenhum veículo cadastrado.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection