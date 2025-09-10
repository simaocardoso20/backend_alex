php @extends('layouts.fe_master')

@section('content')

    @if (session('message'))
        <div class="alert alert-success">
            {{session('message')}}
        </div>
    @endif


   <h3>Aqui terás todos os users</h3>

   <h5>Responsável</h5>
   <ul>
    <li>Nome: {{ $courseResp ? $courseResp->name :'ainda não atribuido' }} </li>
    <li>Email: {{ $courseResp ? $courseResp->email :'cesae@geral.pt' }} </li>
   </ul>
   <hr>

   <h5>Utilizadores:</h5>
    <ul>
        @foreach ($usersFromDB as $user)
            <li>{{ $user->id }}: {{ $user->name }}</li>
        @endforeach
    </ul>
    <hr>

    <h4>Users vindos da Base de Dados</h4>
    <br>
   <form action="">
        <input type="text" placeholder="Insira o que quer pesquisar" name="search" value="{{request()->query('search')}}">
        <button type="submit" class="btn btn-info">Pesquisar</button>
    </form>

    <hr>

        <table class="table">
    <thead>
        <tr>
        <th scope="col">#</th>
        <th scope="col">Photo</th>
        <th scope="col">Nome</th>
        <th scope="col">Email</th>
        <th scope="col">NIF</th>
        <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($usersFromDB as $user)
        <tr>
        <th scope="row">{{$user->id}}</th>
        <td><img src="{{ $user->photo ? asset('storage/' . $user->photo) : asset('images/nophoto.png') }}" alt="User Photo" width="40" height="40"></td>
        <td>{{$user->name}}</td>
        <td>{{$user->email}}</td>
        <td>{{$user->nif}}</td>
        <td><a href="{{route('user.show', $user->id)}}" class="btn btn-info me-2">Ver / Editar</a><a href="{{route('users.delete', $user->id)}}" class="btn btn-danger">Apagar</a></td>

        </tr>
        @endforeach

    </tbody>
    </table>


    <a href="{{ route('home_name') }}">Home</a>
@endsection
