<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistema REI') }}</title>
@php $favi = (!empty($perfil->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($perfil->logo)) ? asset('storage/'.$perfil->logo) : null; @endphp
@if($favi)<link rel="icon" href="{{ $favi }}">@endif

    @php
        $reiHexRgb = static function ($hex, $fallback) {
            $hex = ltrim((string)($hex ?: $fallback), '#');
            if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) $hex = ltrim($fallback, '#');
            return hexdec(substr($hex,0,2)).' '.hexdec(substr($hex,2,2)).' '.hexdec(substr($hex,4,2));
        };
        $reiPrimaryRgb = $reiHexRgb($perfil->color_primario ?? null, '#0B3C74');
        $reiSecondaryRgb = $reiHexRgb($perfil->color_secundario ?? null, '#c9971f');
    @endphp
    <style>:root{--rei-primary-rgb:{{ $reiPrimaryRgb }};--rei-secondary-rgb:{{ $reiSecondaryRgb }};}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center px-4 bg-gradient-to-br from-azul-950 via-azul-800 to-azul-600">
        <div class="mb-6 flex flex-col items-center">
            @php $logoLogin = (!empty($perfil->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($perfil->logo)) ? asset('storage/'.$perfil->logo) : null; @endphp
            @if($logoLogin)
                <div class="size-20 rounded-2xl bg-white flex items-center justify-center mb-3 shadow-lg p-2">
                    <img src="{{ $logoLogin }}" alt="logo" class="max-h-full max-w-full object-contain">
                </div>
            @else
                <div class="size-14 rounded-2xl bg-white/10 border border-white/20 flex items-center justify-center font-bold text-oro-300 text-lg mb-3">REI</div>
            @endif
            <div class="text-white font-bold">{{ $perfil->nombre ?? 'Reciclaje de Envases Industriales' }}</div>
            <div class="text-white/60 text-xs">Sistema de Trazabilidad</div>
        </div>

        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl overflow-hidden rounded-2xl">
            {{ $slot }}
        </div>

        <p class="mt-6 text-white/40 text-xs">&copy; {{ date('Y') }} Jeffry Zeas</p>
    </div>
</body>
</html>
