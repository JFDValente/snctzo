<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>@yield('titulo', 'Gerenciamento') — SNCTZO 2026</title>

        @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
    </head>
    <body class="admin">
        <a class="atalho-conteudo" href="#conteudo">Ir para o conteúdo</a>

        <header class="admin__cabecalho">
            <div class="conteiner admin__cabecalho-conteudo">
                <a class="marca" href="{{ route('admin.inicio') }}">
                    <span class="marca__sigla">SNCTZO</span>
                    <span class="marca__ano">2026</span>
                </a>
                <p class="admin__titulo">Gerenciamento</p>
                <nav aria-label="Navegação administrativa">
                    @if (auth()->user()->podeAcessarModulo('atividades'))
                        <a class="admin__navegacao-link {{ request()->routeIs('admin.atividades.*') ? 'admin__navegacao-link--atual' : '' }}" href="{{ route('admin.atividades.index') }}">Atividades</a>
                        <a class="admin__navegacao-link {{ request()->routeIs('admin.certificados.*') ? 'admin__navegacao-link--atual' : '' }}" href="{{ route('admin.certificados.projetos') }}">Certificados</a>
                    @endif
                    <a class="admin__navegacao-link {{ request()->routeIs('admin.presencas.*') ? 'admin__navegacao-link--atual' : '' }}" href="{{ route('admin.presencas.index') }}">Controle de presença</a>
                </nav>
                <div class="admin__usuario">
                    <span>{{ auth()->user()->name }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button class="botao botao--texto" type="submit">Sair</button>
                    </form>
                </div>
            </div>
        </header>

        <main id="conteudo" class="admin__conteudo">
            @yield('conteudo')
        </main>
    </body>
</html>
