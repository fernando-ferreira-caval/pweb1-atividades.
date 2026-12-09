@extends('layouts.app')

@section('titulo', 'Detalhes do veículo')

@section('conteudo')

    <h1>{{ $veiculo->getModelo() }}</h1>

    <p>Tipo: {{ $veiculo->tipo() }}</p>

    <p>Placa: {{ $veiculo->getPlaca() }}</p>

    <p>Capacidade: {{ $veiculo->getCapacidade() }}</p>

    <h2>Simulação de custos</h2>

    <ul>
        @foreach ([1, 2, 5] as $distancia)
            <li>
                {{ $distancia }} km:
                R$ {{ number_format($veiculo->calcularCusto($distancia), 2, ',', '.') }}
            </li>
        @endforeach
    </ul>

    <h2>Simular viagem</h2>
<ul>
    @foreach ([5, 10, 25.5] as $qtd)
        <li>
            <a href="{{ route('veiculos.simular', ['indice' => $indice, 'quantidade' => $qtd]) }}">
                Simular {{ $qtd }} km
            </a>
        </li>
    @endforeach
</ul>

    <a href="{{ route('veiculos.index') }}">Voltar</a>

@endsection