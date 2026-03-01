<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class AcessoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('caixa.novo');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $regras = [
            'nome' => 'required|min:3|unique:usuarios',
            'email' => 'required|email|unique:usuarios',
            'senha' => 'required',
        ];
        $feedback = [
            'required' => 'O campo :attribute é obrigatório!',
            'nome.min' => 'O nome deve conter 3 caracteres!',
            'nome.unique' => 'Nome já existente!',
            'email.unique' => 'E-mail já existente!',
            'email.email' => 'E-mail deve ser válido!',
        ];

        $request->validate($regras, $feedback);
        $usuarios = new Usuario();
        $usuarios->nome = $request->nome;
        $usuarios->email = $request->email;
        $usuarios->senha = md5($request->senha);
        $usuarios->save();

        return redirect()->route('index')->with('sucesso', 'Nova conta criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
