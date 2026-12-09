@extends('layouts.app')

@section('content')
    <h1>Contato — Transporte Escolar</h1>

    @if (session('sucesso'))
        <p style="color: green;"><strong>{{ session('sucesso') }}</strong></p>
    @endif

    <form action="{{ route('contato') }}" method="POST">
        @csrf

        <div>
            <label for="mensagem">Mensagem:</label><br>
            <textarea name="mensagem" id="mensagem" rows="4" cols="40">{{ old('mensagem') }}</textarea>
        </div>

        @error('mensagem')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">Enviar</button>
    </form>
@endsection