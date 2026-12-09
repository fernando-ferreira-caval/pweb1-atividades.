@extends('layouts.app')

@section('titulo', 'Editar Motorista')

@section('conteudo')
    <h1>Editar Motorista — {{ $motorista['nome'] }}</h1>

    <form method="POST" action="{{ route('motoristas.update', $indice) }}">
        @csrf
        @method('PUT')
        <p>Nome: <input type="text" name="nome" value="{{ old('nome', $motorista['nome']) }}" required></p>
        <p>CNH: <input type="text" name="cnh" value="{{ old('cnh', $motorista['cnh']) }}" required></p>
        <p>Categoria:
            <select name="categoria">
                <option value="D" @selected($motorista['categoria'] === 'D')>D</option>
                <option value="E" @selected($motorista['categoria'] === 'E')>E</option>
            </select>
        </p>
        <p>Telefone: <input type="text" name="telefone" value="{{ old('telefone', $motorista['telefone']) }}" required></p>
        <button type="submit">Atualizar</button>
    </form>

    <p><a href="{{ route('motoristas.show', $indice) }}">Cancelar</a></p>
@endsection