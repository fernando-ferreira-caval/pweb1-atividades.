@extends('layouts.app')

@section('titulo', 'Ajuda Administrativa')

@section('conteudo')
    <h1>Ajuda — Área Administrativa</h1>
    <p>Use o painel para acompanhar quantos veículos foram adicionados na sessão e limpar os dados de teste.</p>
    <a href="{{ route('admin.painel') }}">Voltar ao painel</a>
@endsection