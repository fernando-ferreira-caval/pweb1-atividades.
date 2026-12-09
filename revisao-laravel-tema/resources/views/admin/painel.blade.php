@extends('layouts.app')

@section('titulo', 'Painel Administrativo')

@section('conteudo')
    <h1>Painel Administrativo — Transporte Escolar</h1>

    <p>Total cadastrados na sessão: <strong>{{ count($cadastrados) }}</strong></p>

    <ul>
        <li>Ônibus: {{ $porTipo['onibus'] ?? 0 }}</li>
        <li>Vans: {{ $porTipo['van'] ?? 0 }}</li>
    </ul>

    <form method="POST" action="{{ route('admin.limpar') }}">
        @csrf
        <button type="submit">Limpar cadastros</button>
    </form>

    <p><a href="{{ route('admin.ajuda') }}">Ajuda do painel</a></p>
@endsection