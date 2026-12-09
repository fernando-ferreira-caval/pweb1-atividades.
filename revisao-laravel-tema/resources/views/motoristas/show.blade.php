@extends('layouts.app')

@section('titulo', $motorista['nome'])

@section('conteudo')
    <h1>{{ $motorista['nome'] }}</h1>
    <ul>
        <li><strong>CNH:</strong> {{ $motorista['cnh'] }}</li>
        <li><strong>Categoria:</strong> {{ $motorista['categoria'] }}</li>
        <li><strong>Telefone:</strong> {{ $motorista['telefone'] }}</li>
    </ul>

    <p>
        <a href="{{ route('motoristas.edit', $indice) }}">Editar</a> |
        <a href="{{ route('motoristas.index') }}">Voltar à lista</a>
    </p>
@endsection