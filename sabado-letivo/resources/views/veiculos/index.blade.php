@extends('layouts.app')

@section('titulo', 'Veículos')

@section('conteudo')

    <h1>Veículos cadastrados</h1>

    <ul>
        @forelse ($veiculos as $indice => $veiculo)
            <li>
                <a href="{{ route('veiculos.show', $indice) }}">
    {{ $veiculo->getModelo() }}
</a>
                ({{ $veiculo->tipo() }})

                <p>Placa: {{ $veiculo->getPlaca() }}</p>

                <p>Capacidade: {{ $veiculo->getCapacidade() }}</p>

                <p>
                    Custo para 10 km:
                    R$ {{ number_format($veiculo->calcularCusto(10), 2, ',', '.') }}
                </p>
            </li>
        @empty
            <li>Nenhum veículo cadastrado.</li>
        @endforelse
    </ul>

@endsection