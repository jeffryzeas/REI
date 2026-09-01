<?php

namespace App\Http\Controllers;

use App\Models\Auditoria;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $q = Auditoria::orderByDesc('id');

        if ($request->filled('usuario')) {
            $q->where('usuario', 'like', '%' . $request->usuario . '%');
        }
        if ($request->filled('modulo')) {
            $q->where('modulo', $request->modulo);
        }

        $registros = $q->paginate(30)->withQueryString();
        $modulos   = Auditoria::query()->select('modulo')->distinct()->pluck('modulo')->filter();

        return view('auditoria.index', compact('registros', 'modulos'));
    }
}
