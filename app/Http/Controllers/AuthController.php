<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $erro = '';

        if ($request->get('erro') == 1) {
            $erro = 'Usuário e ou senha não existe';
        }

        if ($request->get('erro') == 2) {
            $erro = 'Necessario realizar login para ter acesso a página';
        }
        return view('app.index',['titulo'=>'Login','erro'=>$erro]);
    }

    public function autenticar(Request $request)
    {

        $regras = [
            'email' => 'required|email',
            'senha' => 'required',
        ];
        $feed = [
            'required' => 'Os campo :attribute devem ser preenchido!',
            'email.email' => 'O e-mail deve ser válido!',
        ];

        $request->validate($regras, $feed);
        $email = $request->get('email');
        $senha = md5($request->get('senha'));

        $usuarios = new Usuario;

        $usuario = $usuarios->where('email', $email)->where('senha', $senha)->get()->first();

        if (isset($usuario->nome)) {
            echo $usuario->email.'-'.$usuario->senha;
            return redirect()->route('app.index');
            
        } else {
            return redirect()->route('auth.index', ['erro' => 1]);
        }

    }
}
