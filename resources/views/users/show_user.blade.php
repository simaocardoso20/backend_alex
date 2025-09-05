@extends('layouts.fe_master')

@section('content')
    <h3>Editar User {{ $myUser->name }}</h3>

    <form method="POST" action="{{route( 'users.update')}}" enctype="multipart/form-data">
        @csrf

        @method('PUT')

        <input type="hidden" name="id" value="{{ $myUser->id }}">

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nome</label>
            <input type="text" class="form-control" name="name" id="name" value="{{ $myUser->name }}" aria-describedby="emailHelp">
            @error('name')
                nome inválido
            @enderror
        </div>

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input disabled type="email" name="email" class="form-control" value="{{ $myUser->email }}"  id="exampleInputEmail1" aria-describedby="emailHelp" >
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>

        {{-- readonly - deixa aceder ao valor no backend o disabled não mostra dados nem dá para editar--}}


        <div class="mb-3">
        <label for="" class="form-label">Morada</label>
        <input type="text" class="form-control" name="address"  value="{{ $myUser->address }}">
        </div>

        <div class="mb-3">
        <label for="" class="form-label">Nif</label>
        <input type="text" @if ($myUser->nif != 'Ainda não tinhamos NIF') readonly @endif class="form-control" name="nif"  value="{{ $myUser->nif }}">
        </div>
       <div class="mb-3">
        <input type="file" name="photo" accept="image/*">
         </div>
        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>

        <a href="{{ route('home_name') }}">Home</a>
@endsection
