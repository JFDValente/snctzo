@extends('layouts.admin')

@section('titulo', 'Certificados')

@section('conteudo')
<section class="conteiner admin-pagina">
    <header class="admin-pagina__cabecalho"><h1>Certificados</h1><p>Selecione um projeto ou pessoa para baixar o certificado.</p></header>
    <div class="admin-pagina__acoes">
        <a class="botao {{ $tipo === 'projetos' ? '' : 'botao--secundario' }}" href="{{ route('admin.certificados.projetos') }}">Projetos</a>
        <a class="botao {{ $tipo === 'pessoas' ? '' : 'botao--secundario' }}" href="{{ route('admin.certificados.pessoas') }}">Pessoas</a>
    </div>
    @if ($errors->has('certificado'))<p class="admin-erro-formulario" role="alert">{{ $errors->first('certificado') }}</p>@endif
    <form method="GET" class="admin-pagina__acoes">
        <label for="busca">Buscar {{ $tipo === 'projetos' ? 'projeto' : 'pessoa' }}</label>
        <input id="busca" type="search" name="busca" value="{{ $busca }}">
        <button class="botao" type="submit">Buscar</button>
    </form>
    <div class="admin-tabela-container"><table class="admin-tabela">
        <thead><tr><th scope="col">Nome</th>@if ($tipo === 'pessoas')<th scope="col">Tipo</th>@endif<th scope="col">Certificado</th></tr></thead>
        <tbody>
        @forelse ($registros as $registro)
            <tr><td>{{ $registro->nome }}</td>
                @if ($tipo === 'pessoas')
                    <td>{{ ucfirst($registro->tipo) }}</td>
                    <td>@if ($registro->elegivel)<a href="{{ route('admin.certificados.expositor', [$registro->tipo, $registro->id]) }}">Baixar expositor</a>@else Sem certificado de expositor disponível @endif</td>
                @else
                    <td>@if ($registro->alunos_regulares + $registro->professores_regulares > 0)<a href="{{ route('admin.certificados.apresentacao', $registro) }}">Baixar apresentação</a>@else Sem participantes elegíveis @endif</td>
                @endif
            </tr>
        @empty
            <tr><td colspan="3">Nenhum resultado encontrado.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="admin-paginacao">{{ $registros->links('vendor.pagination.admin') }}</div>
</section>
@endsection
