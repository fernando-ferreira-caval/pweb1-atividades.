@extends('layouts.app')

@section('titulo', 'Veículos')

@section('conteudo')

<h1>Veículos cadastrados</h1>

<table>
    <thead>
        <tr>
            <th>Modelo</th>
            <th>Placa</th>
            <th>Capacidade</th>
            <th>Classificação</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($veiculos as $veiculo)
            <tr>
                <td>{{ $veiculo['modelo'] }}</td>
                <td>{{ $veiculo['placa'] }}</td>
                <td>{{ $veiculo['capacidade'] }}</td>
                <td>
                    @if ($veiculo['capacidade'] > 30)
                        Alta capacidade
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Nenhum veículo cadastrado.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection