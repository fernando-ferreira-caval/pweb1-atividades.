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

    <a href="{{ route('veiculos.index') }}">Voltar</a>

@endsection