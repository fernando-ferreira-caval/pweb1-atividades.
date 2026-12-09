@extends('layouts.app')

@section('titulo', 'Simulação de Custo')

@section('conteudo')
    <h1>Simulação de Viagem — {{ $veiculo->getModelo() }}</h1>

    <p><strong>Tipo:</strong> {{ $veiculo->tipo() }}</p>
    <p><strong>Placa:</strong> {{ $veiculo->getPlaca() }}</p>
    <p><strong>Distância:</strong> {{ $quantidade }} km</p>
    <p><strong>Custo total:</strong> R$ {{ number_format($total, 2, ',', '.') }}</p>

    <a href="{{ route('veiculos.show', $indice) }}">Voltar para detalhes</a>
@endsection