@extends('layouts.app')

@section('titulo', 'Catálogo de Produtos Industriais')

@section('conteudo')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
        <h2 style="color: #38bdf8; margin: 0;">Catálogo de Produtos Industriais</h2>
        <a href="{{ route('produtos.create') }}" class="btn">+ Novo Produto</a>
    </div>

    @if (session('sucesso'))
        <div style="background: #166534; color: #bbf7d0; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-weight: 600;">
            {{ session('sucesso') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Imagem</th>
                <th>SKU</th>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th style="text-align: right;">Ação</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produtos as $produto)
                <tr>
                    <td>
                        @if($produto->imagem)
                            <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 4px; border: 1px solid #334155;">
                        @else
                            <span style="color: #64748b; font-size: 0.8rem;">Sem foto</span>
                        @endif
                    </td>
                    <td><code>{{ $produto->sku }}</code></td>
                    <td><strong>{{ $produto->nome }}</strong></td>
                    <td>{{ $produto->categoria->nome ?? '-' }}</td>
                    <td style="color: #38bdf8; font-weight: bold;">R$ {{ number_format((float)$produto->preco, 2, ',', '.') }}</td>
                    <td>{{ $produto->estoque }} un</td>
                    <td style="text-align: right;">
                        <a href="{{ route('produtos.edit', $produto) }}" class="btn">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center; color: #94a3b8;">Nenhum produto cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $produtos->links() }}
    </div>
</div>
@endsection
