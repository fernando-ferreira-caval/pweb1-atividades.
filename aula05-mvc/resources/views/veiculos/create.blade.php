@extends('layouts.app')

@section('titulo', 'Cadastrar veículo')

@section('conteudo')

<h1>Cadastrar veículo</h1>

<form class="formulario" method="POST" action="{{ route('veiculos.store') }}">

    @csrf

    <label for="modelo">Modelo</label>
    <input id="modelo" name="modelo" value="{{ old('modelo') }}">

    @error('modelo')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="placa">Placa</label>
    <input id="placa" name="placa" value="{{ old('placa') }}">

    @error('placa')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="capacidade">Capacidade</label>
    <input id="capacidade" name="capacidade" value="{{ old('capacidade') }}">

    @error('capacidade')
        <p class="erro">{{ $message }}</p>
    @enderror

    <label for="tipo">Tipo de veículo</label>

    <select id="tipo" name="tipo">
        <option value="">Selecione</option>

        <option value="onibus" @selected(old('tipo') === 'onibus')>
            Ônibus
        </option>

        <option value="van" @selected(old('tipo') === 'van')>
            Van
        </option>
    </select>

    @error('tipo')
        <p class="erro">{{ $message }}</p>
    @enderror

    <button class="botao" type="submit">Cadastrar</button>

    <a class="botao" href="{{ route('veiculos.index') }}">
        Voltar
    </a>

</form>

@endsection