<?php

namespace App\Http\Controllers;
use App\Models\Mensagem;
use App\Models\motivoContato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        //$motivo_contatos = motivoContato::find(1);
           $busca = $request->input("busca");
        /* 
        $mensagens = Mensagem::when($busca, function ($query, $busca) {
            return $query->join('motivo_contatos','motivo_contatos.id','=','mensagens.motivo_contato')->where('email_to', 'like', '%'.$busca.'%');
        })->paginate(7);
        */
        /* RELACAO ENTRE TABELA
            $usersWithOrders = DB::table('motivo_contatos')
            ->join('mensagens', 'motivo_contatos.id', '=', 'mensagens.motivo_contato')
            ->select('motivo_contatos.motivo_contato','mensagens.mensagem')
            ->get();*/

        /*RELACAO ENTRE TABELA*/
                $mensagens= Mensagem::join('motivo_contatos','motivo_contatos.id','=','mensagens.motivo_contato')->paginate(7);
        
        //$mensagens = Mensagem::all();
        //dd($usersWithOrders);
       return view('app.home',compact('mensagens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $motivo_contatos = motivoContato::find($id);
       dd($motivo_contatos);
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
        $categorias = Mensagem::findOrFail($id);
        $categorias->delete();
        return redirect()->route('app.index')->with("danger","Mensagem Excluida!");
    }
}
