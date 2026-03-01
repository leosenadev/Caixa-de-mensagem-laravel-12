@extends('app.layouts.basico')

@section('titulo', 'App')

@section('conteudo')
    @component('caixa.acesso')    
    @endcomponent
    <div class="container mt-0">
        <div class="px-4 mt-5 text-center">
            @if (session('sucesso'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('sucesso') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
             
             @if (isset($erro) && $erro != '' )
                 <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ $erro }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
       
             @endif
            <div class="col-lg-6 mx-auto">
                <img src="{{ asset('img/sembg-2.png') }}" class="img-fluid" />
            </div>
            <div class="col-lg-6 mx-auto">

                <div class="d-sm-flex justify-content-sm-center mt-4 ">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#novo"
                        class="btn btn-outline-secondary btn-lg ">
                        <i class="bi bi-send-fill fs-2"></i> Enviar mensagem</button>

                </div>

                <!-- Modal -->
                <div class="modal fade" id="novo" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-4" id="exampleModalLabel"><i class="bi bi-chat-left-dots"></i>
                                    Nova Mensagem</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form method="post" action="{{ route('store') }}">
                                <div class="modal-body text-start">

                                    @csrf
                                    <div class="mb-3">
                                        <label for="recipient-nome" class="col-form-label">Nome:</label>
                                        <input type="text" class="form-control" name="nome" value="{{ old('nome') }}" id="recipient-nome">
                                        <p class="text-danger">{{ $errors->has('nome') ? $errors->first('nome') : '' }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label for="recipient-email" class="col-form-label">E-mail:</label>
                                        <input type="text" value="{{ old('email-to') }}" class="form-control" name="email-to" id="recipient-email">
                                        <p class="text-danger">{{ $errors->has('email-to') ? $errors->first('email-to') : '' }} </p>
                                    </div>
                                    <div class="mb-3">
                                        <label for="recipient-motivo" class="col-form-label">Motivo</label>
                                        <select class="form-select" name="motivo_contato" id="recipient-motivo">
                                            <option value="{{ old('motivo_contato') }}" selected>
                                                {{ old('motivo_contato') ? old('motivo_contato') : 'Motivo da mensagem' }}
                                            </option>
                                            <option value="1">Sugestão</option>
                                            <option value="2">Reclamação</option>
                                            <option value="3">Elogio</option>
                                            <option value="4">Dúvidas</option>
                                        </select>
                                       <p class="text-danger"> {{ $errors->has('motivo_contato') ? $errors->first('motivo_contato') : '' }}</p>
                                    </div>
                                    <div class="mb-3 text-start">
                                        <label for="message-text" class="col-form-label">Sua Messagem:</label>
                                        <textarea class="form-control text-start" name="mensagem" id="message-text">
                                          {{ old('mensagem') ? old('mensagem') : '' }}
                                        </textarea>
                                       <p class="text-danger"> {{ $errors->has('mensagem') ? $errors->first('mensagem') : '' }}</p>
                                    </div>

                                </div>
                                <div class="modal-footer">

                                    <button type="submit" class="btn w-100 btn-outline-primary"><i
                                            class="bi bi-send-fill"></i> Enviar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

@endsection
