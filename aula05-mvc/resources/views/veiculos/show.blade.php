@extends('layouts.app')

@section('titulo', 'Detalhes do veículo')

@section('conteudo')

<h1>Detalhes do veículo</h1>

<div class="card-veiculo">
    <h2>{{ $veiculo->getModelo() }}</h2>

    <p>Placa: {{ $veiculo->getPlaca() }}</p>
    <p>Capacidade: {{ $veiculo->getCapacidade() }} passageiros</p>
    <p>Tipo: {{ $veiculo->getTipo() }}</p>
</div>

<a class="botao" href="{{ route('veiculos.index') }}">
    Voltar
</a>

@endsection