@extends('layouts.app')

@section('titulo', 'Cadastrar veículo')

@section('conteudo')

    <h1>Cadastrar veículo</h1>

    <form method="POST" action="{{ route('veiculos.store') }}">

        @csrf

        <p>
            Tipo:
            <select name="tipo">
                <option value="">Selecione</option>

                <option value="onibus" @selected(old('tipo') === 'onibus')>
                    Ônibus
                </option>

                <option value="van" @selected(old('tipo') === 'van')>
                    Van
                </option>
            </select>
        </p>

        @error('tipo')
            <small>{{ $message }}</small>
        @enderror

        <p>
            Placa:
            <input name="placa" value="{{ old('placa') }}">
        </p>

        @error('placa')
            <small>{{ $message }}</small>
        @enderror

        <p>
            Modelo:
            <input name="modelo" value="{{ old('modelo') }}">
        </p>

        @error('modelo')
            <small>{{ $message }}</small>
        @enderror

        <p>
            Capacidade:
            <input name="capacidade" value="{{ old('capacidade') }}">
        </p>

        @error('capacidade')
            <small>{{ $message }}</small>
        @enderror

        <button type="submit">Cadastrar</button>

    </form>

@endsection