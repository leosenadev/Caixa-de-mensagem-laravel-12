@extends('app.layouts.basico')


@section('titulo', 'App Mensagem')

@component('app.layouts._partials.nav')
@endcomponent
@section('conteudo')
    <div class="container">
        <div class="container mb-4">
            <div class="row d-flex align-items-center justify-content-beteween">
                <div class="col-sm-6">
                    <h3 class="text-start"> <i class="bi bi-envelope-fill"></i> Caixa de mensagem </h3>
                </div>
                <div class="col-sm-6">
                   
                        <form method="get" action="{{ route('app.index') }}">
                             <div class="input-group text-end">
                            <input type="text" class="form-control" name="busca" value="{{ request('busca') }}" placeholder="Buscar"   aria-label="Recipient’s username" aria-describedby="button-addon2">
                            <button class="btn btn-outline-secondary" type="submit" id="button-addon2"><i class="bi bi-search"></i> Buscar</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
        <div class="table-responsive">

            <table class="table table-hover ">
                <thead>
                    <tr>
                        <th scope="col">Id</th>
                        <th scope="col">Motivo Contato</th>
                        <th scope="col">E-mail</th>
                        <th scope="col">Mensagem</th>
                        <th scope="col">Excluir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mensagens as $mensagem)
                    
                        <tr class="">
                            <th>{{ $mensagem->id }}</th>
                            <td>{{$mensagem->motivo_contato}}</a></td>
                            <td>{{ $mensagem->email_to }}</td>
                            <td>

                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#msg-{{ $mensagem->id }}"><i class="bi bi-envelope-paper-fill"></i>
                                </button>
                            </td>
                            <td>
                                <form method="post" action="{{ route("app.destroy",$mensagem->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"> <i class="bi bi-x"></i></button>

                                </form>
                             </td>

                            <div class="modal fade" id="msg-{{ $mensagem->id }}" data-bs-backdrop="static"
                                data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="staticBackdropLabel">
                                                <i class="bi bi-envelope-paper-fill"></i>
                                                Mensagem #{{ $mensagem->id }} </h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">

                                            <p>
                                                {{ $mensagem->mensagem }}
                                            <p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn w-100 btn-secondary"
                                                data-bs-dismiss="modal">Sair</button>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </tr>
                    @endforeach
                </tbody>
            </table>
             <!-- /*$mensagens->appends(['busca' => request('busca')])->links()*/  -->
                {{ $mensagens->appends(['busca' => request('busca')])->links() }}
            </div>
    </div>
@endsection
