@extends('layouts.app')

@section('titulo', 'Cadastrar rota')

@section('conteudo')

<h1>Cadastrar rota escolar</h1>

<form class="formulario" method="POST" action="{{ route('rotas.store') }}">

    @csrf

    <label for="nome">Nome da rota</label>

    <input id="nome" name="nome" value="{{ old('nome') }}">

    @error('nome')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="veiculo_id">Veículo</label>

    <select id="veiculo_id" name="veiculo_id">
        <option value="">Selecione um veículo</option>

        @foreach ($veiculos as $id => $veiculo)
            <option value="{{ $id }}" @selected(old('veiculo_id') == $id)>
                {{ $veiculo->getModelo() }} - {{ $veiculo->getPlaca() }}
            </option>
        @endforeach
    </select>

    @error('veiculo_id')
        <p class="erro">{{ $message }}</p>
    @enderror

    <button class="botao" type="submit">Cadastrar</button>

    <a class="botao" href="{{ route('rotas.index') }}">
        Voltar
    </a>

</form>

@endsection