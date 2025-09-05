@extends('layouts.fe_master')


@section('content')
<h1>Olá {{ $myName }} </h1>



    <li><a href="{{ route('hello_route_name') }}">Hello</a></li>

    <li><a href='{{ route('users.add') }}'>Adicionar Utilizadores</a></li>

    <li><a href="{{ route('users.all') }}">Ver Todos os Utilizadores</a></li>

    <li><a href="{{ route('home_name') }}">Home</a></li>


@endsection
