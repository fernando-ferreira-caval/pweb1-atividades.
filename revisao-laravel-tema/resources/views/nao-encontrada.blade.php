@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')

    <h1>Erro 404</h1>

    <p>A página solicitada não foi encontrada.</p>

    <a href="{{ route('inicio') }}">
        Voltar para a página inicial
    </a>

@endsection