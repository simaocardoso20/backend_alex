@extends('layouts.fe_master')

@section('content')
    <h3>Adicionar novos livros</h3>

    <form method="POST" action="{{ route('books.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nome do Livro</label>
            <input required name="name" type="text" class="form-control">
            @error('name')
                Nome Inválido
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Estimado (€)</label>
            <input required name="estimated_price" type="number" step="0.01" class="form-control">
            @error('estimated_price')
                Preço Estimado Inválido
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Pago (€)</label>
            <input name="paid_price" type="number" step="0.01" class="form-control">
            @error('paid_price')
                Preço Pago Inválido
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Oferecer</label>
            <select name="user_id" id="">
                @foreach ($users as $user)
                    {
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                    }
                @endforeach
            </select>
            @error('user_id')
                Responsável Inválido
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Adicionar</button>
    </form>

    <a href="{{ route('home_name') }}">Home</a>
@endsection
