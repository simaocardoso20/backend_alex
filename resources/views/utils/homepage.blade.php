@extends('layouts.fe_master')


@section('content')
    <h1>Sou a tua HomePage</h1>

    @auth
    <h3>Olá {{Auth::user()->name}}!</h3>
    <h4>O user logado é {{Auth::user()->name}} e o email é {{Auth::user()->email}}</h4>
    @endauth


    <img src="{{ asset('images/laravel.png') }}" alt="">

    <h3>Dados Cesae</h3>
     <ul>
        <li>Nome: {{ $cesaeInfo['name'] }}</li>
        <li>Morada: {{ $cesaeInfo['address'] }}</li>
        <li>Email: {{ $cesaeInfo['email'] }}</li>
    </ul>

    <ul>
        <li><a href="{{ route('hello_route_name') }}">Hello</a></li>
        <li><a href="{{ route('users.add') }}">Adicionar Users</a></li>
        <li><a href="{{ route('users.all') }}">Todos os Users</a></li>
        <li><a href="{{ route('tasks.all') }}">Todas as Tarefas</a></li>
        <li><a href="{{ route('tasks.add') }}">Adicionar Tarefas</a></li>
        <li><a href="{{ route('books.all') }}">Todos os Livros</a></li>
        <li><a href="{{ route('books.add') }}">Adicionar Livros</a></li>


    </ul>

@endsection
