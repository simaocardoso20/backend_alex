@extends('layouts.fe_master')

@section('content')
    <h3>Editar Livro</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('books.update') }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="id" value="{{ $book->id }}">

        <div class="mb-3">
            <label class="form-label">Nome do Livro</label>
            <input required name="name" type="text" class="form-control" value="{{ $book->name }}">
            @error('name')
                <div class="text-danger">Nome inválido</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Estimado (€)</label>
            <input required name="estimated_price" type="number" step="0.01" class="form-control" value="{{ $book->estimated_price }}">
            @error('estimated_price')
                <div class="text-danger">Preço estimado inválido</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Pago (€)</label>
            <input name="paid_price" type="number" step="0.01" class="form-control" value="{{ $book->paid_price }}">
            @error('paid_price')
                <div class="text-danger">Preço pago inválido</div>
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
</div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
    <br>
    <a href="{{ route('books.all') }}">Voltar à Lista de Todos os livros</a>
    <br>
    <a href="{{ route('home_name') }}">Home</a>
@endsection
