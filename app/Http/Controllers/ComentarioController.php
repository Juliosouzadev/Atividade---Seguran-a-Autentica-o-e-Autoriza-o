<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComentarioController extends Controller
{
    public function store(Request $request)
    {
        Comentario::create([
            'conteudo' => $request->conteudo,
            'user_id' => Auth::id(),
            'post_id' => $request->post_id
        ]);

        return back();
    }

    public function destroy(Comentario $comentario)
    {
        if ($comentario->user_id != Auth::id()) {
            abort(403);
        }

        $comentario->delete();

        return back();
    }
}