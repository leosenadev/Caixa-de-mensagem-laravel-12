@extends('app.layouts.basico')

@section('titulo', 'Nova conta')

@section('conteudo')
    <div class="container">

        <div class="container mt-3 ">
            <div class="row d-flex align-itens-center justify-content-around">
                <div class="col-sm-6">
                    <h2>Nova conta</h2>
                </div>
                <div class="col-sm-6 text-end">
                    <a href="{{ route('index') }}"> voltar</a>
                </div>
            </div>

        </div>
        
 

        <div class="d-flex align-itens-center justify-content-center">
            <img src="{{ asset('img/sembg-2.png') }}" class="img-responsive" width="300" />
        </div>
        <form method="post" action="{{ route('acesso.store') }}">
           @csrf
           @method("POST")
            <div class="mb-3">
                <label for="recipient-nome" class="col-form-label">Nome:</label>
                <input type="text" class="form-control" name="nome" value="{{ old('nome') }}" id="recipient-nome">
                <p class="text-danger mt-2">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</p>
            </div>
            <div class="mb-3">
                <label for="recipient-email" class="col-form-label">E-mail:</label>
                <input type="text" value="{{ old('email') }}" class="form-control" name="email" id="email-new">
                <p class="text-danger mt-2">{{ $errors->has('email') ? $errors->first('email') : '' }} </p>
            </div>
            <div class="mb-3">
                <label for="senha" class="col-form-label">Senha:</label>
                <input type="password" value="{{ old('senha') }}" class="form-control" name="senha" id="senha-new">
                <p class="text-danger mt-2">{{ $errors->has('senha') ? $errors->first('senha') : '' }} </p>
            </div>
            

            <div class="mb-3 ">
                <button type="submit" class="btn w-100 btn-primary">Cadastrar</button>
            </div>
        </form>
    </div>

@endsection
