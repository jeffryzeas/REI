<?php

namespace App\Http\Requests\Auth;

use App\Models\Auditoria;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /** Autentica por NOMBRE DE USUARIO (no por correo). */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // Trampa anti-bots: si el campo oculto viene lleno, es un robot.
        if (filled($this->input('website'))) {
            throw ValidationException::withMessages([
                'username' => 'No se pudo validar el acceso.',
            ]);
        }

        // reCAPTCHA v3 (invisible, por puntaje). Solo si está configurado.
        $perfil = \App\Models\PerfilNegocio::actual();
        if (! empty($perfil->recaptcha_secret)) {
            $ok = false;
            try {
                $resp = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret'   => $perfil->recaptcha_secret,
                    'response' => $this->input('g-recaptcha-response'),
                    'remoteip' => $this->ip(),
                ]);
                $json  = $resp->json();
                $exito = (bool) ($json['success'] ?? false);
                $score = (float) ($json['score'] ?? 0);
                // v3 devuelve un puntaje 0.0–1.0; 0.5 es el umbral recomendado.
                $ok = $exito && $score >= 0.5;
            } catch (\Throwable $e) {
                $ok = false;
            }
            if (! $ok) {
                throw ValidationException::withMessages([
                    'username' => 'No se pudo verificar la seguridad (reCAPTCHA). Probá de nuevo.',
                ]);
            }
        }

        if (! Auth::attempt($this->only('username', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'username' => 'El usuario o la contraseña no son correctos.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        // Bloquear usuarios inactivos.
        if (Auth::user() && ! Auth::user()->activo) {
            Auth::logout();
            throw ValidationException::withMessages([
                'username' => 'Tu usuario está inactivo. Contactá al administrador.',
            ]);
        }

        // Bitácora de inicio de sesión.
        try {
            Auditoria::create([
                'user_id' => Auth::id(),
                'usuario' => Auth::user()->username ?? Auth::user()->name,
                'accion'  => 'inició sesión',
                'modulo'  => 'Acceso',
                'ip'      => $this->ip(),
            ]);
        } catch (\Throwable $e) {
        }
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => "Demasiados intentos. Probá de nuevo en {$seconds} segundos.",
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('username')).'|'.$this->ip());
    }
}
