<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>
</head>
<body>
    <header>
        @include('partials.menu')
    </header>

    <main>

    @if (session('sucesso'))
        <p style="color: green;">
            {{ session('sucesso') }}
        </p>
    @endif

    @yield('conteudo')

</main>

    <footer>
        <p>Fernando Everson Ferreira Cavalcante</p>
    </footer>
</body>
</html>