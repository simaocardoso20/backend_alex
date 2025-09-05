@extends('layouts.fe_master')

@section('content')
    <div class="container">
        <h3>Todos os livros</h3>

        @if (session('message'))
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        @endif

        <table class="table table-striped mt-4">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome do Livro</th>
                    <th>Preço Estimado</th>
                    <th>Preço Pago</th>
                    <th>Diferença de Preço</th>
                    <th>Oferecer</th>
                    <th> </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->name }}</td>
                        <td>{{ $book->estimated_price }}€</td>
                        <td>{{ $book->paid_price }}€</td>
                        <td>
                        @php
                            $diferenca = $book->estimated_price - $book->paid_price;
                        @endphp
                        {{ number_format($diferenca, 2, ',', '.') }}€
                    </td>
                        <td>
                            @php
                                $user = $users->firstWhere('id', $book->user_id);
                            @endphp
                            {{ $user ? $user->name : 'Utilizador não encontrado' }}
                        </td>
                        <td>
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-info">Ver / Editar</a>
                            <a href="{{ route('books.delete', $book->id) }}" class="btn btn-sm btn-danger"
                               onclick="return confirm('Tens a certeza que queres apagar este livro?')">Apagar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('home_name') }}">Home</a>
    </div>
@endsection
