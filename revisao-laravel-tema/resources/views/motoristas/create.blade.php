@extends('layouts.app')

@section('titulo', 'Novo Motorista')

@section('conteudo')
    <h1>Cadastrar Motorista</h1>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('motoristas.store') }}">
        @csrf
        <p>Nome: <input type="text" name="nome" value="{{ old('nome') }}" required></p>
        <p>CNH: <input type="text" name="cnh" value="{{ old('cnh') }}" required></p>
        <p>Categoria:
            <select name="categoria">
                <option value="D">D</option>
                <option value="E">E</option>
            </select>
        </p>
        <p>Telefone: <input type="text" name="telefone" value="{{ old('telefone') }}" required></p>
        <button type="submit">Salvar</button>
    </form>

    <p><a href="{{ route('motoristas.index') }}">Voltar</a></p>
@endsection