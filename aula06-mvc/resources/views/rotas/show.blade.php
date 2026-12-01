@extends('layouts.app')

@section('titulo', 'Detalhes da rota')

@section('conteudo')

<h1>Detalhes da rota escolar</h1>

<div class="card-veiculo">
    <h2>{{ $rota->getNome() }}</h2>

    <p>Veículo: {{ $rota->getVeiculo()->getModelo() }}</p>

    <p>Placa: {{ $rota->getVeiculo()->getPlaca() }}</p>

    <p>Tipo: {{ $rota->getVeiculo()->getTipo() }}</p>

    <p>Capacidade: {{ $rota->getVeiculo()->getCapacidade() }} passageiros</p>
</div>

<a class="botao" href="{{ route('rotas.index') }}">
    Voltar
</a>

@endsection