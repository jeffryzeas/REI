<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistema REI') }}</title>
@php $favi = (!empty($perfil->logo) && \Illuminate\Support\Facades\Storage::disk('public')->exists($perfil->logo)) ? asset('storage/'.$perfil->logo) : null; @endphp
@if($favi)<link rel="icon" href="{{ $favi }}">@endif

    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
      tailwind.config = { theme: { extend: { colors: {
        azul: { 950:'#061a33', 900:'#082a52', 800:'#0B3C74', 600:'#145ca6', 400:'#3d84cf', 100:'#d7e5f5', 50:'#eef3fb' },
        oro:  { 700:'#a9791c', 500:'#c9971f', 300:'#e8c766' },
        blue: { 50:'#eef3fb',100:'#d7e5f5',200:'#b3ccec',300:'#8fb3e0',400:'#3d84cf',500:'#1c6fc0',600:'#0B3C74',700:'#0a3363',800:'#082a52',900:'#061a33',950:'#04122a' },
      }}}}
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
            <div class="text-white font-bold">{{ $perfil->nombre ?? 'Reciclaje Envases Industriales' }}</div>
            <div class="text-white/60 text-xs">Sistema de Trazabilidad</div>
        </div>

        <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl overflow-hidden rounded-2xl">
            {{ $slot }}
        </div>

        <p class="mt-6 text-white/40 text-xs">&copy; {{ date('Y') }} Reciclaje Envases Industriales</p>
    </div>
</body>
</html>
