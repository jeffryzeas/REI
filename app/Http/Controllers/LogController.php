<?php

namespace App\Http\Controllers;

class LogController extends Controller
{
    public function index()
    {
        $path = storage_path('logs/laravel.log');
        $existe = file_exists($path);
        $errores = [];

        if ($existe) {
            $texto = file_get_contents($path);

            // Cada entrada empieza con [YYYY-MM-DD HH:MM:SS]
            $partes = preg_split('/(?=\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\])/', $texto, -1, PREG_SPLIT_NO_EMPTY);

            foreach ($partes as $bloque) {
                $bloque = trim($bloque);
                if ($bloque === '') {
                    continue;
                }

                // Fecha
                preg_match('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]/', $bloque, $mFecha);
                $fecha = $mFecha[1] ?? '';

                // Nivel (error, warning, etc.)
                preg_match('/\]\s*[\w-]+\.(\w+):/', $bloque, $mNivel);
                $nivel = strtoupper($mNivel[1] ?? 'INFO');

                // Primera línea = mensaje corto
                $primeraLinea = strtok($bloque, "\n");
                $mensaje = preg_replace('/^\[.*?\]\s*[\w-]+\.\w+:\s*/', '', $primeraLinea);
                $mensaje = trim($mensaje);
                if (mb_strlen($mensaje) > 300) {
                    $mensaje = mb_substr($mensaje, 0, 300) . '…';
                }

                $errores[] = [
                    'fecha'    => $fecha,
                    'nivel'    => $nivel,
                    'mensaje'  => $mensaje === '' ? '(sin mensaje)' : $mensaje,
                    'completo' => $bloque,
                ];
            }

            // Más reciente primero, máximo 100
            $errores = array_slice(array_reverse($errores), 0, 100);
        }

        return view('logs.index', compact('errores', 'existe'));
    }

    public function limpiar()
    {
        $path = storage_path('logs/laravel.log');
        if (file_exists($path)) {
            file_put_contents($path, '');
        }
        return back()->with('ok', 'Registro de errores limpiado.');
    }
}
