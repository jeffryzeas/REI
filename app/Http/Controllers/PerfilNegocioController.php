<?php

namespace App\Http\Controllers;

use App\Models\PerfilNegocio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PerfilNegocioController extends Controller
{
    public function edit()
    {
        $perfil = PerfilNegocio::firstOrCreate([], [
            'nombre'           => 'RECICLAJE DE ENVASES INDUSTRIALES',
            'id_pyme'          => '32442',
            'frase_pdf'        => 'Garantizamos trazabilidad en todos nuestros procesos así protegemos la salud y el ambiente',
            'color_primario'   => '#0B3C74',
            'color_secundario' => '#c9971f',
        ]);
        return view('perfil.edit', compact('perfil'));
    }

    public function update(Request $request)
    {
        $perfil = PerfilNegocio::firstOrCreate([]);

        $data = $request->validate([
            'nombre'           => 'required|string|max:255',
            'id_pyme'          => 'nullable|string|max:50',
            'direccion'        => 'nullable|string|max:255',
            'telefono'         => 'nullable|string|max:50',
            'email'            => 'nullable|email|max:255',
            'frase_pdf'        => 'nullable|string|max:500',
            'color_primario'   => 'nullable|string|max:20',
            'color_secundario' => 'nullable|string|max:20',
            'recaptcha_site'   => 'nullable|string|max:255',
            'recaptcha_secret' => 'nullable|string|max:255',
            'logo'             => 'nullable|image|max:2048',
            'logo_pyme'        => 'nullable|image|max:2048',
        ]);

        foreach (['logo', 'logo_pyme'] as $campo) {
            if ($request->hasFile($campo)) {
                if ($perfil->$campo) {
                    Storage::disk('public')->delete($perfil->$campo);
                }
                $data[$campo] = $request->file($campo)->store('perfil', 'public');
            } else {
                unset($data[$campo]);
            }
        }

        $perfil->update($data);

        return redirect()->route('perfil.edit')->with('ok', 'Perfil del negocio actualizado.');
    }
}
