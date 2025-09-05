@extends('layouts.fe_master')

@section('content')
      <h3>Login</h3>


        <form method="POST" action="{{route( 'login')}}">
            @csrf

            <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
            </div>
            @error('email')
                email inválido
            @enderror
            <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1">
            </div>
             Esqueceu-se da pass? Clique <a href="{{ route('password.request') }}">aqui</a>
             <br>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <a href="{{ route('home_name') }}">Home</a>


@endsection
