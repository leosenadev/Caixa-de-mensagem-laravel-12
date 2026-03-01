<div class="container">
    <div class="row text-end">
        <div class="col-sm-12 mt-3 ">
            <div class="dropdown">
                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown"
                    aria-expanded="false" data-bs-auto-close="outside">
                    <i class="bi fs-3 bi-envelope-open-fill"></i>
                    Mensagen(s)
                </button>
                <form class="dropdown-menu p-4" action="{{ route('auth.autenticar') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="usuario" class="form-label">E-mail </label>
                        <input type="text" class="form-control" value="{{ old('email') }}" name="email" id="email" placeholder="email@example.com" autocomplete="off">
                         <p class="text-danger mt-2" >{{ $errors->has('email') ? $errors->first('email') : '' }}</p>
                    </div>
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" id="senha" placeholder="Senha" autocomplete="off">
                        <p class="text-danger mt-2" >{{ $errors->has('senha') ? $errors->first('senha') : '' }} </p>
                    </div>
                    <div class="mb-3">
                        <a href="{{ route('acesso.create') }}">Criar nova conta</a>
                    </div>
                    <button type="submit" class="btn w-100 btn-primary"><i class="bi bi-lock-fill"></i> Acessar</button>
                </form>
            </div>
            

        </div>
    </div>
</div>
