@extends('layouts.fe_master')


@section("content")

<h1>Dashboard</h1>

<h5>Olá, {{Auth::user()->name}}</h5>
@if (Auth::user()->type ==1)
    <div class='alert alert-success'>
        <h3>Está logado como ADMIN</h3>

    </div>

@endif

@endsection
