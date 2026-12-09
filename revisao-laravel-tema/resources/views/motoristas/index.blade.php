@extends('layouts.app')

@section('titulo', 'Motoristas')

@section('conteudo')
    <h1>Motoristas do Transporte Escolar</h1>

    <p><a href="{{ route('motoristas.create') }}">+ Cadastrar novo motorista</a></p>

    <ul>
        @foreach($motoristas as $i => $m)
            <li>
                <a href="{{ route('motoristas.show', $i) }}">
                    {{ $m['nome'] }} — CNH {{ $m['cnh'] }} (Cat. {{ $m['categoria'] }})
                </a>
                | <a href="{{ route('motoristas.edit', $i) }}">Editar</a>
                | <form method="POST" action="{{ route('motoristas.destroy', $i) }}" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Excluir</button>
                  </form>
            </li>
        @endforeach
    </ul>
@endsection