@extends('layouts.app')

@section('titulo', 'Editar Produto')

@section('conteudo')
<div class="card" style="max-width: 760px; margin: 0 auto;">
    <h2 style="color: #38bdf8; margin: 0 0 18px 0;">Editar Produto: {{ $produto->nome }}</h2>

    @if ($errors->any())
        <div style="background: #7f1d1d; color: #fecaca; padding: 12px 14px; border-radius: 6px; margin-bottom: 18px; border: 1px solid #991b1b;">
            <strong>Corrija os erros abaixo antes de continuar:</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 14px;">
            <label for="categoria_id" style="display:block; margin-bottom: 6px; color:#cbd5e1; font-weight:600;">Categoria</label>
            <select name="categoria_id" id="categoria_id" style="width:100%; padding:10px; border-radius:6px; border:1px solid #475569; background:#0f172a; color:#f8fafc;">
                <option value="">Selecione...</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <p style="color:#fca5a5; font-size:0.85rem; margin:6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="sku" style="display:block; margin-bottom: 6px; color:#cbd5e1; font-weight:600;">Código SKU (ex.: PRD-1042)</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku', $produto->sku) }}" style="width:100%; padding:10px; border-radius:6px; border:1px solid #475569; background:#0f172a; color:#f8fafc; box-sizing:border-box;">
            @error('sku')
                <p style="color:#fca5a5; font-size:0.85rem; margin:6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="nome" style="display:block; margin-bottom: 6px; color:#cbd5e1; font-weight:600;">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome', $produto->nome) }}" style="width:100%; padding:10px; border-radius:6px; border:1px solid #475569; background:#0f172a; color:#f8fafc; box-sizing:border-box;">
            @error('nome')
                <p style="color:#fca5a5; font-size:0.85rem; margin:6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div>
                <label for="preco" style="display:block; margin-bottom: 6px; color:#cbd5e1; font-weight:600;">Preço Unitário (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco', $produto->preco) }}" style="width:100%; padding:10px; border-radius:6px; border:1px solid #475569; background:#0f172a; color:#f8fafc; box-sizing:border-box;">
                @error('preco')
                    <p style="color:#fca5a5; font-size:0.85rem; margin:6px 0 0;">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="estoque" style="display:block; margin-bottom: 6px; color:#cbd5e1; font-weight:600;">Estoque</label>
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', $produto->estoque) }}" style="width:100%; padding:10px; border-radius:6px; border:1px solid #475569; background:#0f172a; color:#f8fafc; box-sizing:border-box;">
                @error('estoque')
                    <p style="color:#fca5a5; font-size:0.85rem; margin:6px 0 0;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 18px;">
            <label for="imagem" style="display:block; margin-bottom: 6px; color:#cbd5e1; font-weight:600;">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
            @if($produto->imagem)
                <div style="margin-bottom: 10px;">
                    <span style="color:#94a3b8; font-size:0.85rem;">Imagem atual:</span><br>
                    <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="width: 120px; height: 120px; object-fit: cover; border-radius: 6px; border: 1px solid #334155; margin-top:6px;">
                </div>
            @endif
            <input type="file" name="imagem" id="imagem" style="width:100%; padding:10px; border-radius:6px; border:1px solid #475569; background:#0f172a; color:#f8fafc; box-sizing:border-box;">
            @error('imagem')
                <p style="color:#fca5a5; font-size:0.85rem; margin:6px 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn" style="cursor:pointer;">Atualizar Produto</button>
            <a href="{{ route('produtos.index') }}" class="btn" style="background:#475569;">Cancelar</a>
        </div>
    </form>
</div>
@endsection
