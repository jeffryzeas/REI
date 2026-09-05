<?php

namespace App\Http\Controllers;

use App\Models\Solvente;

class MensajeController extends Controller
{
    public function index()
    {
        // Solventes activos: cada uno muestra su SMS (aunque hoy no haya cambio, muestra su estado actual).
        $solventes = Solvente::where('estado', 'activo')->orderBy('nombre')->get();
        return view('mensajes.index', compact('solventes'));
    }
}
