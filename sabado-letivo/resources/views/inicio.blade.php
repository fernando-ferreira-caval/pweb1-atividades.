@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')
    <h1>{{ $sistema }}</h1>
    <h2>{{ $tema }}</h2>

    <p>Sistema de gerenciamento do transporte escolar.</p>
@endsection