<?php

namespace App\Http\Controllers;

use App\Models\Mensagem;
use Illuminate\Http\Request;

class MensagemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('app.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $regras=[
            'nome'=>'required',
            'email_to'=>'required|email',
            'mensagem'=>'required',
            'motivo_contato'=>'required'
        ];
        $feedback=[
            'required'=>'O campo :attribute deve ser preenchido',
            'email_to.email'=>'O e-mail deve ser válido!'
        ];

        $request->validate($regras,$feedback);   
       
        Mensagem::create($request->all());
        return redirect()->route('index')->with("sucesso","Mensagem Enviada!");
    }

    /**
     * Display the specified resource.
     */
    public function show(App $app)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(App $app)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, App $app)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(App $app)
    {
        //
    }
}
