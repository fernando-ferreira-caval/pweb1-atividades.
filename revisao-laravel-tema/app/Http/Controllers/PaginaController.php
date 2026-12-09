<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio', [
            'sistema' => 'Transporte Escolar',
            'tema'    => 'Tema 14: Transporte Escolar',
        ]);
    }

    public function contato(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate(['mensagem' => 'required|min:10']);
            return back()->with('sucesso', 'Mensagem recebida!');
        }

        return view('contato');
    }
}